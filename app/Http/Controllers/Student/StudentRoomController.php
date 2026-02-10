<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomAssignment;
use Illuminate\Support\Facades\Auth;

class StudentRoomController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;

$approvedAssignment = $student->roomAssignments()
    ->where('status', 'approved')
    ->latest()
    ->first();

$pendingAssignment = $student->roomAssignments()
    ->where('status', 'pending')
    ->latest()
    ->first();

return view('student.dashboard', compact(
    'approvedAssignment',
    'pendingAssignment'
));
    }

    public function apply(Room $room)
{
    $userId = Auth::id();

    $exists = RoomAssignment::where('user_id', $userId)
        ->where('room_id', $room->id)
        ->whereIn('status', ['pending', 'active'])
        ->exists();

    if ($exists) {
        return back()->with('error', 'You already applied for this room.');
    }

    if ($room->occupied >= $room->capacity || $room->is_locked) {
        return back()->with('error', 'Room is not available.');
    }

    RoomAssignment::create([
        'user_id'     => $userId,
        'room_id'     => $room->id,
        'assigned_at' => now(),
        'status'      => 'pending',
    ]);

    return back()->with('success', 'Room request submitted.');
}

public function startApply(Room $room)
{
    $userId = auth()->id();

    $existing = RoomAssignment::where('user_id', $userId)
        ->whereIn('status', ['pending', 'approved'])
        ->first();

    if ($existing) {
        return back()->with('error', 'You already have an active request.');
    }

    RoomAssignment::create([
        'user_id' => $userId,
        'room_id' => $room->id,
        'status'  => 'pending',
    ]);

    return back()->with('success', 'Room request sent. Pending approval.');
}


    
}
