<?php

namespace App\Livewire\Userstory;

use Livewire\Component;
use App\Livewire\Forms\UserstoryForm;

class Edit extends Component
{
    public UserstoryForm $form;
    
    public int $storyId;

    public function mount(int $storyId)
    {
        // Load the existing userstory data
        $this->form->setUserstory($storyId);
    }

    public function render()
    {
        return view('livewire.userstory.edit');
    }

    public function edit()
    {
        $this->form->save();
        // Notify parent to refresh and close the modal
        $this->dispatch('userstory-updated');
    }
}
