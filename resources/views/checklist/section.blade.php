<div class="card shadow-sm mb-3">
    <div class="card-header">Checklist</div>
    <ul class="list-group list-group-flush">
        @forelse ($kegiatan->checklists as $checklist)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span class="{{ $checklist->is_done ? 'text-decoration-line-through text-muted' : '' }}">
                    {{ $checklist->item }}
                </span>
                <div class="d-flex gap-1">
                    <form action="{{ route('checklist.toggle', $checklist) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-success">
                            {{ $checklist->is_done ? 'Batalkan' : 'Selesai' }}
                        </button>
                    </form>
                    <a href="{{ route('checklist.edit', $checklist) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('checklist.destroy', $checklist) }}" method="POST"
                          onsubmit="return confirm('Hapus item ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="list-group-item text-muted">Belum ada item checklist.</li>
        @endforelse
    </ul>
    <div class="card-body">
        <form action="{{ route('checklist.store', $kegiatan) }}" method="POST" class="d-flex gap-2">
            @csrf
            <input type="text" name="item" value="{{ old('item') }}" placeholder="Tambah item checklist..."
                   class="form-control @error('item') is-invalid @enderror">
            <button type="submit" class="btn btn-primary">Tambah</button>
        </form>
        @error('item')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>