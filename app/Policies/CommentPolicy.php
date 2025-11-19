<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\Project;
use App\Models\User;
use App\Models\Epic;
use App\Models\Userstory;
use Illuminate\Support\Facades\DB;

class CommentPolicy
{
    /**
     * Détermine si l'utilisateur peut créer un commentaire.
     * Seuls les commentateurs peuvent créer des commentaires.
     */
    public function create(User $user, Project $project): bool
    {
        return DB::table('projects_users')
            ->join('roles', 'projects_users.role_id', '=', 'roles.role_id')
            ->where('projects_users.user_id', $user->id)
            ->where('projects_users.project_id', $project->project_id)
            ->where('roles.name', 'commentateur')
            ->exists();
    }

    /**
     * Détermine si l'utilisateur peut modifier un commentaire.
     * Seul l'auteur du commentaire peut le modifier.
     */
    public function update(User $user, Comment $comment): bool
    {
        return $comment->user_id === $user->id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer un commentaire.
     * Seul l'auteur du commentaire peut le supprimer.
     */
    public function delete(User $user, Comment $comment): bool
    {
        return $comment->user_id === $user->id;
    }
}
