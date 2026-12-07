<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaSekolah extends Model
{
    protected $table = 'berita_sekolahs';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'gambar',
        'penulis',
        'tanggal_publikasi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'date',
        ];
    }
}
