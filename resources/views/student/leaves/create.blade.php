@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Apply for Leave</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('student.leaves.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="from" class="form-label">From</label>
                        <input type="date" name="from" id="from" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="to" class="form-label">To</label>
                        <input type="date" name="to" id="to" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="reason" class="form-label">Reason</label>
                        <input type="text" name="reason" id="reason" class="form-control" placeholder="Enter reason" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Apply Leave</button>
            </form>
        </div>
    </div>

</div>
@endsection
