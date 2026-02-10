@extends('layouts.app')



@section('content')


 <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Hostel</a> / Rooms</span>
          <h3>Rooms Available</h3>
        </div>
      </div>
    </div>
  </div>

<!-- ======= PROPERTIES / ROOMS SECTION START ======= -->
<div class="properties section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 offset-lg-4">
                <div class="section-heading text-center">
                    <h6>| Rooms</h6>
                    <h2>We Provide The Best Rooms You Like</h2>
                </div>
            </div>
        </div>

        <!-- FILTER BUTTONS -->
        <div class="row">
            <div class="col-lg-12">
                <ul class="properties-filter">
                    <li>
                        <a class="is_active" href="#!" data-filter="*">Show All</a>
                    </li>

                    @foreach($categories as $category)
                        <li>
                            <a href="#!"
                               data-filter=".{{ \Illuminate\Support\Str::slug($category->name) }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- ROOMS LIST -->
        <div class="row properties-box">

            @forelse($categories as $category)

                @forelse($category->rooms as $room)

                    <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items
                        {{ \Illuminate\Support\Str::slug($category->name) }}">

                        <div class="item">

                            <a href="{{ route('rooms.show', $room->id) }}">
                                @if($room->image)
                                    <img src="{{ asset('storage/'.$room->image) }}"
                                         alt="{{ $room->name }}">
                                @else
                                    <img src="{{ asset('assets/images/default-room.jpg') }}"
                                         alt="No Image">
                                @endif
                            </a>

                            <span class="category">{{ $category->name }}</span>

                            <h6>₹{{ number_format($room->price) }}</h6>

                            <h4>
                                <a href="{{ route('rooms.show', $room->id) }}">
                                    {{ $room->name }}
                                </a>
                            </h4>

                            <ul>
                                <li>Total Space:
                                    <span>{{ $room->total_space ?? 'N/A' }}</span>
                                </li>
                                <li>Floor:
                                    <span>{{ $room->floor ?? 'N/A' }}</span>
                                </li>
                                <li>Room No:
                                    <span>{{ $room->room_no ?? 'N/A' }}</span>
                                </li>
                                <li>Bathroom:
                                    <span>
                                        {{ $room->attached_bathroom ? 'Yes' : 'No' }}
                                    </span>
                                </li>
                            </ul>

                            <div class="main-button">
                                <a href="{{ route('rooms.show', $room->id) }}">
                                    See Details
                                </a>
                            </div>

                        </div>
                    </div>

                @empty
                    {{-- Category exists but no rooms --}}
                @endforelse

            @empty
                <div class="col-lg-12 text-center">
                    <p>No categories available.</p>
                </div>
            @endforelse

        </div>
    </div>
</div>


@endsection

      