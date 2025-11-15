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
    public $assign_sprint_id = null;
    public $assign_state_id = null;
    private bool $initialized = false;

    public function render()
    {
        if (!$this->initialized) {
            $this->form->epic_id = $this->epicId;
            $this->states = State::orderBy('state_id')->get();
            $this->assign_state_id = optional($this->states->first())->state_id;
            $epic = Epic::with('project.sprints')->find($this->epicId);
            $this->sprints = optional(optional($epic)->project)->sprints ?? collect();
            $this->initialized = true;
        }
        return view('livewire.userstory.create');
    }

    public function create()
    {
        $epic = Epic::findOrFail($this->epicId);
        Gate::authorize('create', [Userstory::class, $epic->project]);

        $this->form->save();

        // Assign to sprint if selected
        if ($this->assign_sprint_id && $this->form->story_id) {
            $story = Userstory::find($this->form->story_id);
            if ($story) {
                $stateId = $this->assign_state_id ?: optional(State::orderBy('state_id')->first())->state_id;
                $story->sprints()->attach($this->assign_sprint_id, ['state_id' => $stateId]);
                // Notify board to refresh
                $this->dispatch('sprint-board-refresh', sprintId: (int) $this->assign_sprint_id);
            }
        }

        // Notify parent to refresh and close the modal
        $this->dispatch('userstory-created');
    }
}
