<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SprintPolicy
{
    public function create(User $user, Project $project): bool
    {
        return DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.user_id', $user->id)
            ->where('projects_users.project_id', $project->project_id)
            ->whereIn('roles.name', ['admin', 'membre'])
            ->exists();
    }

    public function update(User $user, Project $project): bool
    {
        return $this->create($user, $project);
    }

    public function delete(User $user, Project $project): bool
    {
        return $this->create($user, $project);
    }
}
