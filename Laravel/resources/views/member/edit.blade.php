@extends('templates.layout')

@section('content')
<div class="app-content-header"><div class="container-fluid"><h1 class="mb-0 fs-3">Edit Member</h1></div></div>
<div class="app-content"><div class="container-fluid"><div class="row"><div class="col-md-8 mx-auto">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Perbarui Data Member</h3></div>
    <form action="{{ route('member.update', $member) }}" method="POST">
      @csrf @method('PUT')
      <div class="card-body">
        <div class="mb-3"><label for="name" class="form-label">Nama Member</label><input id="name" name="name" class="form-control" value="{{ old('name', $member->name) }}" required></div>
        <div class="mb-3"><label for="email" class="form-label">Email</label><input type="email" id="email" name="email" class="form-control" value="{{ old('email', $member->email) }}" required></div>
        <div class="mb-3"><label for="phone" class="form-label">Nomor Telepon</label><input id="phone" name="phone" class="form-control" value="{{ old('phone', $member->phone) }}" required></div>
      </div>
      <div class="card-footer text-end"><a href="{{ route('member.index') }}" class="btn btn-secondary">Batal</a> <button class="btn btn-primary" type="submit">Simpan Perubahan</button></div>
    </form>
  </div>
</div></div></div></div>
@endsection
