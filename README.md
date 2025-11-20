# Screllum - Agile Project Management System

Screllum is a comprehensive agile project management web application built with Laravel 12 and Livewire 3. It provides tools for managing projects, epics, user stories, sprints, and team collaboration with role-based access control.

## Tech Stack

- **Framework**: Laravel 12
- **Frontend**: Livewire 3 (full-stack reactivity)
- **Styling**: Tailwind CSS with Alpine.js
- **Database**: SQLite (configurable to other databases)
- **PHP Version**: ^8.2

## Database Schema & Relationships

### Core Entities

#### Users Table
- Primary entity for authentication and authorization
- Fields: `id`, `name`, `firstname`, `email`, `password`
- Relationships:
  - Many-to-Many with `projects` (via `projects_users` pivot with `role_id`)
  - Many-to-Many with `userstories` (via `users_userstories` for assignments)
  - One-to-Many with `comments`

#### Projects Table
- Central entity representing agile projects
- Fields: `project_id`, `title`, `description` (nullable)
- Relationships:
  - Many-to-Many with `users` (via `projects_users` pivot)
  - One-to-Many with `epics`
  - One-to-Many with `sprints`

#### Epics Table
- Large feature sets grouping related user stories
- Fields: `epic_id`, `name`, `description`, `color`, `project_id`
- Relationships:
  - Belongs-to `project`
  - One-to-Many with `userstories`

#### User Stories Table
- Individual work items/features
- Fields: `story_id`, `name`, `description`, `epic_id`
- Relationships:
  - Belongs-to `epic`
  - Many-to-Many with `sprints` (via `userstories_sprints` pivot with `state_id`)
  - Many-to-Many with `users` (assignments via `users_userstories`)
  - One-to-Many with `comments`

#### Sprints Table
- Time-boxed iterations for work completion
- Fields: `sprint_id`, `name`, `start_date`, `end_date`, `project_id`
- Relationships:
  - Belongs-to `project`
  - Many-to-Many with `userstories` (via `userstories_sprints` with state tracking)

#### States Table
- Workflow states for user stories in sprints
- Fields: `state_id`, `name`
- Common states: "À faire", "En cours", "Terminé"
- Used in `userstories_sprints` pivot table

#### Roles Table
- User roles within projects
- Fields: `role_id`, `name`
- Roles:
  - **Admin**: Full project control (create/edit/delete epics, sprints, user stories)
  - **Membre**: Contributor access (create user stories, comments, change states, assign users)
  - **Commentateur**: Read-only with comment capability (cannot change states or assign users)

#### Comments Table
- Discussion threads on user stories
- Fields: `comment_id`, `content`, `user_id`, `userstory_id`
- Relationships:
  - Belongs-to `user`
  - Belongs-to `userstory`

### Pivot Tables

- **projects_users**: Links users to projects with roles (`user_id`, `project_id`, `role_id`)
- **users_userstories**: Assigns users to user stories (`user_id`, `userstory_id`)
- **userstories_sprints**: Associates user stories with sprints and tracks their state (`userstory_id`, `sprint_id`, `state_id`)

## Key Features & Implementation

### 1. Role-Based Access Control (RBAC)

**Implementation**: Laravel Policies
- `ProjectPolicy`: Admin-only project modifications
- `EpicPolicy`: Admin-only epic management
- `UserstoryPolicy`: Admin/Membre can create, Admin-only can edit/delete
- `CommentPolicy`: All members can comment

**Key Restrictions**:
- Commentateurs cannot change user story states (blocked in `Sprint\Board.php`)
- Commentateurs cannot assign users to user stories (blocked in `Userstory\Listing.php`)
- Commentateurs cannot share projects (blocked in `Project\Share.php`)
- Commentateurs excluded from being assigned to user stories

### 2. Kanban Board (Sprint Board)

**Location**: `app/Livewire/Sprint/Board.php` + `resources/views/livewire/sprint/board.blade.php`

**Features**:
- Three-column layout (À faire, En cours, Terminé)
- Drag-and-drop state management via select dropdowns
- Real-time updates using Livewire events (`userstory-state-updated`, `sprint-board-refresh`)
- Commentateurs see read-only state badges instead of dropdowns

**Implementation**:
- State changes update the `state_id` in the `userstories_sprints` pivot table
- `moveStory()`: Changes state within the same sprint
- `moveStoryFromBoard()`: Moves user stories between sprints

### 3. Epic & User Story Management

**Location**: `app/Livewire/Epic/Listing.php` + `app/Livewire/Userstory/Listing.php`

**Features**:
- Horizontal scrolling epic cards with color coding
- Nested user story display within epics
- Detail modals with full information (description, assigned members, sprints, comments)
- Dropdown menus (Alpine.js `x-data`) for edit/delete actions
- Real-time search across epics and user stories

**Implementation**:
- Modals managed via Livewire properties (`$showEpicDetail`, `$showUserstoryForm`)
- Events for coordination: `epic-created`, `epic-updated`, `userstory-created`, `userstory-updated`
- Private helper methods to reduce code duplication (`setSelectedEpic`, `setSelectedUserstory`)

### 4. User Assignment System

**Location**: `resources/views/livewire/userstory/listing.blade.php` (detail modal)

**Features**:
- Live search for project members
- One-click toggle assignment
- Visual feedback (assigned users shown as chips with remove button)
- Commentateurs excluded from search results and cannot be assigned

**Implementation**:
- `searchUserTerm` with live debouncing (300ms)
- `toggleUserAssignment()` syncs `users_userstories` pivot table
- DB query filters out `role_id = 3` (commentateur) from eligible assignees

### 5. Project Sharing

**Location**: `app/Livewire/Project/Share.php`

**Features**:
- Email-based user invitation
- Role selection (Admin, Membre, Commentateur)
- Only admins and members can share (commentateurs blocked)
- Admins cannot be assigned via non-admin users

**Implementation**:
- User lookup via email
- Checks for existing project membership
- Inserts into `projects_users` pivot table with selected role
- Event-driven modal closure (`close-share-modal`, `user-added`)

### 6. Roadmap Calendar

**Location**: `app/Livewire/Project/Roadmap.php`

**Features**:
- Weekly calendar view spanning multiple weeks
- Sprint visualization with start/end dates
- Color-coded sprints
- Horizontal scrolling for long timelines

**Implementation**:
- Carbon date manipulation for week boundaries
- Dynamic week calculation based on earliest/latest sprint dates
- Grid layout with sprint blocks positioned by date ranges

### 7. Comment System

**Location**: `app/Livewire/Comment/Listing.php` + `Create.php`

**Features**:
- Threaded discussions on user stories
- Real-time comment addition
- User attribution with timestamps
- Only 
- Available to all project members (including commentateurs)

**Implementation**:
- Embedded in user story detail modals
- Event broadcast: `comment-created` triggers parent component refresh
- Commentateur-specific button in detail modal (separate from edit/delete actions)

### 8. User Profile Management

**Location**: `app/Livewire/User/Profile.php`

**Features**:
- Update personal information (firstname, name, email)
- Password change with current password verification
- Dropdown menu in header (Alpine.js) with profile link and logout

**Implementation**:
- Email uniqueness validation with `Rule::unique()->ignore()`
- Password hashing with `Hash::make()`
- Separate forms for profile and password updates

### 9. Responsive Layout & Footer

**Location**: `resources/views/components/layout/base.blade.php`

**Features**:
- Fixed header with user account dropdown
- Scrollable main content area
- Fixed footer with legal links (Accessibility, CGU, RGPD)
- Flexbox layout (`h-screen overflow-hidden`)

**Implementation**:
- `flex-col h-screen` on body
- `flex-1 overflow-y-auto` on main content
- `flex-shrink-0` on header and footer
- Legal pages created with full compliance content

## Installation & Setup

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & npm

### Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd SAE501
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database setup**
```bash
php artisan migrate
```

5. **Build assets**
```bash
npm run build
```

6. **Start development server**
```bash
php artisan serve
```

Visit `http://localhost:8000`

## Future Development Tasks

### 1. Sprint End Notifications

**Objective**: Notify project members when a sprint is approaching its end date.

**Suggested Implementation**:
- Create a Laravel scheduled command (`php artisan make:command NotifySprintEnd`)
- Run daily via `app/Console/Kernel.php` scheduler
- Query sprints ending within the next 1-3 days
- Use Laravel Notifications:
  ```php
  $sprint->project->users()->each(function ($user) use ($sprint) {
      $user->notify(new SprintEndingNotification($sprint));
  });
  ```
- Create notification table: `php artisan notifications:table`
- Add database notification channel and optional email notification
- Display in-app notifications in header dropdown

**Database Changes**:
- Add `notifications` table (Laravel default)
- Consider adding `notification_preferences` table for user settings

### 2. User Story Assignment Notifications

**Objective**: Notify assigned users when a user story they're assigned to is modified.

**Suggested Implementation**:
- Add a Livewire event listener in `Userstory\Edit.php`
- After `userstory-updated` event, check if assigned users exist
- Send notifications to all assigned users:
  ```php
  $userstory->users()->each(function ($user) use ($userstory) {
      $user->notify(new UserstoryUpdatedNotification($userstory, auth()->user()));
  });
  ```
- Include details: what changed, who made the change, timestamp
- Add "mark as read" functionality in notifications dropdown

**Database Changes**:
- Use Laravel's built-in `notifications` table
- Track `read_at` timestamp for read/unread state

**UI Enhancements**:
- Add notification bell icon in header with unread count badge
- Dropdown menu showing recent notifications
- Link notifications directly to the modified user story detail modal

### 3. Additional Enhancement Ideas
- **Activity Log**: Track all project activities (state changes, assignments, comments)
- **Email Digests**: Daily/weekly summaries of project activity
- **Sprint Burndown Charts**: Visualize sprint progress over time
- **Export Functionality**: Export project data (PDF/Excel reports)
- **Webhooks**: Integrate with external tools (Slack, Discord, etc.)

## Project Structure

```
app/
├── Livewire/
│   ├── Comment/       # Comment listing and creation
│   ├── Epic/          # Epic CRUD and listing
│   ├── Forms/         # Reusable form objects
│   ├── Project/       # Project views (Kanban, Roadmap, Listing, Share)
│   ├── Sprint/        # Sprint board and management
│   ├── User/          # User profile management
│   └── Userstory/     # User story CRUD and listing
├── Models/            # Eloquent models
├── Policies/          # Authorization policies
└── Providers/         # Service providers

resources/
├── views/
│   ├── components/layout/  # Base layout with header/footer
│   ├── livewire/           # Livewire component views
│   ├── auth/               # Login/register pages
│   └── *.blade.php         # Legal pages (accessibility, cgu, rgpd)

database/
└── migrations/        # Database schema migrations

routes/
└── web.php           # Application routes
```

## Code Patterns

### Livewire Event System
- **Creation events**: `epic-created`, `userstory-created`, `sprint-created`, `comment-created`
- **Update events**: `epic-updated`, `userstory-updated`, `sprint-updated`, `userstory-state-updated`
- **UI events**: `close-share-modal`, `sprint-board-refresh`, `user-added`

### Authorization Pattern
```php
Gate::authorize('create', [Epic::class, $project]);
```

### Role Checking Pattern
```php
$roleName = DB::table('projects_users')
    ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
    ->where('projects_users.project_id', $projectId)
    ->where('projects_users.user_id', auth()->id())
    ->value('roles.name');
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
