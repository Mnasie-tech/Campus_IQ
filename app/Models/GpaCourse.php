<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GpaCourse extends Model
{
    protected $fillable = ['gpa_record_id', 'course_name', 'credit', 'grade', 'grade_point'];

    public function record()
    {
        return $this->belongsTo(GpaRecord::class, 'gpa_record_id');
    }
}
