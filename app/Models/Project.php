<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
    ];

    public function epics()
    {
        return $this->hasMany(Epic::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'projects_users', 'user_id', 'project_id');
    }
}
