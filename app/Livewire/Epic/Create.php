<?php

namespace App\Livewire\Epic;

use Livewire\Component;
use App\Livewire\Forms\EpicForm;

class Create extends Component
{
    public EpicForm $form;
    
    public int $projectId;

    public function mount(int $projectId)
    {
        // Initialize the form with the project ID
        $this->form->project_id = $projectId;
    }

    public function render()
    {
        return view('livewire.epic.create');
    }

    public function create()
    {
        $this->form->save();
        // Notify parent to refresh and close the modal
        $this->dispatch('epic-created');
    }
}
