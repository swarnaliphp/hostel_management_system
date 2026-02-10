@extends('admin.layouts.app')


@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">
<h1>Admin Dashboard</h1>
<div class="card mt-3">
  <div class="card-content">
    <div class="row row-group m-0">

      {{-- Active Students --}}
      
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <a href="{{route('admin.students.index')}}"> 
        <div class="card-body">
          <h5 class="text-white mb-0">
            {{ $activeStudents }}
            <span class="float-right"><i class="fa fa-users"></i></span>
          </h5>

          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:70%"></div>
          </div>

          <p class="mb-0 text-white small-font">
            Total Students
          </p>
        </div>
        </a>
      </div>
      
      {{-- Available Rooms --}}
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <a href="{{route('admin.rooms.index')}}">
        <div class="card-body">
          <h5 class="text-white mb-0">
            {{ $availableRooms }}
            <span class="float-right"><i class="fa fa-bed"></i></span>
          </h5>

          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:60%"></div>
          </div>

          <p class="mb-0 text-white small-font">
            Available Rooms
          </p>
        </div>
        </a>
      </div>

      {{-- Total Staff --}}
      <div class="col-12 col-lg-6 col-xl-3 border-light">
         <a href="{{route('admin.staff.index')}}"> 
        <div class="card-body">
          <h5 class="text-white mb-0">
            {{ $totalStaff }}
            <span class="float-right"><i class="fa fa-id-badge"></i></span>
          </h5>

          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:50%"></div>
          </div>

          <p class="mb-0 text-white small-font">
           Total Staff
          </p>
        </div>
        </a>
      </div>

      {{-- Student Requests --}}
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="text-white mb-0">
            {{ $studentRequests }}
            <span class="float-right"><i class="fa fa-envelope"></i></span>
          </h5>

          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:40%"></div>
          </div>

          <p class="mb-0 text-white small-font">
           <a href=""> Student Requests</a>
          </p>
        </div>
      </div>

    </div>
  </div>
</div>

    </div>
</div>
@endsection