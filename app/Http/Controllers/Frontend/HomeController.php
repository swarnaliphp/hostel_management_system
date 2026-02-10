<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Room;
use App\Models\RoomAssignment;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
        public function index()
    {
        // Get all active categories with their featured room (only one room per category)
        $categories = Category::with('featuredRoom')
            ->where('status', 1)
            ->get();

        // Latest 6 available rooms for the room listing section
        $rooms = Room::where('status', 'Available')
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('categories', 'rooms'));
    }

    public function show($id)
    {
        $room = Room::findOrFail($id);

    $assignment = null;

    if (Auth::check() && Auth::user()->role === 'student') {
        $assignment = RoomAssignment::where('user_id', Auth::id())
            ->where('room_id', $room->id)
            ->whereIn('status', ['pending', 'active'])
            ->first();
    }

    return view('room-details', compact('room', 'assignment'));
    }

    public function contact(){
        return view('contact');
    }
}
