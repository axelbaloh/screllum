<?php

namespace App\Livewire\Project;

use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Share extends Component
{
    public Project $project;
    public $searchTerm = '';
    public $selectedUserId = null;
    public $selectedRoleId = null;
    public $users = [];
    public $successMessage = '';
    public $errorMessage = '';

    public function updatedSearchTerm()
    {
        if (strlen($this->searchTerm) >= 2) {
            // Rechercher les utilisateurs qui ne sont pas déjà dans le projet
            $existingUserIds = DB::table('projects_users')
                ->where('project_id', $this->project->project_id)
                ->pluck('user_id');

            $this->users = User::where(function ($query) {
                $query->where('name', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('firstname', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('email', 'like', '%' . $this->searchTerm . '%');
            })
                ->whereNotIn('id', $existingUserIds)
                ->limit(10)
                ->get();
        } else {
            $this->users = [];
        }
    }

    public function selectUser($userId)
    {
        $this->selectedUserId = $userId;
        $user = User::find($userId);
        $this->searchTerm = $user ? ($user->firstname . ' ' . $user->name . ' (' . $user->email . ')') : '';
        $this->users = [];
    }

    public function shareProject()
    {
        $this->validate([
            'selectedUserId' => 'required|exists:users,id',
            'selectedRoleId' => 'required|exists:roles,role_id',
        ]);

        // Vérifier que le rôle n'est pas admin
        $role = Role::find($this->selectedRoleId);
        if ($role && $role->name === 'admin') {
            $this->errorMessage = "Impossible d'attribuer le rôle admin via le partage.";
            return;
        }

        // Vérifier que l'utilisateur n'est pas déjà dans le projet
        $exists = DB::table('projects_users')
            ->where('project_id', $this->project->project_id)
            ->where('user_id', $this->selectedUserId)
            ->exists();

        if ($exists) {
            $this->errorMessage = "Cet utilisateur fait déjà partie du projet.";
            return;
        }

        // Ajouter l'utilisateur au projet
        DB::table('projects_users')->insert([
            'project_id' => $this->project->project_id,
            'user_id' => $this->selectedUserId,
            'role_id' => $this->selectedRoleId,
        ]);

        // Fermer le modal immédiatement
        $this->dispatch('close-share-modal');
        $this->dispatch('user-added');
    }

    public function closeModal()
    {
        $this->dispatch('close-share-modal');
    }

    public function render()
    {
        // Charger les rôles sauf admin dans render() pour éviter les problèmes de chargement
        $roles = Role::where('name', '!=', 'admin')->get();

        return view('livewire.project.share', [
            'roles' => $roles
        ]);
    }
}
