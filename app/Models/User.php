<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function profile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function materials()
    {
        return $this->hasMany(StudyMaterial::class, 'uploaded_by');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function gpaRecords()
    {
        return $this->hasMany(GpaRecord::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
