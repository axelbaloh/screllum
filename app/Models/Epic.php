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
}

