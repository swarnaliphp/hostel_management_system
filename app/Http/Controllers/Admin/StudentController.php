<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\RoomAssignment; 
use App\Models\Fee;            
use App\Models\Attendance; 
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
         $students = User::with([
        'activeRoom.room',
        'pendingRoom.room'
    ])->where('role', 'student')
    ->latest()
    ->get();

    return view('admin.students.index', compact('students'));
    }

    public function store(Request $request)
    {
        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password' => Hash::make($request->password),
            'role'      => 'student',
            'is_active' => 1,
        ]);

        return back()->with('success', 'Student added successfully');
    }

    public function update(Request $request, User $student)
    {
        $student->update($request->only('name', 'email', 'is_active'));
        return back()->with('success', 'Student updated');
    }

    public function destroy(User $student)
    {
        $student->delete();
        return back()->with('success', 'Student removed');
    }

      public function show(User $user, Request $request)
{
    $student = $user->student;

    // Selected month and year for filtering
    $selectedMonth = $request->input('month', now()->month);
    $selectedYear  = $request->input('year', now()->year);

    // Room Assignment (all for this student)
    $roomAssignment = RoomAssignment::with('room')
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->latest()
        ->first();

    // Fees for the selected month/year
    $unpaidFees = Fee::where('student_id', $student)
        ->whereYear('created_at', $selectedYear)
        ->whereMonth('created_at', $selectedMonth)
        ->get();

    // Attendance for the selected month/year
    $attendances = Attendance::where('student_id', $student)
        ->whereYear('created_at', $selectedYear)
        ->whereMonth('created_at', $selectedMonth)
        ->get();

    $attendancePercentage = $attendances->avg('percentage') ?? 0;

    // Leaves for the selected month/year
    $leaves = Leave::where('student_id', $student)
        ->whereYear('created_at', $selectedYear)
        ->whereMonth('created_at', $selectedMonth)
        ->get();

    return view('admin.students.show', compact(
        'user',
        'student',
        'roomAssignment',
        'unpaidFees',
        'attendances',
        'attendancePercentage',
        'leaves',
        'selectedMonth',
        'selectedYear'
    ));
}



    public function approveLeave(LeaveRequest $leave)
    {
        $leave->update(['status' => 'approved']);
        return back()->with('success', 'Leave approved');
    }

    public function rejectLeave(LeaveRequest $leave)
    {
        $leave->update(['status' => 'rejected']);
        return back()->with('success', 'Leave rejected');
    }
}
