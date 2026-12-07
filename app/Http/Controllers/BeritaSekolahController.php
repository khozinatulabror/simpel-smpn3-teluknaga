<?php

namespace App\Http\Controllers;

use App\Models\BeritaSekolah;

class BeritaSekolahController extends Controller
{
    public function show(string $slug)
    {
        $berita = BeritaSekolah::where('slug', $slug)
            ->where('status', 'terbit')
            ->where(function ($query) {
                $query->whereNull('tanggal_publikasi')
                    ->orWhereDate('tanggal_publikasi', '<=', now()->toDateString());
            })
            ->firstOrFail();

        return view('berita.show', compact('berita'));
    }
}
