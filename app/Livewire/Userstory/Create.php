<?php

namespace App\Livewire\Userstory;

use Livewire\Component;
use App\Livewire\Forms\UserstoryForm;
use App\Models\Epic;
use App\Models\State;
use App\Models\Userstory;
use App\Models\Project;
use Illuminate\Support\Facades\Gate;

class Create extends Component
{
    public UserstoryForm $form;

    public int $epicId;
    public $sprints = [];
    public $states = [];
    public $assign_sprint_ids = [];
    public $assign_state_id = null;
    private bool $initialized = false;

    public function render()
    {
        if (!$this->initialized) {
            $this->form->epic_id = $this->epicId;
            $this->states = State::orderBy('state_id')->get();
            $this->assign_state_id = $this->states->first()?->state_id;
            $epic = Epic::with('project.sprints')->find($this->epicId);
            $this->sprints = $epic?->project?->sprints ?? collect();
            $this->initialized = true;
        }
        return view('livewire.userstory.create');
    }

    public function create()
    {
        $epic = Epic::findOrFail($this->epicId);
        Gate::authorize('create', [Userstory::class, $epic->project]);

        $this->form->save();

        if (!empty($this->assign_sprint_ids) && $this->form->story_id) {
            $story = Userstory::find($this->form->story_id);
            $stateId = $this->assign_state_id ?: State::orderBy('state_id')->first()?->state_id;

            foreach ($this->assign_sprint_ids as $sprintId) {
                $story->sprints()->attach($sprintId, ['state_id' => $stateId]);
                $this->dispatch('sprint-board-refresh', sprintId: (int) $sprintId);
            }
        }

        $this->dispatch('userstory-created');
    }
}
