<?php

namespace App\Livewire\Sprint;

use Livewire\Component;
use App\Livewire\Forms\SprintForm;
use Illuminate\Support\Facades\Gate;
use App\Models\Project;

class Create extends Component
{
    public SprintForm $form;
    public int $projectId;

    public function updated($property)
    {
        if ($property === 'form.start_date' && !empty($this->form->start_date)) {
            $this->form->end_date = \Carbon\Carbon::parse($this->form->start_date)->addDays(7)->format('Y-m-d');
        }
    }

    public function render()
    {
        return view('livewire.sprint.create');
    }

    public function create()
    {
        Gate::authorize('create', [\App\Models\Sprint::class, Project::findOrFail($this->projectId)]);
        $this->form->project_id = $this->projectId;
        $this->form->save();
        $this->dispatch('sprint-created');
    }
}
