<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" value="{{ old('judul', $kegiatan->judul ?? '') }}"
           class="form-control @error('judul') is-invalid @enderror">
    @error('judul')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($kategoris as $kategori)
            <option value="{{ $kategori->id }}"
                {{ old('kategori_id', $kegiatan->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama }}
            </option>
        @endforeach
    </select>
    @error('kategori_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal"
           value="{{ old('tanggal', isset($kegiatan) ? $kegiatan->tanggal->format('Y-m-d') : date('Y-m-d')) }}"
           class="form-control @error('tanggal') is-invalid @enderror">
    @error('tanggal')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Mulai</label>
        <input type="time" name="jam_mulai"
               value="{{ old('jam_mulai', isset($kegiatan) && $kegiatan->jam_mulai ? substr($kegiatan->jam_mulai, 0, 5) : '') }}"
               class="form-control @error('jam_mulai') is-invalid @enderror">
        @error('jam_mulai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Selesai</label>
        <input type="time" name="jam_selesai"
               value="{{ old('jam_selesai', isset($kegiatan) && $kegiatan->jam_selesai ? substr($kegiatan->jam_selesai, 0, 5) : '') }}"
               class="form-control @error('jam_selesai') is-invalid @enderror">
        @error('jam_selesai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach (['belum' => 'Belum', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $nilai => $label)
            <option value="{{ $nilai }}"
                {{ old('status', $kegiatan->status ?? 'belum') == $nilai ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="3"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kegiatan->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Batal</a>