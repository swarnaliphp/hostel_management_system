@extends('admin.layouts.app')

@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="card">
            <div class="card-body">

                <h5>Add Category</h5>

                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    {{-- Category Name --}}
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    {{-- Featured Room --}}
                    <div class="mb-3">
                        <label class="form-label">Featured Room</label>
                            <select name="featured_room_id" class="form-control">
                                <option value="">-- Select Room --</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ $category->featured_room_id == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }}
                                    </option>
                                @endforeach
                            </select>

                        <small class="text-muted">Select a room to show as featured in "Best Deal" section</small>
                    </div>

                    <button class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
