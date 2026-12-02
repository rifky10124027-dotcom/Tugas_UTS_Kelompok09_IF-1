<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class CatatanController extends Controller
{
    // CREATE: tambah catatan ke sebuah kegiatan
    public function store(Request $request, Kegiatan $kegiatan)
    {
        $this->pastikanKegiatanMilikSendiri($kegiatan);

        $data = $request->validate([
            'isi' => ['required', 'string', 'max:2000'],
        ]);

        $kegiatan->catatans()->create($data);

        return redirect()->route('kegiatan.show', $kegiatan)
            ->with('sukses', 'Catatan berhasil ditambahkan.');
    }

    // UPDATE: tampilkan form edit
    public function edit(Catatan $catatan)
    {
        $this->pastikanMilikSendiri($catatan);
        return view('catatan.edit', compact('catatan'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Catatan $catatan)
    {
        $this->pastikanMilikSendiri($catatan);

        $data = $request->validate([
            'isi' => ['required', 'string', 'max:2000'],
        ]);

        $catatan->update($data);

        return redirect()->route('kegiatan.show', $catatan->kegiatan_id)
            ->with('sukses', 'Catatan berhasil diubah.');
    }

    // DELETE: hapus catatan
    public function destroy(Catatan $catatan)
    {
        $this->pastikanMilikSendiri($catatan);
        $kegiatanId = $catatan->kegiatan_id;
        $catatan->delete();

        return redirect()->route('kegiatan.show', $kegiatanId)
            ->with('sukses', 'Catatan berhasil dihapus.');
    }

    // Kegiatan harus milik pengguna yang login
    private function pastikanKegiatanMilikSendiri($kegiatan)
    {
        if ($kegiatan->user_id !== auth()->id()) {
            abort(403);
        }
    }

    // Catatan harus berada di kegiatan milik pengguna yang login
    private function pastikanMilikSendiri($catatan)
    {
        if ($catatan->kegiatan->user_id !== auth()->id()) {
            abort(403);
        }
    }
}