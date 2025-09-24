<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'content',
    ];

    public function epic() 
    {
        return $this->belongsTo(Epic::class);
    }

    public function userstory() 
    {
        return $this->belongsTo(Userstory::class);
    }

    public function user() 
    {
        return $this->belongsTo(User::class);
    }
}
