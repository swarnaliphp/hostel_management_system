<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Room;

class FrontendController extends Controller
{
    public function index()
    {
        $categories = Category::with(['rooms' => function ($q) {
            $q->where('status', 'available');
        }])->get();

        return view('welcome', compact('categories'));
    }

    public function show($id)
{
    $room = Room::findOrFail($id); // Get the room by ID
    return view('welcome', compact('room'));
}


}


//  $table->foreignId('user_id')
//                 ->constrained('users')
//                 ->onDelete('cascade');

//             $table->foreignId('room_id')
//                 ->constrained('rooms')
//                 ->onDelete('cascade');

//             $table->date('assigned_at');
//             $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');