<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Student;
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
    // Check if student profile exists
    $student = Student::where('user_id', auth()->id())->first();

    if (! $student) {
        // 🚀 redirect to registration page
        return redirect()->route('student.profile.create', $room->id);
    }

    // If already registered, prevent duplicate request
    $existing = RoomAssignment::where('user_id', auth()->id())
        ->whereIn('status', ['pending', 'approved'])
        ->exists();

    if ($existing) {
        return back()->with('error', 'You already have a room request.');
    }

    // Create assignment ONLY for registered students
    RoomAssignment::create([
        'user_id' => auth()->id(),
        'room_id' => $room->id,
        'status'  => 'pending',
        'assigned_at' => now(),
    ]);

    return redirect()->route('student.dashboard')
        ->with('success', 'Room request sent for approval.');
}


    
}
