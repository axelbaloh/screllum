<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Epic extends Model
{
    public function project() 
    {
        return $this->belongsTo(Project::class);
    }

    public function userstories()
    {
        return $this->hasMany(Userstory::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}

