<?php

namespace App\Livewire\Project;

use App\Models\Project;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

#[Layout('components.layout.base')]
class Kanban extends Component
{
    public Project $project;

    public $showEpicForm = null;

    public function render()
    {
        $epics = $this->project->epics()->with(['userstories.sprints'])->get();

        $sprints = $epics->flatMap(fn($epic) =>
            $epic->userstories->flatMap(fn($story) => $story->sprints)
        )->unique('sprint_id');

        return view('livewire.project.kanban', [
            'project' => $this->project,
            'sprints' => $sprints,
        ]);
    }

    public function createEpic()
    {
        $this->showEpicForm = 'create';
    }

    #[On('epic-created')]
    public function closeEpicForm()
    {
        $this->showEpicForm = null;
    }
}
