@extends('admin.layouts.app')

@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="card">
            <div class="card-body">

                <h5>Edit Category</h5>

                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Category Name --}}
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $category->name) }}" required>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>Inactive</option>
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

                        </select>
                        <small class="text-muted">Optional: Select a room to show as featured in "Best Deal" section</small>
                    </div>

                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
