@extends('admin.layouts.app')

@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <div class="card">
            <div class="card-body">

                <h5 class="mb-3">Add New Room</h5>

                <form action="{{ route('admin.rooms.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        {{-- Category --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Room Name --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Room Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        {{-- Room No --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Room No</label>
                            <input type="text" name="room_no" class="form-control" required>
                        </div>

                        {{-- Total Space --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Space</label>
                            <input type="text" name="total_space" class="form-control">
                        </div>

                        {{-- Floor --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Floor</label>
                            <input type="number" name="floor" class="form-control">
                        </div>

                        {{-- Number of Rooms --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Number of Rooms</label>
                            <input type="number" name="number_of_rooms" class="form-control" required>
                        </div>

                        {{-- Bathroom --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label d-block">Attached Bathroom</label>
                           <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio"
                                       name="attached_bathroom" value="1">
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio"
                                       name="attached_bathroom" value="0">
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" name="price"
                                   class="form-control" required>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="Available">Available</option>
                                <option value="Allotted">Allotted</option>
                                <option value="Full">Full</option>
                                <option value="Locked">Locked</option>
                            </select>
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Room Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- Description --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                      rows="4"
                                      class="form-control"></textarea>
                        </div>

                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary">Save Room</button>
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
