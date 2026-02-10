@extends('admin.layouts.app')

@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title">Students List</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Account Status</th>
                                    <th>Room Status</th>
                                    <th>Action</th>
                                    <th>Joined</th>
                                    <th>Student Details</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($students as $index => $student)

                                    @php
                                        $assignment = $student->roomAssignment;
                                    @endphp

                                    <tr>
                                        <th scope="row">{{ $index + 1 }}</th>

                                        <td>{{ $student->name }}</td>

                                        <td>{{ $student->email }}</td>

                                        {{-- Account Status --}}
                                        <td>
                                            @if($student->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td>
                                        {{-- ROOM STATUS --}}
                                       <div class="text-center">

        {{-- Approved room --}}
        @if($student->activeRoom)
            <span class="badge bg-success">
                Room {{ $student->activeRoom->room->room_no }}
            </span>

        {{-- Pending request --}}
        @elseif($student->pendingRoom)
            <span class="badge bg-warning text-dark">
                Pending Approval
            </span>

        {{-- No room --}}
        @else
            <span class="badge bg-secondary">
                Not Allotted
            </span>
        @endif

    </div>
                                    </td>

                                    <td>
                                    {{-- ACTIONS --}}
                                     @if($student->pendingRoom)
        <form action="{{ route('admin.room.approve', $student->pendingRoom->id) }}"
              method="POST"
              class="d-inline">
            @csrf
            @method('PUT')
            <button class="btn btn-sm btn-success">
                Approve
            </button>
        </form>

        <form action="{{ route('admin.room.reject', $student->pendingRoom->id) }}"
              method="POST"
              class="d-inline">
            @csrf
            @method('PUT')
            <button class="btn btn-sm btn-danger">
                Reject
            </button>
        </form>
    @else
        <span class="text-muted">—</span>
    @endif
                                </td>


                                        <td>{{ $student->created_at->format('d M Y') }}</td>

                                        <td>
                                           <a href="{{ route('admin.students.show', $student) }}"
                                                class="btn btn-sm btn-primary">
                                                View
                                                </a>
 
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No students found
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
</div>
@endsection
