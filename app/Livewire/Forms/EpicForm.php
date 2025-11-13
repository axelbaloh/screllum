<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Epic;

class EpicForm extends Form
{
    #[Validate('required|regex:/^EP\d{2}\s-\s.+$/')]
    public $name;

    #[Validate('nullable')]
    public $description;

    #[Validate('nullable')]
    public $color;

    #[Validate('required|integer|exists:projects,project_id')]
    public $project_id;

    #[Validate('nullable|integer|exists:epics,epic_id')]
    public $epic_id;

    public $epic;

    public function setEpic($epic_id)
    {
        $epic = Epic::findOrFail($epic_id);
        $this->epic = $epic_id;
        $this->epic_id = $epic_id;
        $this->fill($epic);
    }

    public function save()
    {
        $this->validate();
        $epic = $this->epic_id ? Epic::find($this->epic_id) : new Epic;
        $epic->fill($this->pull());
        $epic->save();
    }

    public function messages()
    {
        return [
            'name.regex' => 'Le titre doit respecter le format "EPXX - nom" (ex: EP01 - Authentification)',
        ];
    }
}
