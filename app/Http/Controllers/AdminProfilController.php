<?php

namespace App\Http\Controllers;

use App\Models\ProfilSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminProfilController extends Controller
{
    // Menampilkan seluruh data profil
    public function index()
    {
        $profils = ProfilSekolah::latest()->paginate(10);

        return view('admin.profil.index', compact('profils'));
    }

    // Menampilkan form tambah profil
    public function create()
    {
        return view('admin.profil.create');
    }

    // Menyimpan profil baru
    public function store(Request $request)
    {
        $validated = $this->validasiProfil($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->uploadFoto($request);
        }

        ProfilSekolah::create($validated);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil sekolah berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(ProfilSekolah $profil)
    {
        return view('admin.profil.edit', compact('profil'));
    }

    // Memperbarui profil
    public function update(Request $request, ProfilSekolah $profil)
    {
        $validated = $this->validasiProfil($request);

        if ($request->hasFile('foto')) {
            $this->hapusFoto($profil);
            $validated['foto'] = $this->uploadFoto($request);
        }

        $profil->update($validated);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }

    // Menghapus profil
    public function destroy(ProfilSekolah $profil)
    {
        $this->hapusFoto($profil);
        $profil->delete();

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil sekolah berhasil dihapus.');
    }

    // Validasi seluruh input
    private function validasiProfil(Request $request): array
    {
        return $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'npsn' => 'nullable|string|max:20',
            'status_sekolah' => 'nullable|string|max:100',
            'jenjang' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'sejarah' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
    }

    // Upload foto profil
    private function uploadFoto(Request $request): string
    {
        $folder = public_path('images/profil');

        File::ensureDirectoryExists($folder);

        $namaFoto = time() . '_' . uniqid() . '.' .
            $request->file('foto')->extension();

        $request->file('foto')->move($folder, $namaFoto);

        return 'images/profil/' . $namaFoto;
    }

    // Menghapus foto lama
    private function hapusFoto(ProfilSekolah $profil): void
    {
        if (
            $profil->foto &&
            str_starts_with($profil->foto, 'images/profil/')
        ) {
            $fotoLama = public_path($profil->foto);

            if (File::exists($fotoLama)) {
                File::delete($fotoLama);
            }
        }
    }
}
