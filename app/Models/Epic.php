<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Epic extends Model
{
    protected $primaryKey = 'epic_id';

    protected $fillable = [
        'name',
        'description',
        'color',
        'project_id',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    public function userstories()
    {
        return $this->hasMany(Userstory::class, 'epic_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'epic_id');
    }

    /**
     * Retourne true si toutes les userstories de l'epic sont dans l'état "terminée" (state.name = "terminée")
     */
    public function isFinished(): bool
    {
        // Récupérer l'id de l'état "terminée"
        $finishedState = \App\Models\State::where('name', 'terminée')->first();
        if (!$finishedState) return false;

        // Pour chaque userstory, vérifier si elle a au moins une association avec state_id = terminée
        foreach ($this->userstories as $userstory) {
            $pivot = \DB::table('userstories_sprints')
                ->where('story_id', $userstory->story_id)
                ->where('state_id', $finishedState->state_id)
                ->first();
            if (!$pivot) {
                return false;
            }
        }
        return true;
    }
}

