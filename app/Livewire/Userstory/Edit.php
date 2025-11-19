<?php

namespace App\Livewire\Userstory;

use Livewire\Component;
use App\Livewire\Forms\UserstoryForm;
use App\Models\Userstory;
use App\Models\State;
use Illuminate\Support\Facades\Gate;

class Edit extends Component
{
    public UserstoryForm $form;

    public int $storyId;
    public $sprints = [];
    public $states = [];
    public $assign_sprint_ids = [];
    public $assign_state_id = null;
    private bool $initialized = false;

    public function render()
    {
        if (!$this->initialized) {
            $this->form->setUserstory($this->storyId);
            $this->states = State::orderBy('state_id')->get();
            $story = Userstory::with(['epic.project.sprints', 'sprints'])->findOrFail($this->storyId);
            $this->sprints = $story->epic?->project?->sprints ?? collect();
            $this->assign_sprint_ids = $story->sprints->pluck('sprint_id')->toArray();
            $this->assign_state_id = $story->sprints->first()?->pivot->state_id ?? $this->states->first()?->state_id;
            $this->initialized = true;
        }
        return view('livewire.userstory.edit');
    }

    public function edit()
    {
        $story = Userstory::with('epic.project')->findOrFail($this->storyId);
        Gate::authorize('update', [Userstory::class, $story->epic->project]);

        $this->form->save();

        $story = Userstory::with('sprints')->findOrFail($this->form->story_id ?? $this->storyId);
        $previousIds = $story->sprints->pluck('sprint_id')->all();
        $newIds = $this->assign_sprint_ids ?? [];
        $stateId = $this->assign_state_id ?: State::orderBy('state_id')->first()?->state_id;

        $story->sprints()->sync(array_fill_keys($newIds, ['state_id' => $stateId]));

        foreach (array_unique(array_merge($previousIds, $newIds)) as $sid) {
            $this->dispatch('sprint-board-refresh', sprintId: (int) $sid);
        }

        $this->dispatch('userstory-updated');
    }
}
