<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LayananAdministrasi;
use App\Models\BeritaSekolah;
use App\Models\Galeri;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $jumlahLayanan = LayananAdministrasi::count();

        $jumlahAdmin = User::where('role', 'admin')->count();

        $jumlahBerita = BeritaSekolah::count();

        $jumlahGaleri = Galeri::count();

        return view('admin.dashboard', compact(
            'jumlahLayanan',
            'jumlahAdmin',
            'jumlahBerita',
            'jumlahGaleri'
        ));
    }
}
