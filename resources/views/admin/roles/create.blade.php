@extends('admin.layouts.app')
@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">
 <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Role Create</h5>
              <a href= "{{route('admin.role.list')}}"
              class = "btn btn-primary">Go Back</a>
			  <div class="card">
           <div class="card-body">
           <div class="card-title">Create Role Form</div>
           <hr>
            <form method="POST" action="{{route('admin.role.store')}}">
                @csrf
           <div class="form-group">
            <label for="input-1">Name</label>
            <input type="text" class="form-control" id="input-1" placeholder="Enter Your Name">
            @error('name')
                <span class="text danger">{{ $message }}</span>
            @enderror
           </div>
           
           <div class="form-group">
            <button type="submit" class="btn btn-light px-5" action="{{route('admin.role.store')}}">Submit</button>
          </div>
          </form>
         </div>
         </div>
            </div>
          </div>
        </div>
      </div><!--End Row-->
      @endsection