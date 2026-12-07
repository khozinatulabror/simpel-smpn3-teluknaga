<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminLaporanController extends Controller
{
    public function galeri()
    {
        $galeris = Galeri::orderByDesc('tanggal_kegiatan')
            ->orderByDesc('created_at')
            ->get();

        $jumlahGaleri = $galeris->count();
        $jumlahAktif = $galeris->where('aktif', true)->count();
        $jumlahNonaktif = $galeris->where('aktif', false)->count();

        $pdf = Pdf::loadView('admin.laporan.galeri', compact(
            'galeris',
            'jumlahGaleri',
            'jumlahAktif',
            'jumlahNonaktif'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-galeri-sekolah.pdf');
    }
}
