<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeris';

    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'foto',
        'tanggal_kegiatan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'aktif' => 'boolean',
        ];
    }
}
