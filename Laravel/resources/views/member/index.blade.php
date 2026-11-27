@extends('templates.layout')

@section('content')
<div class="app-content-header">
  <div class="container-fluid"><h1 class="mb-0 fs-3">Members</h1></div>
</div>
<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createMemberModal">
          <i class="bi bi-plus-circle me-1"></i> Tambah Member
        </button>
      </div>
      <div class="card-body">
        @if ($errors->any())
          <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <div class="table-responsive">
          <table class="table table-bordered table-striped table-hover">
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Nomor Telepon</th><th>Action</th></tr></thead>
            <tbody>
              @forelse($members as $member)
                <tr>
                  <td>{{ $members->firstItem() + $loop->index }}</td>
                  <td>{{ $member->name }}</td><td>{{ $member->email }}</td><td>{{ $member->phone }}</td>
                  <td>
                    <a href="{{ route('member.edit', $member) }}" class="btn btn-info btn-sm">Edit</a>
                    <form action="{{ route('member.destroy', $member) }}" method="POST" class="d-inline js-delete-form">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center">Belum ada data member</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-end mt-3">{{ $members->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modal') @include('member.modal') @endsection

@push('script')
<script>
document.querySelectorAll('.js-delete-form').forEach((form) => {
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    Swal.fire({title:'Hapus member?',text:'Data yang dihapus tidak dapat dikembalikan.',icon:'warning',showCancelButton:true,confirmButtonText:'Ya, hapus',cancelButtonText:'Batal'}).then((result) => {
      if (result.isConfirmed) form.submit();
    });
  });
});
@if(session('success'))
Swal.fire({title:'Berhasil',text:@json(session('success')),icon:'success'});
@endif
</script>
@endpush
