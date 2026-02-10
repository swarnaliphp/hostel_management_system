@extends('admin.layouts.app')

@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <h5 class="mb-0">Manage Rooms</h5>
                    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary btn-sm">
                        + Add Room
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                
                                <th>Name</th>
                                <th>Room No</th>
                                <th>Category</th>
                                <th>Total Space</th>
                                <th>Floor</th>
                                <th>No. of Rooms</th>
                                <th>Bathroom</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Image</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($rooms as $room)
                            <tr>
                                
                                <td>{{ $room->name }}</td>

                                <td><strong>{{ $room->room_no }}</strong></td>

                                

                                <td>{{ $room->category->name ?? 'N/A' }}</td>

                                <td>{{ $room->total_space }}</td>

                                <td>{{ $room->floor }}</td>

                                <td>{{ $room->number_of_rooms }}</td>

                                <td>
                                    @if($room->attached_bathroom)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>

                                <td>₹{{ number_format($room->price) }}</td>

                                <td>{{ $room->description_preview }}</td>

                                <td>
                                    @switch($room->status)
                                        @case('Available')
                                            <span class="badge bg-primary">Available</span>
                                            @break
                                        @case('Allotted')
                                            <span class="badge bg-success">Allotted</span>
                                            @break
                                        @case('Full')
                                            <span class="badge bg-danger">Full</span>
                                            @break
                                        @case('Locked')
                                            <span class="badge bg-dark">Locked</span>
                                            @break
                                    @endswitch
                                </td>
                                
                                <td>
                                    @if($room->image)
                                        <img src="{{ asset('storage/'.$room->image) }}" alt="{{ $room->name }}" class="img-fluid mt-3">
                                    @else
                                        <img src="{{ asset('assets/images/default-room.jpg') }}" alt="No Image" class="img-fluid mt-3">
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.rooms.edit', $room) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.rooms.destroy', $room) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this room?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted">
                                    No rooms found.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
