@extends('layouts.app') {{-- change layout if needed --}}

@section('content')
<div class="content-wrapper">
    <div class="container-fluid py-4">

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card shadow-sm border-0">

                    {{-- Card Header --}}
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Student Registration</h5>
                        <small class="text-muted">
                            Please fill in your details to proceed with room booking
                        </small>
                    </div>

                    {{-- Card Body --}}
                    <div class="card-body">
                        <form action="{{ route('student.register.store') }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">

                                {{-- Student Name --}}
                                <div class="col-md-4">
                                    <label class="form-label">Student Name</label>
                                    <input type="text" name="name"
                                           class="form-control" required>
                                </div>

                                {{-- Guardian Name --}}
                                <div class="col-md-4">
                                    <label class="form-label">Guardian Name</label>
                                    <input type="text" name="guardian_name"
                                           class="form-control" required>
                                </div>

                                {{-- Contact --}}
                                <div class="col-md-4">
                                    <label class="form-label">Contact Number</label>
                                    <input type="text" name="contact"
                                           class="form-control" required>
                                </div>

                                {{-- Guardian Contact --}}
                                <div class="col-md-4">
                                    <label class="form-label">Guardian Contact</label>
                                    <input type="text" name="guardian_contact"
                                           class="form-control" required>
                                </div>

                                {{-- Email --}}
                                <div class="col-md-4">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email"
                                           class="form-control" required>
                                </div>

                                {{-- Institute --}}
                                <div class="col-md-4">
                                    <label class="form-label">Institute Name</label>
                                    <input type="text" name="institute_name"
                                           class="form-control" required>
                                </div>

                                {{-- Department --}}
                                <div class="col-md-4">
                                    <label class="form-label">Department</label>
                                    <input type="text" name="department"
                                           class="form-control">
                                </div>

                                {{-- Course --}}
                                <div class="col-md-4">
                                    <label class="form-label">Course</label>
                                    <input type="text" name="course"
                                           class="form-control">
                                </div>

                                {{-- Address --}}
                                <div class="col-md-12">
                                    <label class="form-label">Address</label>
                                    <textarea name="address"
                                              rows="3"
                                              class="form-control"
                                              placeholder="Enter complete address..."
                                              required></textarea>
                                </div>

                                {{-- Photo --}}
                                <div class="col-md-6">
                                    <label class="form-label">Student Photo</label>
                                    <input type="file" name="photo"
                                           class="form-control">
                                </div>

                            </div>

                            {{-- Buttons --}}
                            <div class="mt-4 d-flex gap-2">
                                <button class="btn btn-primary px-4">
                                    Submit & Continue
                                </button>

                                <a href="{{ url()->previous() }}"
                                   class="btn btn-outline-secondary px-4">
                                    Cancel
                                </a>
                            </div>

                        </form>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>
@endsection
