@extends('templates.layout')
@section('content')
<div class="app-content-header"><div class="container-fluid"><h1 class="mb-0 fs-3">Categories</h1></div></div>
<div class="app-content"><div class="container-fluid"><div class="card">
  <div class="card-header"><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#createCategoryModal"><i class="bi bi-plus-circle me-1"></i> Tambah Kategori</button></div>
  <div class="card-body">
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="table-responsive"><table class="table table-bordered table-striped">
      <thead><tr><th>No</th><th>Nama Kategori</th><th>Deskripsi</th><th>Action</th></tr></thead><tbody>
      @forelse($categories as $category)
        <tr><td>{{ $categories->firstItem() + $loop->index }}</td><td>{{ $category->name }}</td><td>{{ $category->description ?: '-' }}</td><td>
          <a href="{{ route('categories.edit', $category) }}" class="btn btn-info btn-sm">Edit</a>
          <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline js-delete-form">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" type="submit">Hapus</button></form>
        </td></tr>
      @empty<tr><td colspan="4" class="text-center">Belum ada data kategori</td></tr>@endforelse
      </tbody></table></div>
    <div class="d-flex justify-content-end mt-3">{{ $categories->links() }}</div>
  </div>
</div></div></div>
@endsection
@section('modal') @include('categoris.modal') @endsection
@push('script')
<script>
document.querySelectorAll('.js-delete-form').forEach((form) => {
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    Swal.fire({title:'Hapus kategori?',text:'Data yang dihapus tidak dapat dikembalikan.',icon:'warning',showCancelButton:true,confirmButtonText:'Ya, hapus',cancelButtonText:'Batal'}).then((result) => { if (result.isConfirmed) form.submit(); });
  });
});
@if(session('success')) Swal.fire({title:'Berhasil',text:@json(session('success')),icon:'success'}); @endif
</script>
@endpush
