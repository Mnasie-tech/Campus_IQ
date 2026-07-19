<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscussionAnswer extends Model
{
    use HasFactory;

    protected $fillable = ['question_id', 'user_id', 'body', 'votes', 'reply_to_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(DiscussionQuestion::class, 'question_id');
    }

    public function replyTo()
    {
        return $this->belongsTo(DiscussionAnswer::class, 'reply_to_id');
    }
}