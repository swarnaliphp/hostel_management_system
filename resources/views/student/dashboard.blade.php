@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- ================= FILTER BAR ================= --}}
    <div class="card border-0 shadow-sm mb-4 bg-dark text-white">
        <div class="card-body">
            <form method="GET" action="{{ route('student.dashboard') }}" class="row g-3 align-items-end">
                <div class="col-auto">
                    <label class="fw-semibold text-orange">Month</label>
                    <select name="month" class="form-select form-select-sm">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected($m == $selectedMonth)>
                                {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-auto">
                    <label class="fw-semibold text-orange">Year</label>
                    <select name="year" class="form-select form-select-sm">
                        @for ($y = date('Y') - 5; $y <= date('Y'); $y++)
                            <option value="{{ $y }}" @selected($y == $selectedYear)>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-auto">
                    <button class="btn btn-orange px-4">
                        Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= DASHBOARD CARDS ================= --}}
    <div class="row g-4 mb-4">

        {{-- Room Status --}}
        <div class="col-md-3">
    <div class="card border-0 shadow-sm text-center h-100">
        <div class="card-body">
            <i class="fa fa-bed fa-2x text-orange mb-3"></i>
            <h6 class="fw-semibold">Room Status</h6>

            {{-- Approved room --}}
            @if($approvedAssignment)
                <span class="badge bg-dark px-3 py-2">
                    Room {{ $approvedAssignment->room->room_no }}
                </span>

            {{-- Pending request --}}
            @elseif($pendingAssignment)
                <span class="badge bg-orange text-dark px-3 py-2">
                    Pending Approval
                </span>

            {{-- No room --}}
            @else
                <span class="badge bg-secondary px-3 py-2">
                    Not Assigned
                </span>
            @endif
        </div>
    </div>
</div>


        {{-- Fees --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="fa fa-credit-card fa-2x text-orange mb-3"></i>
                    <h6 class="fw-semibold">Fees Due</h6>
                    <h4 class="fw-bold text-dark">₹{{ $dueFees }}</h4>
                    <a href="{{ route('student.fees.index') }}" class="btn btn-outline-orange btn-sm">
                        Pay Now
                    </a>
                </div>
            </div>
        </div>

        {{-- Attendance --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="fa fa-calendar-check fa-2x text-orange mb-3"></i>
                    <h6 class="fw-semibold">Attendance</h6>

                    <h4 class="fw-bold">{{ round($attendancePercentage, 1) }}%</h4>

                    @if($attendancePercentage < 75)
                        <span class="badge bg-dark px-3 py-2">Low</span>
                    @else
                        <span class="badge bg-orange text-dark px-3 py-2">Good</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Leaves --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="fa fa-plane-departure fa-2x text-orange mb-3"></i>
                    <h6 class="fw-semibold">Leaves</h6>
                    <h4>{{ $leave->count() ?? 0 }}</h4>
                    <a href="{{ route('student.leaves.index') }}" class="btn btn-outline-orange btn-sm">
                        View
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- ================= TABLE SECTION ================= --}}
    <div class="row g-4">

        {{-- Fees Table --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-orange fw-semibold">
                    Fees — {{ \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->format('F Y') }}
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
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
                                        <span class="badge {{ $fee->status === 'paid' ? 'bg-dark' : 'bg-orange text-dark' }}">
                                            {{ ucfirst($fee->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $fee->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        No records found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Leaves Table --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-orange text-dark fw-semibold">
                    Leave Requests — {{ \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->format('F Y') }}
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leave as $index => $leave)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $leave->from_date->format('d M Y') }}</td>
                                    <td>{{ $leave->to_date->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge 
                                            {{ 
                                                $leave->status === 'approved' ? 'bg-dark' : 
                                                ($leave->status === 'rejected' ? 'bg-secondary' : 'bg-orange text-dark') 
                                            }}">
                                            {{ ucfirst($leave->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        No leave requests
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

{{-- ===== CUSTOM ORANGE UTILITIES ===== --}}
<style>
    .text-orange { color: #ff7a00 !important; }
    .bg-orange { background-color: #ff7a00 !important; }
    .btn-orange {
        background-color: #ff7a00;
        color: #000;
        border: none;
    }
    .btn-outline-orange {
        border: 1px solid #ff7a00;
        color: #ff7a00;
    }
    .btn-outline-orange:hover {
        background-color: #ff7a00;
        color: #000;
    }
</style>
@endsection
