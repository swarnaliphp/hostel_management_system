<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fee;

class FeeController extends Controller
{
     public function index()
    {
        return view('admin.fees.index', [
            'fees' => Fee::all()
        ]);
    }

    public function store(Request $request)
    {
        Fee::create($request->all());
        return back()->with('success', 'Fee recorded');
    }
}
