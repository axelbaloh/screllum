<?php

namespace App\Livewire\Userstory;

use Livewire\Component;
use App\Livewire\Forms\UserstoryForm;

class Create extends Component
{
    public UserstoryForm $form;
    
    public int $epicId;

    public function mount(int $epicId)
    {
        // Initialize the form with the epic ID
        $this->form->epic_id = $epicId;
    }

    public function render()
    {
        return view('livewire.userstory.create');
    }

    public function create()
    {
        $this->form->save();
        // Notify parent to refresh and close the modal
        $this->dispatch('userstory-created');
    }
}
