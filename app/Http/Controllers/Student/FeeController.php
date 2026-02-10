<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fee;

class FeeController extends Controller
{
      public function index(Request $request)
    {
        $user = auth()->user();

        if (!$user->student) {
            abort(403);
        }

        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $fees = Fee::where('student_id', $user->student->id)
            ->whereYear('fee_month', $year)
            ->whereMonth('fee_month', $month)
            ->orderBy('fee_month', 'desc')
            ->get();

        return view('student.fees.index', compact(
            'fees',
            'month',
            'year'
        ));
    }

     public function pay(Fee $fee)
    {
        $user = auth()->user();

        // 🔐 Ownership check
        if (!$user->student || $fee->student_id !== $user->student->id) {
            abort(403);
        }

        // 🔒 Payment rules
        if ($fee->status === 'paid' || !$fee->is_payable) {
            return back()->with('error', 'Fee cannot be paid.');
        }

        $fee->update([
            'status'  => 'paid',
            'paid_at'=> now(),
        ]);

        return back()->with('success', 'Fee paid successfully.');
    }
}
