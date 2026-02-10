@extends('layouts.app')

@section('content')
<h3 class="mb-4">Available Rooms</h3>

{{-- Flash messages --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row">
@foreach($rooms as $room)

    @php
        // Get assignment only for THIS room
        $assignment = $currentAssignment[$room->id] ?? null;
    @endphp

    <div class="col-md-4 mt-4 mx-4">
        <div class="card mb-4 shadow-sm">
            <div class="card-body">

                <h5>Room {{ $room->room_no }}</h5>
                <p>Category: {{ $room->category }}</p>
                <p>Fee: ₹{{ $room->fee_per_bed }}</p>
                <p>Available Beds: {{ $room->available_beds }}</p>

                {{-- Apply / Status logic --}}
                @if($assignment)
                    @if($assignment->status === 'pending')
                        <span class="badge bg-warning btn-sm">Pending Approval</span>
                    @elseif($assignment->status === 'active')
                        <span class="badge bg-success">Allotted</span>
                    @endif
                @else
                    <form method="POST" action="{{ route('student.rooms.apply', $room->id) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">
                            Apply
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </div>

@endforeach
</div>
@endsection
