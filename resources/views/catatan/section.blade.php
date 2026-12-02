<div class="card shadow-sm mb-3">
    <div class="card-header">Catatan</div>
    <ul class="list-group list-group-flush">
        @forelse ($kegiatan->catatans as $catatan)
            <li class="list-group-item d-flex justify-content-between align-items-start">
                <span style="white-space: pre-line">{{ $catatan->isi }}</span>
                <div class="d-flex gap-1 ms-3">
                    <a href="{{ route('catatan.edit', $catatan) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('catatan.destroy', $catatan) }}" method="POST"
                          onsubmit="return confirm('Hapus catatan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="list-group-item text-muted">Belum ada catatan.</li>
        @endforelse
    </ul>
    <div class="card-body">
        <form action="{{ route('catatan.store', $kegiatan) }}" method="POST">
            @csrf
            <textarea name="isi" rows="2" placeholder="Tambah catatan..."
                      class="form-control mb-2 @error('isi') is-invalid @enderror">{{ old('isi') }}</textarea>
            @error('isi')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror
            <button type="submit" class="btn btn-primary">Tambah</button>
        </form>
    </div>
</div>