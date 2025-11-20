<?php

namespace App\Livewire\Project;

use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use App\Models\Epic;
use Illuminate\Support\Facades\Gate;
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

    private function userCanShare(): bool
    {
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $this->project->project_id)
            ->where('projects_users.user_id', auth()->id())
            ->value('roles.name');
        return $roleName && $roleName !== 'commentateur';
    }

    public function closeModal(): void
    {
        $this->dispatch('close-share-modal');
    }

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
        $this->errorMessage = '';
        $this->successMessage = '';
    }

    public function updatedSelectedRoleId($value)
    {
        // Normaliser la valeur vide
        if ($value === '') {
            $this->selectedRoleId = null;
        }
    }

    public function shareProject()
    {
        // Autorisation
        if (!$this->userCanShare()) {
            $this->errorMessage = "Vous n'êtes pas autorisé à partager ce projet.";
            return;
        }

        // Validation entrée
        try {
            $this->validate([
                'selectedUserId' => 'required|exists:users,id',
                'selectedRoleId' => 'required|exists:roles,role_id',
            ]);
        } catch (\Throwable $e) {
            $this->errorMessage = "Données invalides.";
            return;
        }

        // Rôle admin interdit
        if (Role::where('role_id', $this->selectedRoleId)->value('name') === 'admin') {
            $this->errorMessage = "Impossible d'attribuer le rôle admin via le partage.";
            return;
        }

        // Présence déjà dans le projet
        if (DB::table('projects_users')
            ->where('project_id', $this->project->project_id)
            ->where('user_id', $this->selectedUserId)
            ->exists()) {
            $this->errorMessage = "Cet utilisateur fait déjà partie du projet.";
            return;
        }

        // Insertion
        DB::table('projects_users')->insert([
            'project_id' => $this->project->project_id,
            'user_id' => $this->selectedUserId,
            'role_id' => $this->selectedRoleId,
        ]);

        // Reset et feedback
        $this->selectedUserId = null;
        $this->selectedRoleId = null;
        $this->searchTerm = '';
        $this->errorMessage = '';
        $this->successMessage = "Utilisateur ajouté au projet.";

        // Rafraîchir + fermer
        $this->dispatch('user-added');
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
