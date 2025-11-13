<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    protected $primaryKey = 'sprint_id';

    protected $fillable = ['name', 'start_date', 'end_date', 'project_id'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    public function userstories()
    {
        return $this->belongsToMany(Userstory::class, 'userstories_sprints', 'sprint_id', 'story_id')
            ->withPivot('state_id');
    }

}
