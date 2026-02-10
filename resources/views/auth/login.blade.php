@extends('auth.layouts.app')

@section('main-content')
<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5">

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

                <!-- Logo -->
                <div class="text-center mb-3">
                    <img src="{{ asset('admin/assets/images/logo-icon.png') }}" width="60" alt="logo">
                </div>

                <h4 class="text-center fw-bold mb-4">Sign In to Your Account</h4>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="form-group mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Enter your email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Enter your password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <!-- Submit -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary rounded-pill">
                            Sign In
                        </button>
                    </div>
                </form>

            </div>

            <!-- Footer -->
            <div class="card-footer text-center bg-white border-0">
                <small>
                    Don't have an account?
                    <a href="{{ route('register') }}" class="fw-semibold">Sign Up</a>
                </small>
            </div>
        </div>

    </div>
</div>

</body>
@endsection
