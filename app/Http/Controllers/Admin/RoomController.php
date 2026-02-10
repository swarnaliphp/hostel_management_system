<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Category;



class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('category')->latest()->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('admin.rooms.create', compact('categories'));
    }

    public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string',
        'total_space' => 'nullable|string',
        'floor' => 'required|integer',
        'number_of_rooms' => 'required|integer',
        'room_no' => 'required|string|unique:rooms,room_no',
        'attached_bathroom' => 'required|in:0,1',
        'price' => 'required|numeric',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png',
        'status' => 'required'
    ]);

     $data = $request->only([
            'category_id',
            'name',
            'total_space',
            'floor',
            'number_of_rooms',
            'room_no',
            'attached_bathroom',
            'price',
            'description',
            'status',
        ]);

    // ✅ IMAGE UPLOAD
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('rooms', 'public');
    }

    Room::create($data);

    return redirect()
        ->route('admin.rooms.index')
        ->with('success', 'Room added successfully');
}


    public function edit(Room $room)
    {   
        $categories = Category::where('status', 1)->get();
        return view('admin.rooms.edit', compact('room', 'categories'));
    }

      public function update(Request $request, Room $room)
    {
        $request->validate([
            'category_id'        => 'required|exists:categories,id',
            'name'               => 'required|string|max:255',
            'total_space'        => 'nullable|string|max:255',
            'floor'              => 'required|integer',
            'number_of_rooms'    => 'required|integer|min:1',
            'room_no'            => 'required|string|max:100|unique:rooms,room_no,' . $room->id,
            'attached_bathroom'  => 'required|boolean',
            'price'              => 'required|numeric|min:0',
            'description'        => 'nullable|string',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'status'             => 'required|in:Available,Allotted,Full,Locked'
        ]);

        $data = $request->only([
            'category_id',
            'name',
            'total_space',
            'floor',
            'number_of_rooms',
            'room_no',
            'attached_bathroom',
            'price',
            'description',
            'status',
        ]);

        // ✅ IMAGE UPDATE
        if ($request->hasFile('image')) {
            // delete old image
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }

            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($data);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Room updated successfully');
    }


    public function destroy(Room $room)
    {
        if ($room->occupied > 0) {
            return back()->with('error', 'Cannot delete occupied room.');
        }

        try {
            $room->delete();
            return back()->with('success', 'Room deleted.');
        } catch (\Exception $e) {
            return back()->with('error', 'Cannot delete room: ' . $e->getMessage());
        }
    }

}
