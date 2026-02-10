@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">My Fees</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Purpose</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($fees as $fee)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $fee->title ?? 'Hostel Fee' }}</td>
                            <td>₹{{ $fee->amount }}</td>

                            <td>
                                @if($fee->status === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-danger">Unpaid</span>
                                @endif
                            </td>

                            <td>
                                @if($fee->status === 'unpaid')
                                    <form action="{{ route('student.fees.pay', $fee) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-primary">
                                            Pay Now
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No fee records found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
