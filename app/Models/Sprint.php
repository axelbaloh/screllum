<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    protected $primaryKey = 'sprint_id';

    public function userstories()
    {
        return $this->belongsToMany(Userstory::class, 'userstories_sprints', 'sprint_id', 'story_id');
    }

}
