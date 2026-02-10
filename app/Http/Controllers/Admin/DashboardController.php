<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Room;
use App\Models\Leave;

class DashboardController extends Controller
{
     public function index(){
        // dd('ADMIN DASHBOARD CONTROLLER HIT');
       return view('admin.index', [
            // Total active students
            'activeStudents' => User::where('role', 'student')
                                    ->where('is_active', 1)
                                    ->count(),

            // Available rooms (assumes status or available_beds column)
            'availableRooms' => Room::where('status', 'Available')->count(),

            // Total staff
            'totalStaff' => User::where('role', 'staff')->count(),

            // Pending student requests (leave / room / any request table)
            'studentRequests' => Leave::where('status', 'pending')->count(),
        ]);
    }
}

