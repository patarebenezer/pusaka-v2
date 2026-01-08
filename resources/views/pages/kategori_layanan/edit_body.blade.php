<form action="{{ route('admin.kategori-layanan.update',['kategori_layanan' => $data]) }}" method="post"
    onkeydown="return event.key != 'Enter';" id="form-edit-kategori-layanan" id="form-edit-kategori-layanan">
    @method('PUT')
    @csrf
    <div class="message"></div>
    <div class="form-group">
        <div class="row">
            <label for="name" class="form-label text-dark col-2">
                Nama <span class="text-danger">*</span>
            </label>
            <div class="col">
                <input type="text" name="name" id="name" class="form-control" placeholder="Nama Kategori Layanan"
                    value="{{ old('name', $data->name) }}">
            </div>
        </div>
    </div>
    <div class="form-group">
        <div class="row">
            <label for="is_publish" class="form-label text-dark col-2">
                Status <span class="text-danger">*</span>
            </label>
            <div class="col">
                <label class="custom-switch">
                    <input type="checkbox" name="is_publish" value="1"
                        @checked($data->is_publish) class="custom-switch-input">
                    <span class="custom-switch-indicator"></span>
                    <span class="custom-switch-description">Publikasikan</span>
                </label>
            </div>
        </div>
    </div>
</form>