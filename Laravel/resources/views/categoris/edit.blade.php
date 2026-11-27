@extends('templates.layout')
@section('content')
<div class="app-content-header"><div class="container-fluid"><h1 class="mb-0 fs-3">Edit Kategori</h1></div></div>
<div class="app-content"><div class="container-fluid"><div class="row"><div class="col-md-8 mx-auto"><div class="card">
  <div class="card-header"><h3 class="card-title">Perbarui Kategori</h3></div>
  <form action="{{ route('categories.update', $category) }}" method="POST">@csrf @method('PUT')
    <div class="card-body">
      <div class="mb-3"><label for="name" class="form-label">Nama Kategori</label><input id="name" name="name" class="form-control" value="{{ old('name', $category->name) }}" required></div>
      <div class="mb-3"><label for="description" class="form-label">Deskripsi</label><textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea></div>
    </div>
    <div class="card-footer text-end"><a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a> <button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
  </form>
</div></div></div></div></div>
@endsection
