<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    public function userstories()
    {
        return $this->belongsToMany(Userstory::class, 'userstories_sprints', 'story_id', 'sprint_id');
    }
}
