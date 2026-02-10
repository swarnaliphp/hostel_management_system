<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomAssignment;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class AdminRoomApprovalController extends Controller
{
    public function index()
    {
        $requests = RoomAssignment::with(['user', 'room'])
            ->where('status', 'pending')
            ->get();

        return view('admin.rooms.requests', compact('requests'));
    }

    /**
     * Approve room request
     */
//     public function approve(RoomAssignment $assignment)
// {
//     //  dd($assignment->id, $assignment->status);
//     if ($assignment->status !== 'pending') {
//         return back()->with('error', 'Request already processed.');
//     }

//     $room = $assignment->room;

//     // Safety checks
//     if ($room->is_locked) {
//         return back()->with('error', 'Room is locked.');
//     }

//     if ($room->occupied >= $room->capacity) {
//         return back()->with('error', 'Room already full.');
//     }

//     // 🔒 Deactivate any previous active room for this user
//     RoomAssignment::where('user_id', $assignment->user_id)
//         ->where('status', 'active')
//         ->where('id', '!=', $assignment->id)
//         ->update(['status' => 'inactive']);

//     // ✅ Approve & activate this assignment
//     $assignment->update([
//         'status' => 'active',   
//         'approved_by' => auth()->id(),       // 🔥 IMPORTANT FIX
//         'assigned_at' => now(),
//     ]);

//     // Increase occupancy
//     $room->increment('occupied');

//     return back()->with('success', 'Room approved and allotted.');
// }

public function approve(RoomAssignment $assignment)
{
    DB::transaction(function () use ($assignment) {

        // reject all other pending
        RoomAssignment::where('user_id', $assignment->user_id)
            ->where('status', 'pending')
            ->where('id', '!=', $assignment->id)
            ->update(['status' => 'rejected']);

        $assignment->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    });

    return back()->with('success', 'Room approved successfully');
}


    /**
     * Reject room request
     */
    public function reject(RoomAssignment $assignment)
    {
        $assignment->update([
            'status' => 'rejected'
        ]);

        return back()->with('success', 'Room request rejected.');
    }
}
