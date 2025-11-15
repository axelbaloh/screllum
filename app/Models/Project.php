<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;
    protected $primaryKey = 'project_id';

    protected $fillable = [
        'title',
        'description',
    ];

    public function epics()
    {
        return $this->hasMany(Epic::class, 'project_id');
    }

    public function sprints()
    {
        return $this->hasMany(Sprint::class, 'project_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'projects_users', 'project_id', 'user_id')
            ->withPivot('role_id');
    }
}
