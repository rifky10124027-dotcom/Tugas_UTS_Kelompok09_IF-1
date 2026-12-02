<?php

namespace App\Http\Controllers;

use App\Models\Checklist;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    // CREATE: tambah item ke sebuah kegiatan
    public function store(Request $request, Kegiatan $kegiatan)
    {
        $this->pastikanKegiatanMilikSendiri($kegiatan);

        $data = $request->validate([
            'item' => ['required', 'string', 'max:150'],
        ]);

        $kegiatan->checklists()->create($data);

        return redirect()->route('kegiatan.show', $kegiatan)
            ->with('sukses', 'Item checklist berhasil ditambahkan.');
    }

    // UPDATE: tampilkan form edit teks item
    public function edit(Checklist $checklist)
    {
        $this->pastikanMilikSendiri($checklist);
        return view('checklist.edit', compact('checklist'));
    }

    // UPDATE: simpan perubahan teks item
    public function update(Request $request, Checklist $checklist)
    {
        $this->pastikanMilikSendiri($checklist);

        $data = $request->validate([
            'item' => ['required', 'string', 'max:150'],
        ]);

        $checklist->update($data);

        return redirect()->route('kegiatan.show', $checklist->kegiatan_id)
            ->with('sukses', 'Item checklist berhasil diubah.');
    }

    // UPDATE: ubah status selesai atau belum
    public function toggle(Checklist $checklist)
    {
        $this->pastikanMilikSendiri($checklist);
        $checklist->update(['is_done' => ! $checklist->is_done]);

        return redirect()->route('kegiatan.show', $checklist->kegiatan_id);
    }

    // DELETE: hapus item
    public function destroy(Checklist $checklist)
    {
        $this->pastikanMilikSendiri($checklist);
        $kegiatanId = $checklist->kegiatan_id;
        $checklist->delete();

        return redirect()->route('kegiatan.show', $kegiatanId)
            ->with('sukses', 'Item checklist berhasil dihapus.');
    }

    // Kegiatan harus milik pengguna yang login
    private function pastikanKegiatanMilikSendiri($kegiatan)
    {
        if ($kegiatan->user_id !== auth()->id()) {
            abort(403);
        }
    }

    // Item checklist harus berada di kegiatan milik pengguna yang login
    private function pastikanMilikSendiri($checklist)
    {
        if ($checklist->kegiatan->user_id !== auth()->id()) {
            abort(403);
        }
    }
}