<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
     public function index()
    {
        $staffs = User::where('role', 'staff')->get();
        return view('admin.staff.index', compact('staffs'));
    }

    public function store(Request $request)
    {
        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password' => Hash::make($request->password),
            'role'      => 'staff',
            'is_active' => 1,
        ]);

        return back()->with('success', 'Staff added');
    }
}
