<?php

namespace App\Livewire\Epic;

use Livewire\Component;
use App\Livewire\Forms\EpicForm;

class Edit extends Component
{
    public EpicForm $form;

    public int $epicId;
    private bool $initialized = false;

    public function render()
    {
        if (!$this->initialized) {
            $this->form->setEpic($this->epicId);
            $this->initialized = true;
        }
        return view('livewire.epic.edit');
    }

    public function edit()
    {
        $this->form->save();
        $this->dispatch('epic-updated');
    }
}
