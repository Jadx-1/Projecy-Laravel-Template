<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title" id="createCategoryModalLabel">Tambah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <form action="{{ route('categories.store') }}" method="POST">@csrf
      <div class="modal-body">
        <div class="mb-3"><label for="category-name" class="form-label">Nama Kategori</label><input id="category-name" name="name" class="form-control" value="{{ old('name') }}" required></div>
        <div class="mb-3"><label for="category-description" class="form-label">Deskripsi</label><textarea id="category-description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
  </div></div>
</div>
