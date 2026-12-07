<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolahs';

    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'status_sekolah',
        'jenjang',
        'alamat',
        'sejarah',
        'visi',
        'misi',
        'telepon',
        'email',
        'foto',
    ];
}
