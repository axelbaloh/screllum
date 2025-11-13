<?php

namespace App\Livewire\Sprint;

use Livewire\Component;
use App\Livewire\Forms\SprintForm;

class Edit extends Component
{
    public SprintForm $form;
    public int $sprintId;
    private bool $initialized = false;

    public function updated($property)
    {
        if ($property === 'form.start_date' && !empty($this->form->start_date)) {
            $this->form->end_date = \Carbon\Carbon::parse($this->form->start_date)->addDays(7)->format('Y-m-d');
        }
    }

    public function render()
    {
        if (!$this->initialized) {
            $this->form->setSprint($this->sprintId);
            $this->initialized = true;
        }
        return view('livewire.sprint.edit');
    }

    public function edit()
    {
        $this->form->save();
        $this->dispatch('sprint-updated');
    }
}
