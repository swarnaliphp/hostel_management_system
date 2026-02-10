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

                <h4 class="text-center fw-bold mb-4">Create Your Account</h4>

                <form action="{{ route('registersave') }}" method="POST">
                    @csrf

                    <!-- Name -->
                    <div class="form-group mb-3">
                        <label class="form-label">Name</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Enter your name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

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
                               placeholder="Choose a password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

					<div class="form-group mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password"
                               name="password_confirmation"
							   id="password_confirmation"
                               class="form-control @error('confirm_password') is-invalid @enderror"
                               placeholder="Choose a password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Role -->
                        <div class="form-group mb-3">
                            <label class="form-label">Register As</label>
                            <select name="role"
                                    class="form-select @error('role') is-invalid @enderror">
                                <option value="">-- Select Role --</option>
                                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                                <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                                {{-- Admin registration should NOT be public --}}
                            </select>

                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        
                    <!-- Remember -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <!-- Submit -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary rounded-pill">
                            Sign Up
                        </button>
                    </div>
                </form>

            </div>

            <!-- Footer -->
            <div class="card-footer text-center bg-white border-0">
                <small>
                    Already have an account?
                    <a href="{{ route('login') }}" class="fw-semibold">Sign In</a>
                </small>
            </div>
        </div>

    </div>
</div>

</body>
@endsection
