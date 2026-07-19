<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscussionQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'body', 'votes', 'best_answer_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(DiscussionAnswer::class, 'question_id')->orderByDesc('votes');
    }

    public function bestAnswer()
    {
        return $this->belongsTo(DiscussionAnswer::class, 'best_answer_id');
    }
}