<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Fee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\RoomAssignment;

class Student extends Model
{
     protected $fillable = [
        'user_id',
        'guardian_name',
        'contact',
        'guardian_contact',
        'institute_name',
        'department',
        'course',
        'address',
        'photo',
        'can_view_fees',
        'can_request_leave'
        ];

    public function user() {
        return $this->belongsTo(User::class);
    }


    public function roomAssignments()
    {
        return $this->hasMany(RoomAssignment::class, 'user_id', 'user_id');
    }

    public function activeRoom()
{
    return $this->hasOne(RoomAssignment::class, 'user_id', 'user_id')
        ->where('status', 'approved');
        // ->latest();
}

public function getRoomStatusAttribute()
{
    if ($this->activeRoom) return 'approved';
    if ($this->pendingRoom) return 'pending';
    return 'none';
}
public function pendingRoom()
    {
        return $this->hasOne(RoomAssignment::class, 'user_id', 'user_id')
            ->where('status', 'pending');
    }

    public function fees() {
        return $this->hasMany(Fee::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }
}
