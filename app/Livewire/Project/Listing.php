<?php

namespace App\Livewire\Project;

use App\Models\Project;
use App\Livewire\Forms\ProjectForm;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Gate;

class Listing extends Component
{
    public ProjectForm $form;
    public $project_form;
    public ?int $editingProjectId = null;
    public ?int $detailProjectId = null;
    public ?\App\Models\Project $detailProject = null;
    public $search = '';

    public function render()
    {
        if (!auth()->check()) {
            return view('livewire.project.listing', ['projects' => collect()]);
        }

        $query = auth()->user()->projects()->orderBy('updated_at', 'desc');

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        $projects = $query->get();

        // Map projects with admin permissions
        $projectsWithPermissions = $projects->map(function($project) {
            $project->canEdit = Gate::allows('update', $project);
            $project->canDelete = Gate::allows('delete', $project);
            return $project;
        });

        return view('livewire.project.listing', ['projects' => $projectsWithPermissions]);
    }

    #[On(['project-created', 'project-updated'])]
    public function refresh()
    {
        // Close the project form modal when a child component signals creation/update
        $this->project_form = null;
    }

    public function delete(Project $project)
    {
        Gate::authorize('delete', $project);
        $project->delete();
        $this->dispatch('project-deleted', $project->project_id);
    }

    public function editProject(int $projectId)
    {
        $project = Project::findOrFail($projectId);
        Gate::authorize('update', $project);
        // Store the selected project id and open the edit modal
        $this->editingProjectId = $projectId;
        $this->project_form = 'edit';
    }

    public function showDetail(int $projectId): void
    {
        $this->detailProjectId = $projectId;
        $this->detailProject = Project::select('project_id','title','description','created_at')
            ->find($projectId);
    }

    public function closeDetail(): void
    {
        $this->detailProjectId = null;
        $this->detailProject = null;
    }
}

