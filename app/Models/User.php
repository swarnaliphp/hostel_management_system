<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\RoomAssignment;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active'
    ];

      public function student() {
        return $this->hasOne(Student::class);
    }

    public function staff() {
        return $this->hasOne(Staff::class);
    }

    public function roomAssignments()
{
    return $this->hasMany(RoomAssignment::class, 'user_id',);
}

    public function activeRoom()
{
    return $this->hasOne(RoomAssignment::class, 'user_id')
        ->where('status', 'active');
}

public function pendingRoom()
    {
        return $this->hasOne(RoomAssignment::class, 'user_id')
            ->where('status', 'pending');
    }

    public function approvedRoomAssignments()
{
    return $this->hasMany(RoomAssignment::class, 'approved_by');
}


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
