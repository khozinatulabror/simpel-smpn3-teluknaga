<?php

namespace App\Http\Controllers;

use App\Models\LayananAdministrasi;

class LayananAdministrasiController extends Controller
{
    public function index()
    {
        $layanan = LayananAdministrasi::where('aktif', true)
            ->orderBy('nama_layanan')
            ->paginate(3);

        return view('layanan.index', compact('layanan'));
    }

    public function show(string $slug)
    {
        $layanan = LayananAdministrasi::where('aktif', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('layanan.show', compact('layanan'));
    }
}
