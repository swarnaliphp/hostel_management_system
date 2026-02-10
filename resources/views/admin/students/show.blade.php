@extends('admin.layouts.app')

@section('main-content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="row mb-4">
            <div class="col-md-12">
                <h3>{{ $user->name }} - Details</h3>
                <p>Email: {{ $user->email }} |{{ ucfirst($user->role) }}</p>
            </div>
        </div>

        {{-- Month / Year filter --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <form action="{{ route('admin.students.show', $user->id) }}" method="GET" class="row g-2">
                    <div class="col">
                        <select name="month" class="form-select">
                            @for($m=1;$m<=12;$m++)
                                <option value="{{ $m }}" @if($selectedMonth==$m) selected @endif>
                                    {{ \Carbon\Carbon::createFromDate(null,$m,1)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col">
                        <select name="year" class="form-select">
                            @for($y=now()->year-5;$y<=now()->year;$y++)
                                <option value="{{ $y }}" @if($selectedYear==$y) selected @endif>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col">
                        <button class="btn btn-primary">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">

            {{-- Room Assignment --}}
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="fa fa-bed fa-2x text-primary mb-2"></i>
                        <h6>Room Status</h6>
                        @if($roomAssignment)
                            @if($roomAssignment->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                <span class="badge bg-success">Allotted  Room {{ $roomAssignment->room->room_no }}</span>
                            @endif
                        @else
                            <span class="badge bg-secondary">No Room Assigned</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Fees --}}
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="fa fa-credit-card fa-2x text-success mb-2"></i>
                        <h6>Fees ({{ \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->format('F Y') }})</h6>
                        <p class="mb-1">Total: ₹{{ $unpaidFees->sum('amount') }}</p>
                        <a href="#" class="btn btn-sm btn-outline-success">View</a>
                    </div>
                </div>
            </div>

            {{-- Attendance --}}
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="fa fa-calendar-check fa-2x text-info mb-2"></i>
                        <h6>Attendance</h6>
                        <h5>{{ round($attendancePercentage,1) }}%</h5>
                        @if($attendancePercentage < 75)
                            <span class="badge bg-danger">Low Attendance</span>
                        @else
                            <span class="badge bg-success">Good</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Leaves --}}
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="fa fa-plane-departure fa-2x text-warning mb-2"></i>
                        <h6>Leaves ({{ \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->format('F Y') }})</h6>
                        <p class="mb-1">{{ $leaves->count() }} request(s)</p>
                        <a href="{{ route('admin.leaves.index') }}" class="btn btn-sm btn-outline-warning">View</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detailed Tables --}}
        <div class="row mt-4">

            {{-- Fees Table --}}
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        Fees Details
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($unpaidFees as $index => $fee)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>₹{{ $fee->amount }}</td>
                                        <td>
                                            <span class="badge {{ $fee->status === 'paid' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($fee->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $fee->created_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No fees for this month</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Attendance Table --}}
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        Attendance Details
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Percentage</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $index => $attendance)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $attendance->percentage }}%</td>
                                        <td>{{ $attendance->created_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No attendance records for this month</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- Leaves Table --}}
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-info text-dark">
                        Leaves Details
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leaves as $index => $leave)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $leave->reason }}</td>
                                        <td>
                                            <span class="badge 
                                                {{ $leave->status === 'approved' ? 'bg-success' : ($leave->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                {{ ucfirst($leave->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $leave->created_at->format('d M Y') }}</td>
                                        <td>
                                            @if($leave->status === 'pending')
                                                <form action="{{ route('admin.leaves.approve', $leave->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-success">Approve</button>
                                                </form>
                                                <form action="{{ route('admin.leaves.reject', $leave->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger">Reject</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No leave requests for this month</td>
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
