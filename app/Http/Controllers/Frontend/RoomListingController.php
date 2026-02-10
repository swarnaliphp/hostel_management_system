<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Category;
use App\Models\RoomAssignment;


class RoomListingController extends Controller
{
    public function index()
    {
        // Only fetch categories with a featured room
     $categories = Category::with('featuredRoom')
            ->where('status', 1)
            ->get();

        $rooms = Room::where('status', 'Available')
            ->latest()
            ->get();

        return view('rooms', compact('categories', 'rooms'));
    }

    // public function show(Room $room)
    // {
    //     if ($room->status !== 'Available') {
    //         abort(404);
    //     }

    //     return view('welcome', compact('room'));
    // }
  public function show(Room $room)
{
    // 🔍 Ensure room is actually loaded
    if (! $room->exists) {
        abort(404);
    }

    $assignment = null;

    if (auth()->check()) {
        $assignment = RoomAssignment::where('user_id', auth()->id())
            ->where('room_id', $room->id)
            ->first();
    }

    return view('room-details', compact('room', 'assignment'));
}
}
