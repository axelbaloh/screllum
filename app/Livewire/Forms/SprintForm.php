<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Sprint;
use Carbon\Carbon;

class SprintForm extends Form
{
    #[Validate('required|string|max:255')]
    public $name;

    #[Validate('required|date')]
    public $start_date;

    #[Validate('nullable|date|after_or_equal:start_date')]
    public $end_date;

    #[Validate('required|integer|exists:projects,project_id')]
    public $project_id;

    #[Validate('nullable|integer|exists:sprints,sprint_id')]
    public $sprint_id;

    public $sprint;

    public function setSprint($sprint_id)
    {
        $sprint = Sprint::findOrFail($sprint_id);
        $this->sprint = $sprint_id;
        $this->sprint_id = $sprint_id;
        $this->fill($sprint);
    }

    public function save()
    {
        // Calcul automatique de end_date si non fournie
        if (empty($this->end_date) && !empty($this->start_date)) {
            $this->end_date = Carbon::parse($this->start_date)->addDays(7)->format('Y-m-d');
        }

        $this->validate();

        $sprint = $this->sprint_id ? Sprint::find($this->sprint_id) : new Sprint;
        $sprint->fill($this->pull());
        $sprint->save();
    }
}
