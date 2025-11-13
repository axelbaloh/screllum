<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Userstory extends Model
{
    protected $primaryKey = 'story_id';

    protected $fillable = [
        'name',
        'description',
        'epic_id',
    ];

    public function epic()
    {
        return $this->belongsTo(Epic::class, 'epic_id', 'epic_id');
    }

    public function sprints()
    {
        return $this->belongsToMany(Sprint::class, 'userstories_sprints', 'story_id', 'sprint_id')
            ->withPivot('state_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'users_userstories', 'story_id', 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'story_id');
    }
}
