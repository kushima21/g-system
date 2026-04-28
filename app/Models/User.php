<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use App\Models\AllGrades;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'studentID',
        'name',
        'email',
        'department',
        'password',
        'role',
        'google_id',
        'google_token',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /* =========================================
     * RELATIONSHIPS
     * ========================================= */
    public function grades()
    {
        return $this->hasMany(AllGrades::class, 'studentID', 'studentID');
    }

    /* =========================================
     * SCOPES
     * ========================================= */
    public function scopeStudents($query)
    {
        return $query->where('role', 'like', '%student%');
    }

    public function scopeInstructors($query)
    {
        return $query->where('role', 'like', '%instructor%');
    }
}