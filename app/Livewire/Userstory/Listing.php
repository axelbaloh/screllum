<?php

namespace App\Livewire\Userstory;

use App\Models\Epic;
use App\Models\Userstory;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Gate;

class Listing extends Component
{
    public Epic $epic;
    public $search = '';

    public $showUserstoryForm;
    public ?int $editingStoryId = null;
    public $showUserstoryDetail = false;
    public $selectedUserstory = null;
    public $searchUserTerm = '';
    public $searchResults = [];
    public $assignedUsers = [];

    public function render()
    {
        $userstories = $this->epic->userstories()->with('sprints')->get();

        return view('livewire.userstory.listing', [
            'userstories' => $userstories,
            'canManageUserstory' => Gate::allows('create', [Userstory::class, $this->epic->project]),
        ]);
    }

    public function createUserstory()
    {
        Gate::authorize('create', [Userstory::class, $this->epic->project]);
        $this->showUserstoryForm = 'create';
    }

    #[On(['userstory-created', 'userstory-updated'])]
    public function closeUserstoryForm()
    {
        $this->showUserstoryForm = null;
    }

    public function editUserstory(int $storyId)
    {
        Gate::authorize('update', [Userstory::class, $this->epic->project]);
        $this->editingStoryId = $storyId;
        $this->showUserstoryForm = 'edit';
        $this->showUserstoryDetail = false;
    }

    public function deleteUserstory(int $storyId)
    {
        Gate::authorize('delete', [Userstory::class, $this->epic->project]);
        $userstory = Userstory::find($storyId);
        if ($userstory) {
            $userstory->delete();
            $this->showUserstoryDetail = false;
            $this->selectedUserstory = null;
        }
    }

    public function viewUserstoryDetail(int $storyId)
    {
        $this->selectedUserstory = Userstory::with(['sprints', 'epic', 'users'])->find($storyId);
        $this->assignedUsers = $this->selectedUserstory->users->pluck('id')->toArray();
        $this->showUserstoryDetail = true;
        $this->searchUserTerm = '';
        $this->searchResults = [];
    }

    public function updatedSearchUserTerm()
    {
        if (strlen($this->searchUserTerm) >= 2 && $this->selectedUserstory) {
            // Récupérer les membres du projet
            $projectUserIds = $this->epic->project->users()->pluck('users.id');

            $this->searchResults = \App\Models\User::whereIn('id', $projectUserIds)
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->searchUserTerm . '%')
                        ->orWhere('firstname', 'like', '%' . $this->searchUserTerm . '%')
                        ->orWhere('email', 'like', '%' . $this->searchUserTerm . '%');
                })
                ->limit(10)
                ->get();
        } else {
            $this->searchResults = [];
        }
    }

    public function toggleUserAssignment($userId)
    {
        if (!$this->selectedUserstory) return;

        $story = Userstory::find($this->selectedUserstory->story_id);

        if (in_array($userId, $this->assignedUsers)) {
            // Détacher l'utilisateur
            $story->users()->detach($userId);
            $this->assignedUsers = array_diff($this->assignedUsers, [$userId]);
        } else {
            // Attacher l'utilisateur
            $story->users()->attach($userId);
            $this->assignedUsers[] = $userId;
        }

        // Recharger la userstory avec les utilisateurs
        $this->selectedUserstory = Userstory::with(['sprints', 'epic', 'users'])->find($this->selectedUserstory->story_id);
        $this->searchUserTerm = '';
        $this->searchResults = [];
    }
}
