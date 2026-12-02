<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = [
    'user_id', 'kategori_id', 'judul', 'deskripsi',
    'tanggal', 'jam_mulai', 'jam_selesai', 'status',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function checklists()
    {
        return $this->hasMany(Checklist::class);
    }

    public function catatans()
    {
        return $this->hasMany(Catatan::class);
    }
}
