<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    // READ: daftar kategori milik pengguna yang login
    public function index()
    {
        $kategoris = auth()->user()->kategoris()->orderBy('nama')->get();
        return view('kategori.index', compact('kategoris'));
    }

    // CREATE: tampilkan form tambah
    public function create()
    {
        return view('kategori.create');
    }

    // CREATE: simpan data baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => [
                'required', 'string', 'max:100',
                // nama harus unik untuk pengguna ini saja
                Rule::unique('kategoris')->where('user_id', auth()->id()),
            ],
            'warna' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $data['user_id'] = auth()->id();
        Kategori::create($data);

        return redirect()->route('kategori.index')
            ->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    // UPDATE: tampilkan form edit
    public function edit(Kategori $kategori)
    {
        $this->pastikanMilikSendiri($kategori);
        return view('kategori.edit', compact('kategori'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Kategori $kategori)
    {
        $this->pastikanMilikSendiri($kategori);

        $data = $request->validate([
            'nama' => [
                'required', 'string', 'max:100',
                // abaikan data ini sendiri saat cek unik
                Rule::unique('kategoris')
                    ->where('user_id', auth()->id())
                    ->ignore($kategori->id),
            ],
            'warna' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('sukses', 'Kategori berhasil diubah.');
    }

    // DELETE: hapus data
    public function destroy(Kategori $kategori)
    {
        $this->pastikanMilikSendiri($kategori);
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('sukses', 'Kategori berhasil dihapus.');
    }

    // Mencegah pengguna membuka kategori milik orang lain
    private function pastikanMilikSendiri($kategori)
    {
        if ($kategori->user_id !== auth()->id()) {
            abort(403);
        }
    }
}