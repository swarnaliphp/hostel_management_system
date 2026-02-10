@extends('layouts.app')

@section('content')
<div class="container mt-5 pt-10">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>My Leave Requests</h4>

        {{-- Apply Leave Button --}}
        <a href="{{ route('student.leaves.create') }}"
           class="btn btn-primary">
            <i class="fa fa-plus"></i> Apply Leave
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Leave Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <table class="table table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Reason</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Status</th>
                        <th>Applied On</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($leaves as $index => $leave)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ $leave->reason }}</td>

                        <td>{{ \Carbon\Carbon::parse($leave->from_date)->format('d M Y') }}</td>

                        <td>{{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}</td>

                        <td>
                            @if($leave->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($leave->status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>

                        <td>{{ $leave->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No leave requests found.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
