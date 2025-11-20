<?php

namespace App\Livewire\Userstory;

use App\Models\Epic;
use App\Models\Userstory;
use App\Models\User;
use App\Models\Comment;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class Listing extends Component
{
    public Epic $epic;
    #[Reactive]
    public $search = '';

    public $showUserstoryForm;
    public ?int $editingStoryId = null;
    public $showUserstoryDetail = false;
    public $selectedUserstory = null;
    public $searchUserTerm = '';
    public $searchResults = [];
    public $assignedUsers = [];
    public ?int $commentStoryId = null;
    public bool $showCommentStoryModal = false;
    public $assignmentError = '';

    private function setSelectedUserstory(int $storyId): void
    {
        $this->selectedUserstory = Userstory::with(['sprints', 'epic', 'users'])->find($storyId);
        if ($this->selectedUserstory) {
            $this->assignedUsers = $this->selectedUserstory->users->pluck('id')->toArray();
        }
    }

    public function render()
    {
        // On ne filtre pas côté requête, on surligne seulement dans la vue
        $userstories = $this->epic->userstories()->with('sprints')->get();

        // Vérifier que l'utilisateur n'est pas commentateur
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', "=", $this->epic->project->project_id)
            ->where('projects_users.user_id', auth()->id())
            ->value('roles.name');

        $canAssignUsers = $roleName !== 'commentateur';

        return view('livewire.userstory.listing', [
            'userstories' => $userstories,
            'canManageUserstory' => Gate::allows('create', [Userstory::class, $this->epic->project]),
            'canCreateComment' => Gate::allows('create', [Comment::class, $this->epic->project]),
            'canAssignUsers' => $canAssignUsers,
        ]);
    }

    public function createUserstory()
    {
        Gate::authorize('create', [Userstory::class, $this->epic->project]);
        $this->showUserstoryForm = 'create';
    }

    #[On(['userstory-created', 'userstory-updated'])]
    public function closeUserstoryForm()
    {
        $this->showUserstoryForm = null;
    }

    public function editUserstory(int $storyId)
    {
        Gate::authorize('update', [Userstory::class, $this->epic->project]);
        $this->editingStoryId = $storyId;
        $this->showUserstoryForm = 'edit';
        $this->showUserstoryDetail = false;
    }

    public function deleteUserstory(int $storyId)
    {
        Gate::authorize('delete', [Userstory::class, $this->epic->project]);
        $userstory = Userstory::find($storyId);
        if ($userstory) {
            $userstory->delete();
            $this->showUserstoryDetail = false;
            $this->selectedUserstory = null;
        }
    }

    public function viewUserstoryDetail(int $storyId)
    {
        $this->setSelectedUserstory($storyId);
        $this->showUserstoryDetail = true;
        $this->searchUserTerm = '';
        $this->searchResults = [];
    }

    public function commentStory(int $storyId)
    {
        if (Gate::allows('create', [Comment::class, $this->epic->project])) {
            $this->commentStoryId = $storyId;
            $this->showCommentStoryModal = true;
            if (!$this->selectedUserstory || $this->selectedUserstory->story_id !== $storyId) {
                $this->setSelectedUserstory($storyId);
            }
        }
    }

    #[On(['comment-created'])]
    public function closeStoryCommentModal()
    {
        $this->showCommentStoryModal = false;
        $this->commentStoryId = null;
    }

    #[On('comment-created')]
    public function refreshSelectedStoryAfterComment()
    {
        if ($this->selectedUserstory) {
            $this->setSelectedUserstory($this->selectedUserstory->story_id);
        }
    }

    public function updatedSearchUserTerm()
    {
        if (strlen($this->searchUserTerm) >= 2 && $this->selectedUserstory) {
            // Récupérer les membres du projet EXCLUANT les commentateurs (role_id = 3)
            $eligibleUserIds = DB::table('projects_users')
                ->where('project_id', $this->epic->project->project_id)
                ->where('role_id', '!=', 3)
                ->pluck('user_id');

            $this->searchResults = User::whereIn('id', $eligibleUserIds)
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->searchUserTerm . '%')
                        ->orWhere('firstname', 'like', '%' . $this->searchUserTerm . '%')
                        ->orWhere('email', 'like', '%' . $this->searchUserTerm . '%');
                })
                ->limit(10)
                ->get();
        } else {
            $this->searchResults = [];
        }
    }

    public function toggleUserAssignment($userId)
    {
        if (!$this->selectedUserstory) return;

        // Vérifier que l'utilisateur connecté n'est pas commentateur
        $currentUserRole = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $this->epic->project->project_id)
            ->where('projects_users.user_id', auth()->id())
            ->value('roles.name');

        if ($currentUserRole === 'commentateur') {
            return; // Bloquer silencieusement
        }

        $story = Userstory::find($this->selectedUserstory->story_id);

        // Vérifier si l'utilisateur à assigner est commentateur dans ce projet
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $this->epic->project->project_id)
            ->where('projects_users.user_id', $userId)
            ->value('roles.name');

        if ($roleName === 'commentateur') {
            $this->assignmentError = "Impossible d'assigner un commentateur à une user story.";
            $this->searchUserTerm = '';
            $this->searchResults = [];
            return;
        } else {
            $this->assignmentError = '';
        }

        if (in_array($userId, $this->assignedUsers)) {
            // Détacher l'utilisateur
            $story->users()->detach($userId);
            $this->assignedUsers = array_diff($this->assignedUsers, [$userId]);
        } else {
            // Attacher l'utilisateur
            $story->users()->attach($userId);
            $this->assignedUsers[] = $userId;
        }
        // Recharger la userstory avec les utilisateurs
        $this->setSelectedUserstory($this->selectedUserstory->story_id);
        $this->searchUserTerm = '';
        $this->searchResults = [];
    }
}
