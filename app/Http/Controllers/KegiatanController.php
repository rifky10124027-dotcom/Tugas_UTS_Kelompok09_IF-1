<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KegiatanController extends Controller
{
    // READ: daftar kegiatan milik pengguna yang login
    public function index()
    {
        $kegiatans = auth()->user()->kegiatans()
            ->with('kategori')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('kegiatan.index', compact('kegiatans'));
    }

    // CREATE: tampilkan form tambah
    public function create()
    {
        $kategoris = auth()->user()->kategoris()->orderBy('nama')->get();
        return view('kegiatan.create', compact('kategoris'));
    }

    // CREATE: simpan data baru
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['user_id'] = auth()->id();

        Kegiatan::create($data);

        return redirect()->route('kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil ditambahkan.');
    }

    // READ: detail satu kegiatan
    public function show(Kegiatan $kegiatan)
    {
        $this->pastikanMilikSendiri($kegiatan);
        return view('kegiatan.show', compact('kegiatan'));
    }

    // UPDATE: tampilkan form edit
    public function edit(Kegiatan $kegiatan)
    {
        $this->pastikanMilikSendiri($kegiatan);
        $kategoris = auth()->user()->kategoris()->orderBy('nama')->get();

        return view('kegiatan.edit', compact('kegiatan', 'kategoris'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $this->pastikanMilikSendiri($kegiatan);
        $kegiatan->update($this->validasi($request));

        return redirect()->route('kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil diubah.');
    }

    // DELETE: hapus data
    public function destroy(Kegiatan $kegiatan)
    {
        $this->pastikanMilikSendiri($kegiatan);
        $kegiatan->delete();

        return redirect()->route('kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil dihapus.');
    }

    // Aturan validasi (dipakai store dan update)
    private function validasi(Request $request)
    {
        $aturanJamSelesai = ['nullable', 'date_format:H:i'];
        if ($request->filled('jam_mulai')) {
            $aturanJamSelesai[] = 'after:jam_mulai';
        }

        return $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'kategori_id' => [
                'required',
                Rule::exists('kategoris', 'id')->where('user_id', auth()->id()),
            ],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => $aturanJamSelesai,
            'status' => ['required', Rule::in(['belum', 'proses', 'selesai'])],
        ]);
    }

    private function pastikanMilikSendiri($kegiatan)
    {
        if ($kegiatan->user_id !== auth()->id()) {
            abort(403);
        }
    }
}