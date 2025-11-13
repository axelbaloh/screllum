<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Project;
use App\Models\Role;

class ProjectForm extends Form
{
    #[Validate('required')]
    public $title;

    #[Validate('nullable')]
    public $description;

    // Track the existing project's primary key (custom key name project_id)
    #[Validate('nullable|integer|exists:projects,project_id')]
    public $project_id;

    public $project;

    public function setProject($project_id)
    {
        $project = Project::findOrFail($project_id);
        // store both legacy $project and the validated $project_id for clarity
        $this->project = $project_id;
        $this->project_id = $project_id;
        $this->fill($project);
    }

    public function save()
    {
        $this->validate();
    // Determine if updating or creating: update when project_id present
    $project = $this->project_id ? Project::find($this->project_id) : new Project;
        $project->fill($this->pull());
        $project->save();

        // Attach the creating/updating user to the project with the 'admin' role (or first role available)
        $user = auth()->user();
        if ($user) {
            $role = Role::firstWhere('name', 'admin') ?: Role::first();
            $roleId = $role?->role_id ?? null;
            if ($roleId !== null) {
                // Use syncWithoutDetaching to avoid duplicate pivot insertion if already attached
                $project->users()->syncWithoutDetaching([
                    $user->id => ['role_id' => $roleId],
                ]);
            }
        }
    }
}
