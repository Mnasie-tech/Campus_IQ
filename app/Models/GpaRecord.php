<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GpaRecord extends Model
{
    protected $fillable = ['user_id', 'semester', 'academic_year', 'gpa'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->hasMany(GpaCourse::class);
    }
}
