<?php

namespace App\Livewire\Epic;

use Livewire\Component;
use App\Livewire\Forms\EpicForm;

class Edit extends Component
{
    public EpicForm $form;

    public int $epicId;

    public function mount(int $epicId)
    {
        // Initialize the form with the selected epic
        $this->form->setEpic($epicId);
    }

    public function render()
    {
        return view('livewire.epic.edit');
    }

    public function edit()
    {
        $this->form->save();
        // Notify parent to refresh and close the modal
        $this->dispatch('epic-updated');
    }
}
