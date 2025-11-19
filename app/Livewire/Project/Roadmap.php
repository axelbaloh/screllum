<?php

namespace App\Livewire\Project;

use App\Models\Project;
use App\Models\Epic;
use App\Models\State;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layout.base')]
class Roadmap extends Component
{
    public Project $project;
    public $search = '';

    public function render()
    {
        // Récupérer tous les sprints triés par date de début
        $sprints = $this->project->sprints()
            ->orderBy('start_date', 'asc')
            ->get();

        // Récupérer toutes les epics avec leurs userstories
        $epicsQuery = $this->project->epics()->with(['userstories.sprints']);

        if (!empty($this->search)) {
            $epicsQuery->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%')
                  ->orWhereHas('userstories', function($uq) {
                      $uq->where('name', 'like', '%' . $this->search . '%')
                         ->orWhere('description', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $epics = $epicsQuery->get();

        // Récupérer tous les états
        $states = State::all();
        $todoState = $states->where('name', 'À faire')->first();
        $inProgressState = $states->where('name', 'En cours')->first();
        $doneState = $states->where('name', 'Terminé')->first();

        // Collecter toutes les user stories du projet
        $allUserStories = $epics->flatMap(fn($epic) => $epic->userstories);

        // Calculer les statistiques par état
        $todoCount = 0;
        $inProgressCount = 0;
        $doneCount = 0;
        $lateCount = 0;

        foreach ($allUserStories as $story) {
            // Vérifier l'état actuel de la story dans son sprint
            $currentSprint = $story->sprints->sortByDesc('end_date')->first();
            if ($currentSprint) {
                $stateId = $currentSprint->pivot->state_id;

                if ($stateId == $todoState?->state_id) {
                    $todoCount++;
                    // Vérifier si en retard
                    if ($currentSprint->end_date < now()) {
                        $lateCount++;
                    }
                } elseif ($stateId == $inProgressState?->state_id) {
                    $inProgressCount++;
                    // Vérifier si en retard
                    if ($currentSprint->end_date < now()) {
                        $lateCount++;
                    }
                } elseif ($stateId == $doneState?->state_id) {
                    $doneCount++;
                }
            }
        }

        $totalTasks = $allUserStories->count();

        // Calculer l'avancement de chaque epic
        foreach ($epics as $epic) {
            $totalStories = $epic->userstories->count();
            if ($totalStories > 0) {
                $completedStories = $epic->userstories->filter(function ($story) use ($doneState) {
                    return $story->sprints->where('pivot.state_id', $doneState?->state_id)->isNotEmpty();
                })->count();
                $epic->progress = round(($completedStories / $totalStories) * 100);
            } else {
                $epic->progress = 0;
            }
        }

        return view('livewire.project.roadmap', [
            'project' => $this->project,
            'sprints' => $sprints,
            'epics' => $epics,
            'states' => $states,
            'todoCount' => $todoCount,
            'inProgressCount' => $inProgressCount,
            'doneCount' => $doneCount,
            'lateCount' => $lateCount,
            'totalTasks' => $totalTasks,
        ]);
    }
}
