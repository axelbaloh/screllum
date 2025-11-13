<?php

namespace App\Livewire\Epic;

use Livewire\Component;
use App\Livewire\Forms\EpicForm;
use Illuminate\Support\Facades\Gate;
use App\Models\Project;
use App\Models\Epic;

class Create extends Component
{
    public EpicForm $form;
    public int $projectId;

    public function render()
    {
        return view('livewire.epic.create');
    }

    public function create()
    {
        Gate::authorize('create', [Epic::class, Project::findOrFail($this->projectId)]);
        $this->form->project_id = $this->projectId;
        $this->form->save();
        $this->dispatch('epic-created');
    }
}
