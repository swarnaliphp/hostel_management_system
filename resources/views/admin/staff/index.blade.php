@extends('admin.layouts.app')


@section('main-content')
 <div class="content-wrapper">
    <div class="container-fluid">
<div class="col-lg-12">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Staff List</h5>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Status</th>
              <th>Joined</th>
            </tr>
          </thead>

          <tbody>
            @forelse($staffs as $index => $staff)
              <tr>
                <th scope="row">{{ $index + 1 }}</th>

                <td>{{ $staff->name }}</td>

                <td>{{ $staff->email }}</td>

                <td>
                  @if($staff->is_active)
                    <span class="badge bg-success">Active</span>
                  @else
                    <span class="badge bg-danger">Inactive</span>
                  @endif
                </td>

                <td>{{ $staff->created_at->format('d M Y') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted">
                  No staff found
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>


@endsection

