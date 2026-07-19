<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscussionVote extends Model
{
    protected $fillable = ['user_id', 'votable_type', 'votable_id', 'emoji'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}