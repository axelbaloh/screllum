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

        // Récupérer toutes les epics avec leurs userstories (pas de filtrage, on surligne seulement côté vue)
        $epics = $this->project->epics()->with(['userstories.sprints' => function ($query) {
            $query->withPivot('state_id');
        }])->get();

        // Récupérer tous les états dans l'ordre du Kanban
        $states = State::orderBy('state_id')->get();
        // Indices par position plutôt que par nom (évite la casse/accents)
        $todoId = optional($states->get(0))->state_id;
        $inProgressId = optional($states->get(1))->state_id;
        $doneId = optional($states->get(2))->state_id;
        $firstStateId = optional($states->first())->state_id; // utilisé pour mapper null => première colonne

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
                // Mapper null vers la première colonne (logique identique au Kanban)
                $stateId = $currentSprint->pivot->state_id ?? $firstStateId;

                if ($stateId == $todoId) {
                    $todoCount++;
                    // Vérifier si en retard
                    if ($currentSprint->end_date < now()) {
                        $lateCount++;
                    }
                } elseif ($stateId == $inProgressId) {
                    $inProgressCount++;
                    // Vérifier si en retard
                    if ($currentSprint->end_date < now()) {
                        $lateCount++;
                    }
                } elseif ($stateId == $doneId) {
                    $doneCount++;
                }
            }
        }

        $totalTasks = $allUserStories->count();

        // Calculer l'avancement de chaque epic
        foreach ($epics as $epic) {
            $totalStories = $epic->userstories->count();
            if ($totalStories > 0) {
                $completedStories = 0;
                foreach ($epic->userstories as $story) {
                    // Vérifier si la story est dans au moins un sprint
                    if ($story->sprints->isNotEmpty()) {
                        // Trier les sprints par date de fin décroissante et prendre le premier
                        $currentSprint = $story->sprints->sortByDesc('end_date')->first();
                        if ($currentSprint) {
                            $pivotState = $currentSprint->pivot->state_id ?? $firstStateId;
                            if ($pivotState == $doneId) {
                                $completedStories++;
                            }
                        }
                    }
                }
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
