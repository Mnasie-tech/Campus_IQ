<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    protected $fillable = [
        'title', 'description', 'course_name', 'department',
        'year', 'file_path', 'uploaded_by', 'approved',
    ];

    protected function casts(): array
    {
        return ['approved' => 'boolean'];
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }
}
