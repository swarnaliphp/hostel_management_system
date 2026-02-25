@extends('layouts.app')

@section('content')
<div class="container py-5">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- Card --}}
            <div class="card border-0 shadow-lg">
                
                {{-- Header --}}
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0">
                        <span class="text-warning">Student  Registration</span>
                    </h4>
                    <small class="text-muted">
                        Complete your profile to apply for this room
                    </small>
                </div>

                {{-- Body --}}
                <div class="card-body p-4">

                    <form method="POST"
                          action="{{ route('student.profile.store', $room->id) }}"
                          enctype="multipart/form-data">
                        @csrf

                        {{-- USER INFO --}}
                        <h6 class="text-warning mb-3">Personal Information</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text"
                                       class="form-control bg-light"
                                       placeholder="Enter your name"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email"
                                       class="form-control bg-light"
                                       placeholder="Enter your email"
                                       required>
                                       
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text"
                                       name="contact"
                                       class="form-control"
                                       placeholder="Enter your contact number"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Guardian Contact</label>
                                <input type="text"
                                       name="guardian_contact"
                                       class="form-control"
                                       placeholder="Guardian contact number"
                                       required>
                            </div>
                        </div>

                        {{-- GUARDIAN --}}
                        <h6 class="text-warning mt-4 mb-3">Guardian Details</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Guardian Name</label>
                                <input type="text"
                                       name="guardian_name"
                                       class="form-control"
                                       placeholder="Guardian full name"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address"
                                          class="form-control"
                                          rows="2"
                                          placeholder="Full address"
                                          required></textarea>
                            </div>
                        </div>

                        {{-- ACADEMIC --}}
                        <h6 class="text-warning mt-4 mb-3">Academic Information</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Institute / College</label>
                                <input type="text"
                                       name="institute_name"
                                       class="form-control"
                                       placeholder="Institute name"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <input type="text"
                                       name="department"
                                       class="form-control"
                                       placeholder="Department name"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course</label>
                                <input type="text"
                                       name="course"
                                       class="form-control"
                                       placeholder="Course enrolled"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Profile Photo</label>
                                <input type="file"
                                       name="photo"
                                       class="form-control">
                            </div>
                        </div>

                        {{-- SUBMIT --}}
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit"
                                    class="btn px-4 py-2 fw-semibold"
                                    style="background-color:#ef6c01; color:#000;">
                                Save & Continue →
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
