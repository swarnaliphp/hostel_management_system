@extends('auth.layouts.app')

@section('content')
<div class="card">
    <div class="card-body text-center">
        <h4>Verify Your Email</h4>

        <p>
            Thanks for signing up! Before getting started,
            please verify your email address by clicking the link
            we just emailed to you.
        </p>

        @if (session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-primary">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button class="btn btn-danger">
                Logout
            </button>
        </form>
    </div>
</div>
@endsection
