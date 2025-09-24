<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Userstory extends Model
{
    public function epic() 
    {
        return $this->belongsTo(Epic::class);
    }

    public function sprints()
    {
        return $this->belongsToMany(Sprint::class, 'userstories_sprints', 'story_id', 'sprint_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'users_userstories', 'user_id', 'story_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
