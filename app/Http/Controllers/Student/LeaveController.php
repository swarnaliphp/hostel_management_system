<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
   // Display all leaves (current month)
    public function index()
    {
        $user = Auth::user();

        if (!$user->student) {
            return redirect()->route('student.dashboard')
                         ->with('error', 'Student profile not found.');
    }

        $studentId = $user->student->id;

        $leaves = Leave::where('student_id', $studentId)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->latest()
            ->get();

        return view('student.leaves.index', compact('leaves'));
    }

     // Show form to create leave
    public function create()
    {
        return view('student.leaves.create');
    }

    // Store new leave
    public function store(Request $request)
    {
        $request->validate([
            'from' => 'required|date|after_or_equal:today',
            'to' => 'required|date|after_or_equal:from',
            'reason' => 'required|string|max:255',
        ]);

        $user = Auth::user();

        if (!$user->student) {
             return redirect()->route('student.dashboard')->with('error', 'Student profile not found.');


        }

        Leave::create([
            'student_id' => $user->student->id,
            'from' => $request->from,
            'to' => $request->to,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('leaves.index')->with('success', 'Leave request submitted.');
    }
}
