<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $primaryKey = 'comment_id';
    
    protected $fillable = [
        'content',
        'epic_id',
        'story_id',
        'user_id',
    ];

    public function epic()
    {
        return $this->belongsTo(Epic::class, 'epic_id', 'epic_id');
    }

    public function userstory()
    {
        return $this->belongsTo(Userstory::class, 'story_id', 'story_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
