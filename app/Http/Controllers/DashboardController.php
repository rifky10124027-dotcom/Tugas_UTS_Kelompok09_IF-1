<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    // Halaman beranda: ringkasan data milik pengguna yang login
    public function index()
    {
        $user = auth()->user();

        $jumlahHariIni = $user->kegiatans()->whereDate('tanggal', today())->count();
        $jumlahProses = $user->kegiatans()->where('status', 'proses')->count();
        $jumlahSelesai = $user->kegiatans()->where('status', 'selesai')->count();
        $jumlahKategori = $user->kategoris()->count();

        // daftar kegiatan hari ini, diurutkan berdasarkan jam mulai
        $kegiatanHariIni = $user->kegiatans()
            ->with('kategori')
            ->whereDate('tanggal', today())
            ->orderBy('jam_mulai')
            ->get();

        return view('home', compact(
            'jumlahHariIni',
            'jumlahProses',
            'jumlahSelesai',
            'jumlahKategori',
            'kegiatanHariIni'
        ));
    }
}