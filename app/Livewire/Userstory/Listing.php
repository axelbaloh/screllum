<?php

namespace App\Livewire\Userstory;

use App\Models\Epic;
use App\Models\Userstory;
use Livewire\Component;
use Livewire\Attributes\On;

class Listing extends Component
{
    public Epic $epic;

    public $showUserstoryForm;
    public ?int $editingStoryId = null;
    public $showUserstoryDetail = false;
    public $selectedUserstory = null;

    public function render()
    {
        $userstories = $this->epic->userstories()->with('sprints')->get();

        return view('livewire.userstory.listing', [
            'userstories' => $userstories,
        ]);
    }

    public function createUserstory()
    {
        $this->showUserstoryForm = 'create';
    }

    #[On(['userstory-created', 'userstory-updated'])]
    public function closeUserstoryForm()
    {
        $this->showUserstoryForm = null;
    }

    public function editUserstory(int $storyId)
    {
        $this->editingStoryId = $storyId;
        $this->showUserstoryForm = 'edit';
        $this->showUserstoryDetail = false;
    }

    public function deleteUserstory(int $storyId)
    {
        $userstory = Userstory::find($storyId);
        if ($userstory) {
            $userstory->delete();
            $this->showUserstoryDetail = false;
            $this->selectedUserstory = null;
        }
    }

    public function viewUserstoryDetail(int $storyId)
    {
        $this->selectedUserstory = Userstory::with(['sprints', 'epic'])->find($storyId);
        $this->showUserstoryDetail = true;
    }
}
