<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Room;
use App\Models\User;
use App\Models\Student;

class RoomAssignment extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'assigned_at',
        'status',
        'approved_by',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'user_id');
    }

public function room()
{
    return $this->belongsTo(Room::class);
}

 public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
