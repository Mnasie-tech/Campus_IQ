<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistantQuestion extends Model
{
    protected $fillable = ['question', 'answer', 'category'];
}
