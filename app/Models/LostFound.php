<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LostFound extends Model
{
    protected $table = 'lost_found';

    protected $fillable = [
        'title', 'description', 'type', 'category',
        'location', 'image', 'status', 'posted_by',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
