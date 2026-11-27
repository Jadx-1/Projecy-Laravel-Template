@extends('templates.layout')

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Users</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Users</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
              <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
              Tambah User
            </button>
          </div>

          <div class="card-body">
            @if ($errors->any())
              <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div></div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
           

              <tbody>
                  @forelse($users ?? [] as $user)
                      <tr>
                          <td>{{ $users->firstItem() + $loop->index }}</td>
                          <td>{{ $user->name }}</td>
                          <td>{{ $user->email }}</td>
                          <td>
                              <a href="{{ route('users.edit', $user) }}" class="btn btn-info btn-sm">Edit</a>
                              <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline js-delete-form">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                              </form>
                          </td>
                      </tr>
                  @empty
                      <tr>
                          <td colspan="4" class="text-center">
                              Belum ada data user
                          </td>
                      </tr>
                  @endforelse
              </tbody>

      
              </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
              {{ $users->links() }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modal')
    @include('users.modal')
@endsection

@push('style')
<style>
  .app-main {
    background: #1f2328;
  }

  .card {
    background: rgba(31, 35, 40, 0.96);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #f3f5f7;
  }

  .card-header {
    background: rgba(20, 23, 27, 0.95);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }

  .btn-primary {
    background: #0d6efd;
    border-color: #0d6efd;
  }

  .table {
    color: #f3f5f7;
  }

  .table thead th {
    background: rgba(36, 40, 45, 0.95);
    color: #f3f5f7;
    border-color: rgba(255, 255, 255, 0.08);
  }

  .table tbody td {
    background: rgba(31, 35, 40, 0.7);
    border-color: rgba(255, 255, 255, 0.08);
  }

  .table-hover tbody tr:hover td {
    background: rgba(47, 52, 59, 0.9);
  }
</style>
@endpush

@push('script')
<script>
  document.querySelectorAll('.js-delete-form').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();

      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    });
  });

  @if (session('success'))
    Swal.fire({
      title: 'Berhasil',
      text: @json(session('success')),
      icon: 'success'
    });
  @endif
</script>
@endpush
