<div class="modal fade" id="create-kategori-layanan-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Buat Baru</h5>
            </div>
            <form action="{{ route('admin.kategori-layanan.store') }}" method="post" id="form-create-kategori-layanan">
                @csrf
                <div class="modal-body">
                    <div class="message"></div>
                    <div class="row">
                        <label for="name" class="col-form-label col-2">
                            Nama <span class="text-danger">*</span>
                        </label>
                        <div class="col">
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Nama Kategori Layanan" value="{{ old('name') }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>