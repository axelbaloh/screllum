<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProjectPolicy
{
    public function update(User $user, Project $project): bool
    {
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $project->project_id)
            ->where('projects_users.user_id', $user->id)
            ->value('roles.name');

        return $roleName === 'admin';
    }

    public function delete(User $user, Project $project): bool
    {
        $roleName = DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.project_id', $project->project_id)
            ->where('projects_users.user_id', $user->id)
            ->value('roles.name');

        return $roleName === 'admin';
    }
}
