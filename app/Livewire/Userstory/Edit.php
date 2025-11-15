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
    public $assign_sprint_id = null;
    public $assign_state_id = null;
    private bool $initialized = false;

    public function render()
    {
        if (!$this->initialized) {
            $this->form->setUserstory($this->storyId);
            $this->states = State::orderBy('state_id')->get();
            $story = Userstory::with(['epic.project.sprints', 'sprints'])->findOrFail($this->storyId);
            $projectSprints = optional(optional($story->epic)->project)->sprints ?? collect();
            $this->sprints = $projectSprints;
            $current = $story->sprints->first();
            if ($current) {
                $this->assign_sprint_id = $current->sprint_id;
                $this->assign_state_id = $current->pivot->state_id ?? optional($this->states->first())->state_id;
            } else {
                $this->assign_state_id = optional($this->states->first())->state_id;
            }
            $this->initialized = true;
        }
        return view('livewire.userstory.edit');
    }

    public function edit()
    {
        $story = Userstory::with('epic.project')->findOrFail($this->storyId);
        Gate::authorize('update', [Userstory::class, $story->epic->project]);

        $this->form->save();

        // Update sprint assignment (single sprint selection semantics)
        $story = Userstory::with('sprints')->findOrFail($this->form->story_id ?? $this->storyId);
        $previousIds = $story->sprints->pluck('sprint_id')->all();
        $refreshedIds = [];

        // Detach from all sprints if none selected
        if (!$this->assign_sprint_id) {
            if (!empty($previousIds)) {
                $story->sprints()->detach();
                $refreshedIds = array_unique(array_merge($refreshedIds, $previousIds));
            }
        } else {
            // Detach all others, keep only selected
            $keepId = (int) $this->assign_sprint_id;
            $currentIds = $previousIds;
            $toDetach = array_values(array_diff($currentIds, [$keepId]));
            if (!empty($toDetach)) {
                $story->sprints()->detach($toDetach);
                $refreshedIds = array_unique(array_merge($refreshedIds, $toDetach));
            }
            // Attach or update selected sprint with chosen state
            $stateId = $this->assign_state_id ?: optional(State::orderBy('state_id')->first())->state_id;
            $story->sprints()->syncWithoutDetaching([$keepId => ['state_id' => $stateId]]);
            $refreshedIds[] = $keepId;
        }

        // Notify boards to refresh where needed
        foreach (array_unique($refreshedIds) as $sid) {
            $this->dispatch('sprint-board-refresh', sprintId: (int) $sid);
        }

        // Notify parent to refresh and close the modal
        $this->dispatch('userstory-updated');
    }
}
