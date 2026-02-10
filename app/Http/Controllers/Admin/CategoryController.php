<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Room;

class CategoryController extends Controller
{
     public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {   
        $rooms = Room::all(); // fetch all rooms to let admin choose
        return view('admin.categories.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name',
            'status' => 'required|boolean',
            'featured_room_id' => 'nullable|exists:rooms,id'
        ]);

        Category::create([
            'name' => $request->name,
            'status' => $request->status ?? 1,
            'featured_room_id' => $request->featured_room_id
        ]);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category added successfully');
    }

    public function edit(Category $category)
    {
        $rooms = Room::where('category_id', $category->id)->get(); // only rooms in this category
        return view('admin.categories.edit', compact('category', 'rooms'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id
        ]);

        $category->update([
            'name' => $request->name,
            'status' => $request->status
        ]);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category updated');
    }

    public function destroy(Category $category)
    {
        if ($category->rooms()->exists()) {
            return back()->with('error', 'Category has rooms, cannot delete');
        }

        $category->delete();

        return back()->with('success', 'Category deleted');
    }
}
