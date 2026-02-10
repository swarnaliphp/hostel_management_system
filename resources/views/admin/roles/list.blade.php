@extends('admin.layouts.app')
@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">
 <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Role List</h5>
              <a href= "{{route('admin.role.create')}}"
              class = "btn btn-primary">Add Role</a>
			  <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                     <tr>
                    <td>{{ $role ->id }}</th>
                    <td>{{ $role->name }}</td>
                    @if ($role->status == 1)
                    <td><lable class="badge badge-success">Active</td>
                    @else
                     <td><lable class="badge badge-danger">Inactive</td>   
                    @endif
                    <td>
                        <a href="" class = "btn btn-primary">Edit</a>
                         <a href="" class = "btn btn-danger">Delete</a>
                    </td>
                  </tr>   
                    @endforeach
                  
                 
                </tbody>
              </table>
            </div>
            </div>
          </div>
        </div>
      </div><!--End Row-->
      @endsection