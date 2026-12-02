<div class="mb-3">
    <label class="form-label">Nama Kategori</label>
    <input type="text" name="nama"
           value="{{ old('nama', $kategori->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">Warna</label>
    <input type="color" name="warna"
           value="{{ old('warna', $kategori->warna ?? '#0d6efd') }}"
           class="form-control form-control-color @error('warna') is-invalid @enderror">
    @error('warna')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>