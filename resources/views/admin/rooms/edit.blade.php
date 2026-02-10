@extends('admin.layouts.app')

@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="card">
            <div class="card-body">

                <h5 class="mb-3">Edit Room</h5>

                <form action="{{ route('admin.rooms.update', $room) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Category --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $room->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Room Name --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Room Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $room->name) }}"
                                   required>
                        </div>

                        {{-- Room No --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Room No</label>
                            <input type="text"
                                   name="room_no"
                                   class="form-control"
                                   value="{{ old('room_no', $room->room_no) }}"
                                   required>
                        </div>

                        {{-- Total Space --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Space</label>
                            <input type="text"
                                   name="total_space"
                                   class="form-control"
                                   value="{{ old('total_space', $room->total_space) }}">
                        </div>

                        {{-- Floor --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Floor</label>
                            <input type="text"
                                   name="floor"
                                   class="form-control"
                                   value="{{ old('floor', $room->floor) }}">
                        </div>

                        {{-- Number of Rooms --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Number of Rooms</label>
                            <input type="number"
                                   name="number_of_rooms"
                                   class="form-control"
                                   value="{{ old('number_of_rooms', $room->number_of_rooms) }}"
                                   required>
                        </div>

                        {{-- Bathroom --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label d-block">Attached Bathroom</label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       name="attached_bathroom"
                                       value="1"
                                       {{ $room->attached_bathroom ? 'checked' : '' }}>
                                <label class="form-check-label">Yes</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       name="attached_bathroom"
                                       value="0"
                                       {{ !$room->attached_bathroom ? 'checked' : '' }}>
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price</label>
                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   value="{{ old('price', $room->price) }}"
                                   required>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                @foreach(['Available','Allotted','Full','Locked'] as $status)
                                    <option value="{{ $status }}"
                                        {{ $room->status === $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Room Image</label>
                            <input type="file" name="image" class="form-control">

                            @if($room->image)
                                <img src="{{ asset('storage/'.$room->image) }}"
                                     class="img-fluid mt-2"
                                     style="max-height: 120px;">
                            @endif
                        </div>

                        {{-- Description --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                      rows="4"
                                      class="form-control">{{ old('description', $room->description) }}</textarea>
                        </div>

                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary">Update Room</button>
                        <a href="{{ route('admin.rooms.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
