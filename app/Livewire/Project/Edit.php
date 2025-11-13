<?php

namespace App\Livewire\Project;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Livewire\Forms\ProjectForm;

class Edit extends Component
{
    public ProjectForm $form;

    public $project_form;

    public int $projectId;

    public function render()
    {
        // Load the project into the form before rendering (similar to Create pattern)
        if ($this->projectId && !$this->form->project_id) {
            $this->form->setProject($this->projectId);
        }

        return view('livewire.project.edit');
    }

    public function edit()
    {
        $this->form->save();
        $this->dispatch('project-updated');
    }

    #[On('project-deleted')]
    public function shouldClose($project_id)
    {
        if ($this->form->project === $project_id) {
            $this->reset();
        }
    }
}
