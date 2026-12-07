<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananAdministrasi extends Model
{
    protected $table = 'layanan_administrasi';

    protected $fillable = [
        'nama_layanan',
        'slug',
        'kategori',
        'deskripsi',
        'persyaratan',
        'prosedur',
        'waktu_pengerjaan',
        'jam_pelayanan',
        'gambar',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }
}
