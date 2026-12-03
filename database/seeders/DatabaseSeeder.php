<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun untuk login
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password']
        );

        // Kategori contoh
        $warna = [
            'Belajar'  => '#0d6efd',
            'Kerja'    => '#dc3545',
            'Olahraga' => '#198754',
            'Pribadi'  => '#fd7e14',
        ];

        $kategoris = [];
        foreach ($warna as $nama => $kode) {
            $kategoris[$nama] = $user->kategoris()
                ->firstOrCreate(['nama' => $nama], ['warna' => $kode]);
        }

        // Kegiatan contoh beserta checklist dan catatannya
        $kegiatans = [
            [
                'judul' => 'Belajar bahasa Inggris',
                'kategori' => 'Belajar',
                'tanggal' => now()->toDateString(),
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'status' => 'proses',
                'deskripsi' => 'Latihan kosakata dan listening.',
                'checklists' => [
                    ['Hafalkan 20 kosakata baru', true],
                    ['Latihan listening 30 menit', true],
                    ['Kerjakan soal grammar', false],
                ],
                'catatans' => ['Fokus ke tenses minggu ini.'],
            ],
            [
                'judul' => 'Lari pagi',
                'kategori' => 'Olahraga',
                'tanggal' => now()->toDateString(),
                'jam_mulai' => '06:00',
                'jam_selesai' => '06:45',
                'status' => 'selesai',
                'deskripsi' => 'Lari keliling gasibu.',
                'checklists' => [
                    ['Pemanasan', true],
                    ['Lari 3 km', true],
                ],
                'catatans' => ['Target minggu depan: 4 km.'],
            ],
            [
                'judul' => 'Rapat kelompok',
                'kategori' => 'Kerja',
                'tanggal' => now()->addDay()->toDateString(),
                'jam_mulai' => '13:00',
                'jam_selesai' => '14:00',
                'status' => 'belum',
                'deskripsi' => 'Membahas pembagian tugas dan report.',
                'checklists' => [
                    ['Siapkan bahan', false],
                    ['Bawa laptop', false],
                ],
                'catatans' => [],
            ],
            [
                'judul' => 'Belanja kebutuhan bulanan',
                'kategori' => 'Pribadi',
                'tanggal' => now()->addDays(2)->toDateString(),
                'jam_mulai' => null,
                'jam_selesai' => null,
                'status' => 'belum',
                'deskripsi' => null,
                'checklists' => [],
                'catatans' => ['Cek stok sabun dan beras dulu.'],
            ],
        ];

        foreach ($kegiatans as $data) {
            $kegiatan = $user->kegiatans()->create([
                'kategori_id' => $kategoris[$data['kategori']]->id,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'tanggal' => $data['tanggal'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'status' => $data['status'],
            ]);

            foreach ($data['checklists'] as [$item, $selesai]) {
                $kegiatan->checklists()->create(['item' => $item, 'is_done' => $selesai]);
            }

            foreach ($data['catatans'] as $isi) {
                $kegiatan->catatans()->create(['isi' => $isi]);
            }
        }
    }
}