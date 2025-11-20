<?php

namespace App\Livewire\Project;

use App\Models\Project;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Gate;
use App\Models\Sprint;
use App\Models\Epic;
use Illuminate\Support\Facades\DB;


#[Layout('components.layout.base')]
class Kanban extends Component
{
    public Project $project;

    public $showEpicForm = null;
    public $showSprintForm = null;
    public $editingSprintId = null;
    public $openDropdownSprintId = null;
    public $showShareModal = false;
    public $search = '';

    public function render()
    {
        $epicsQuery = $this->project->epics()->with(['userstories.sprints']);

        if (!empty($this->search)) {
            $epicsQuery->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%')
                  ->orWhereHas('userstories', function($uq) {
                      $uq->where('name', 'like', '%' . $this->search . '%')
                         ->orWhere('description', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $epics = $epicsQuery->get();

        $sprints = $this->project->sprints()->get();

        // Mettre l'utilisateur connecté en premier
        $members = $this->project->users()->get()->sortByDesc(fn($u) => $u->id === auth()->id());

        // Rôle de l'utilisateur sur ce projet (exclure seulement commentateur du partage)
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $this->project->project_id)
            ->where('projects_users.user_id', auth()->id())
            ->value('roles.name');

        $canShare = $roleName && $roleName !== 'commentateur';

        return view('livewire.project.kanban', [
            'project' => $this->project,
            'sprints' => $sprints,
            'members' => $members,
            'canCreateEpic' => Gate::allows('create', [Epic::class, $this->project]),
            'canCreateSprint' => Gate::allows('create', [Sprint::class, $this->project]),
            'canManageSprint' => Gate::allows('update', [Sprint::class, $this->project]),
            'canShare' => $canShare,
        ]);
    }

    public function createEpic()
    {
        Gate::authorize('create', [Epic::class, $this->project]);
        $this->showEpicForm = 'create';
    }

    #[On('epic-created')]
    public function closeEpicForm()
    {
        $this->showEpicForm = null;
    }

    public function createSprint()
    {
        Gate::authorize('create', [Sprint::class, $this->project]);
        $this->showSprintForm = 'create';
    }

    #[On('sprint-created')]
    public function closeSprintForm()
    {
        $this->showSprintForm = null;
    }

    public function editSprint(int $sprintId)
    {
        Gate::authorize('update', [Sprint::class, $this->project]);
        $this->editingSprintId = $sprintId;
        $this->showSprintForm = 'edit';
        $this->openDropdownSprintId = null;
    }

    #[On('sprint-updated')]
    public function closeSprintEditForm()
    {
        $this->showSprintForm = null;
        $this->editingSprintId = null;
    }

    public function deleteSprint(int $sprintId)
    {
        Gate::authorize('delete', [Sprint::class, $this->project]);
        $sprint = Sprint::find($sprintId);
        if ($sprint) {
            $sprint->delete();
        }
        $this->openDropdownSprintId = null;
    }

    public function toggleSprintDropdown(int $sprintId)
    {
        $this->openDropdownSprintId = $this->openDropdownSprintId === $sprintId ? null : $sprintId;
    }

    public function openShareModal()
    {
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $this->project->project_id)
            ->where('projects_users.user_id', auth()->id())
            ->value('roles.name');
        if ($roleName && $roleName !== 'commentateur') {
            $this->showShareModal = true;
        }
    }

    #[On('close-share-modal')]
    public function closeShareModal()
    {
        $this->showShareModal = false;
    }

    #[On('user-added')]
    public function refreshAfterShare()
    {
        $this->showShareModal = false;
        $this->project = Project::with('users')->find($this->project->project_id);
    }
}
