<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Room;
use App\Models\RoomAssignment;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
       public function create(Room $room)
    {
        return view('student.profile.create', compact('room'));
    }

 public function store(Request $request, Room $room)
{
    $request->validate([
        'guardian_name'    => 'required|string|max:255',
        'address'          => 'required|string',
        'institute_name'   => 'required|string|max:255',
        'department'       => 'required|string|max:255',
        'course'           => 'required|string|max:255',
        'contact'          => 'required|string|max:10',
        'guardian_contact' => 'required|string|max:10',
        'photo'            => 'nullable|image|max:2048',
    ]);

    // 🔥 STEP 1: Prepare data
    $data = $request->except('photo');

    // 🔥 STEP 2: REQUIRED DB FIELDS
    $data['user_id'] = auth()->id();
    $data['can_view_fees'] = true;
    $data['can_request_leave'] = true;

    // 🔥 STEP 3: Upload photo
    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('students', 'public');
    }

    // 🔥 STEP 4: Save student
    try {
        \App\Models\Student::create($data);
    } catch (\Exception $e) {
        dd($e->getMessage()); // ← REMOVE AFTER DEBUG
    }

    // 🔥 STEP 5: Create room assignment (PENDING)
    \App\Models\RoomAssignment::create([
        'user_id'     => auth()->id(),
        'room_id'     => $room->id,
        'status'      => 'pending',
        'assigned_at' => now(),
    ]);

    // 🔥 STEP 6: Redirect
    return redirect()
        ->route('student.dashboard')
        ->with('success', 'Registration successful. Room request sent for approval.');
}


    
}
