<?php

namespace App\Livewire\Epic;

use App\Models\Epic;
use App\Models\Project;
use App\Models\Userstory;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Component;

class Listing extends Component
{
    public Project $project;
    #[Reactive]
    public $search = '';

    public $showEpicForm = null;
    public ?int $editingEpicId = null;
    public ?int $openDropdownEpicId = null;
    public $showEpicDetail = false;
    public $selectedEpic = null;

    public $showUserstoryForm = null;
    public ?int $editingUserstoryEpicId = null;

    private function setSelectedEpic(int $epicId): void
    {
        $this->selectedEpic = Epic::with('userstories')->find($epicId);
    }

    public function render()
    {
        // Pas de filtrage côté serveur, la recherche ne sert qu'au surlignage
        $epics = $this->project->epics()->with(['userstories.sprints'])->get();

        return view('livewire.epic.listing', [
            'epics' => $epics,
            'canManageEpic' => Gate::allows('update', [Epic::class, $this->project]),
            'canCreateUserstory' => Gate::allows('create', [Userstory::class, $this->project]),
        ]);
    }

    public function toggleDropdown(int $epicId)
    {
        $this->openDropdownEpicId = $this->openDropdownEpicId === $epicId ? null : $epicId;
    }

    public function editEpic(int $epicId)
    {
        Gate::authorize('update', [Epic::class, $this->project]);
        $this->editingEpicId = $epicId;
        $this->showEpicForm = 'edit';
        $this->openDropdownEpicId = null;
    }

    #[On(['epic-created', 'epic-updated'])]
    public function refreshEpics()
    {
        // Rafraîchit automatiquement la liste via render()
        $this->showEpicForm = null;
    }

    public function deleteEpic(int $epicId)
    {
        Gate::authorize('delete', [Epic::class, $this->project]);
        $epic = Epic::find($epicId);
        if ($epic) {
            $epic->delete();
            $this->openDropdownEpicId = null;
            $this->selectedEpic = null;
            $this->showEpicDetail = false;
        }
    }

    public function viewEpicDetail(int $epicId)
    {
        $this->setSelectedEpic($epicId);
        $this->showEpicDetail = true;
        $this->openDropdownEpicId = null;
    }

    public function createUserstory(int $epicId)
    {
        Gate::authorize('create', [Userstory::class, $this->project]);
        $this->editingUserstoryEpicId = $epicId;
        $this->showUserstoryForm = 'create';
    }

    #[On(['userstory-created', 'userstory-updated', 'userstory-state-updated'])]
    public function closeUserstoryForm()
    {
        $this->showUserstoryForm = null;
    }

    #[On('comment-created')]
    public function refreshSelectedEpicAfterComment()
    {
        if ($this->selectedEpic) {
            $this->setSelectedEpic($this->selectedEpic->epic_id);
        }
    }
}
