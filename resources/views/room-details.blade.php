@extends('layouts.app')

@section('content')


{{-- @dd($room) --}}

{{-- @dd($room->toArray()) --}}

 <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a>  /  Room-details</span>
          <h3>Room Details</h3>
        </div>
      </div>
    </div>
  </div>

<div class="single-property section">
    <div class="container">
        <div class="row">

            {{-- LEFT SIDE --}}
            <div class="col-lg-8">

                {{-- ROOM IMAGE --}}
                <div class="main-image">
                    @if($room->image)
                        <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}">
                    @else
                        <img src="{{ asset('assets/images/default-room.jpg') }}" alt="No Image">
                    @endif
                </div>

                {{-- ROOM CONTENT --}}
                <div class="main-content">
                    <span class="category">
                        {{ $room->category->name ?? 'Room' }}
                        
                    </span>

                    <h4>{{ $room->name }}
                        
                    </h4>
                    

                    <p>
                        {{ $room->description ?? 'No description available for this room.' }}
                    </p>
{{-- {{ dd($assignment ?? 'NOT SET') }} --}}

                    <div class="mt-4">
                        @if(isset($assignment) && $assignment)
                            @if($assignment->status === 'pending')
                                <span class="badge bg-warning px-3 py-2">
                                    Pending Approval
                                </span>
                            @elseif($assignment->status === 'active')
                                <span class="badge bg-success px-3 py-2">
                                    Allotted
                                </span>
                            @endif
                        @else
                            <form method="POST" action="{{ route('student.rooms.startApply', $room->id) }}">
                                @csrf
                                <button class="btn"
                                    style="background-color:#ff9800;color:#000;font-weight:600;">
                                    Apply Now
                                </button>
                            </form>

                        @endif
                    </div>


                </div>

                {{-- ACCORDION --}}
                <div class="accordion" id="accordionExample">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne">
                                Room Information
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                This {{ strtolower($room->category->name ?? 'room') }} is designed to provide
                                comfort and convenience for hostel residents.
                            </div>
                        </div>
                       
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo">
                                Booking Process
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                Select the room, proceed with booking, and complete payment to confirm your stay.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree">
                                Why choose this room?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                Affordable pricing, clean environment, and all essential facilities included.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- RIGHT SIDE INFO --}}
            <div class="col-lg-4">
                <div class="info-table">
                    <ul>
                        <li>
                            <img src="{{asset('assets/images/info-icon-01.png')}}" alt="" style="max-width: 52px;">
                            <h4>{{ $room->total_space }} sqft<br>
                                <span>Total Space</span>
                            </h4>
                        </li>

                        <li>
                            <img src="{{asset('assets/images/info-icon-02.png')}}" alt="" style="max-width: 52px;">
                            <h4>{{ $room->floor }}<br>
                                <span>Floor</span>
                            </h4>
                        </li>

                        <li>
                            <img src="{{asset('assets/images/info-icon-01.png')}}" alt="" style="max-width: 52px;">
                            <h4>{{ $room->number_of_rooms }}<br>
                                
                                <span>No. of Rooms</span>
                            </h4>
                        </li>

                        <li>
                            <h4>
                                <img src="{{asset('assets/images/info-icon-03.png')}}" alt="" style="max-width: 52px;">
                                
                                ₹{{ number_format($room->price) }}<br>
                                <span>Price</span>
                            </h4>
                        </li>

                        <li>
                            <h4>
                                <img src="{{asset('assets/images/info-icon-01.png')}}" alt="" style="max-width: 52px;">
                                {{ $room->attached_bathroom ? 'Yes' : 'No' }}<br>
                                <span>Attached Bathroom</span>
                            </h4>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
