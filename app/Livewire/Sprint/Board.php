<?php

namespace App\Livewire\Sprint;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Sprint;
use App\Models\State;
use App\Models\Userstory;
use Illuminate\Support\Facades\DB;

class Board extends Component
{
    public Sprint $sprint;

    public function getStatesProperty()
    {
        return State::orderBy('state_id')->get();
    }

    public function moveStory(int $storyId, int $stateId): void
    {
        if (!$this->canChangeState()) {
            return;
        }
        if (!State::where('state_id', $stateId)->exists()) {
            return;
        }

        $this->sprint->userstories()->updateExistingPivot($storyId, ['state_id' => $stateId]);
        $this->refreshBoard();
        $this->dispatch('userstory-state-updated');
    }

    public function moveStoryFromBoard(int $storyId, ?int $fromSprintId, int $stateId): void
    {
        if (!$this->canChangeState()) {
            return;
        }
        if (!State::where('state_id', $stateId)->exists()) {
            return;
        }

        // Attach/update to current sprint with target state
        $this->sprint->userstories()->syncWithoutDetaching([
            $storyId => ['state_id' => $stateId],
        ]);

        // If coming from another sprint, detach there (move semantics)
        if ($fromSprintId && $fromSprintId !== $this->sprint->sprint_id) {
            $story = Userstory::find($storyId);
            if ($story) {
                $story->sprints()->detach($fromSprintId);
            }
            // Ask source board to refresh
            $this->dispatch('sprint-board-refresh', sprintId: $fromSprintId);
        }

        $this->refreshBoard();
        $this->dispatch('userstory-state-updated');
    }

    #[On('sprint-board-refresh')]
    public function handleRefresh(int $sprintId): void
    {
        if ($sprintId === $this->sprint->sprint_id) {
            $this->refreshBoard();
        }
    }

    private function refreshBoard(): void
    {
        $this->sprint->refresh();
        $this->sprint->load(['userstories' => function ($q) {
            $q->withPivot('state_id')->with('epic');
        }]);
    }

    public function render()
    {
        $userstories = $this->sprint->userstories()->withPivot('state_id')->with('epic')->get();

        $grouped = [];
        $firstStateId = optional($this->states->first())->state_id;
        foreach ($this->states as $state) {
            $grouped[$state->state_id] = $userstories->filter(function ($us) use ($state, $firstStateId) {
                $pivotState = $us->pivot->state_id ?? null;
                if ($state->state_id === $firstStateId) {
                    return $pivotState === null || $pivotState === $state->state_id;
                }
                return $pivotState === $state->state_id;
            });
        }

        // Rôle utilisateur sur le projet (bloquer commentateur)
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $this->sprint->project_id)
            ->where('projects_users.user_id', auth()->id())
            ->value('roles.name');
        $canChangeState = $roleName && $roleName !== 'commentateur';

        return view('livewire.sprint.board', [
            'states' => $this->states,
            'grouped' => $grouped,
            'canChangeState' => $canChangeState,
        ]);
    }

    private function canChangeState(): bool
    {
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $this->sprint->project_id)
            ->where('projects_users.user_id', auth()->id())
            ->value('roles.name');
        return $roleName && $roleName !== 'commentateur';
    }
}
