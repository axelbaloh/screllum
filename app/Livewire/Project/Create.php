<?php

namespace App\Livewire\Project;

use Livewire\Component;
use App\Livewire\Forms\ProjectForm;

class Create extends Component
{
    public ProjectForm $form;

    public $project_form;

    public function render()
    {
        return view('livewire.project.create');
    }

    public function create()
    {
        $this->form->save();
        // Notify parent/listing to refresh and close the modal
        $this->dispatch('project-created');
    }

}
