<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Userstory;

class UserstoryForm extends Form
{
    #[Validate('required|regex:/^US\d{2}\s-\s.+$/')]
    public $name;

    #[Validate('nullable')]
    public $description;

    #[Validate('required|integer|exists:epics,epic_id')]
    public $epic_id;

    #[Validate('nullable|integer|exists:userstories,story_id')]
    public $story_id;

    public $userstory;

    public function setUserstory($story_id)
    {
        $userstory = Userstory::findOrFail($story_id);
        $this->userstory = $story_id;
        $this->story_id = $story_id;
        $this->fill($userstory);
    }

    public function save()
    {
        $this->validate();
        // Determine if updating or creating: update when story_id present
        $userstory = $this->story_id ? Userstory::find($this->story_id) : new Userstory;
        $userstory->fill($this->pull());
        $userstory->save();

        // Store the story_id for use after save (e.g., sprint assignment)
        $this->story_id = $userstory->story_id;
    }

    public function messages()
    {
        return [
            'name.regex' => 'Le nom doit respecter le format "USXX - nom" (ex: US01 - Connexion utilisateur)',
        ];
    }
}
