<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fee;
use App\Models\Leave;
use App\Models\RoomAssignment;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class DashboardController extends Controller
{
     public function index()
    {
        $user = Auth::user();

       // ✅ Approved room
$approvedAssignment = RoomAssignment::with('room')
    ->where('user_id', $user->id)
    ->where('status', 'approved')
    ->first();

// ✅ Pending request (boolean)
$pendingAssignment = RoomAssignment::where('user_id', $user->id)
    ->where('status', 'pending')
    ->exists();


            
        // ✅ Default values
        $dueFees = 0;
        $attendancePercentage = 0;
        $unpaidFees = collect(); 
        $leave = collect();
        $selectedMonth = $request->month ?? date('m');  // e.g., '01' to '12'
        $selectedYear  = $request->year ?? date('Y');   // e.g., '2026'

        // ✅ Month filter (optional, default = current month)
        $month = request('month', now()->format('Y-m'));
        $start = \Carbon\Carbon::parse($month)->startOfMonth();
        $end   = \Carbon\Carbon::parse($month)->endOfMonth();

        // ✅ Only if student profile exists
        if ($user->student) {

            $studentId = $user->student->id;

         // 🔹 Fees (student-based, month-wise)
        // Fetch unpaid fees as a collection for the table
        $unpaidFees = Fee::where('student_id', $studentId)
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth)
            ->where('status', 'unpaid')
            ->get();

        // Calculate total due
        $dueFees = $unpaidFees->sum('amount');

        // 🔹 Attendance Percentage (student-based, month-wise)
        $totalDays = Attendance::where('student_id', $studentId)
            ->whereBetween('date', [$start, $end])
            ->count();

        $presentDays = Attendance::where('student_id', $studentId)
            ->whereBetween('date', [$start, $end])
            ->where('status', 'present')
            ->count();

        $attendancePercentage = $totalDays 
            ? round(($presentDays / $totalDays) * 100, 1)
            : 0;

        // ✅ Leaves
        $leave = Leave::where('student_id', $studentId)
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth)
            ->get();
    }
// dd([
//     'assignment' => $currentAssignment,
//     'status' => optional($currentAssignment)->status,
//     'room_no' => optional(optional($currentAssignment)->room)->room_no,
// ]);
    return view('student.dashboard', compact(
        'approvedAssignment',
        'pendingAssignment',
        'dueFees',
        'attendancePercentage',
        'unpaidFees',
        'leave',
        'selectedMonth',
        'selectedYear'
    ));
    }

    public function rooms()
    {
        return view('student.rooms');
    }
    public function details()
{
    return view('student.details');
}

public function storeDetails(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'guardian_name' => 'required|string|max:255',
        'address' => 'required|string',
        'institute_name' => 'required|string|max:255',
        'department' => 'required|string|max:255',
        'course' => 'required|string|max:255',
        'email' => 'required|email',
        'contact' => 'required|string|max:15',
        'guardian_contact' => 'required|string|max:15',
        'photo' => 'nullable|image|max:2048',
    ]);

    // Save logic here (table: students or profiles)
    // After saving → redirect to room booking page

    return redirect()->route('rooms.index')
        ->with('success', 'Student details saved. You can now book a room.');
}

}
