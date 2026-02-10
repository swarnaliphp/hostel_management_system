<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leave;

class LeaveApprovalController extends Controller
{
     public function index()
    {
        return view('admin.leaves.index', [
            'leaves' => Leave::where('status', 'pending')->get()
        ]);
    }

    public function approve(Leave $leave)
    {
        $leave->update(['status' => 'approved']);
        return back()->with('success', 'Leave approved');
    }

    public function reject(Leave $leave)
    {
        $leave->update(['status' => 'rejected']);
        return back()->with('success', 'Leave rejected');
    }
}
