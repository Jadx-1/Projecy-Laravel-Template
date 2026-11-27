<div class="modal fade" id="createMemberModal" tabindex="-1" aria-labelledby="createMemberModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createMemberModalLabel">Tambah Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('member.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="member-name" class="form-label">Nama Member</label>
            <input type="text" class="form-control" id="member-name" name="name" value="{{ old('name') }}" required maxlength="255">
          </div>
          <div class="mb-3">
            <label for="member-email" class="form-label">Email</label>
            <input type="email" class="form-control" id="member-email" name="email" value="{{ old('email') }}" required>
          </div>
          <div class="mb-3">
            <label for="member-phone" class="form-label">Nomor Telepon</label>
            <input type="text" class="form-control" id="member-phone" name="phone" value="{{ old('phone') }}" required maxlength="30">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Member</button>
        </div>
      </form>
    </div>
  </div>
</div>
