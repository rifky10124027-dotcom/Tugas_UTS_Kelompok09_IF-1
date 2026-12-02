<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Checklist extends Model
{
    protected $fillable = ['kegiatan_id', 'item', 'is_done'];

    protected function casts(): array
    {
        return ['is_done' => 'boolean'];
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}