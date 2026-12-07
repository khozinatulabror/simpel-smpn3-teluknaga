<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminGaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(9);

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tanggal_kegiatan' => 'nullable|date',
            'aktif' => 'nullable|boolean',
        ]);

        $folder = public_path('images/galeri');
        File::ensureDirectoryExists($folder);

        $namaFoto = time().'_'.uniqid().'.'.$request->file('foto')->extension();

        $request->file('foto')->move($folder, $namaFoto);

        $validated['foto'] = 'images/galeri/'.$namaFoto;
        $validated['aktif'] = $request->boolean('aktif');

        Galeri::create($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, string $id)
    {
        $galeri = Galeri::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tanggal_kegiatan' => 'nullable|date',
            'aktif' => 'nullable|boolean',
        ]);

        if ($request->hasFile('foto')) {
            if (
                $galeri->foto &&
                str_starts_with($galeri->foto, 'images/galeri/')
            ) {
                $fotoLama = public_path($galeri->foto);

                if (File::exists($fotoLama)) {
                    File::delete($fotoLama);
                }
            }

            $folder = public_path('images/galeri');
            File::ensureDirectoryExists($folder);

            $namaFoto = time().'_'.uniqid().'.'.$request->file('foto')->extension();

            $request->file('foto')->move($folder, $namaFoto);

            $validated['foto'] = 'images/galeri/'.$namaFoto;
        }

        $validated['aktif'] = $request->boolean('aktif');

        $galeri->update($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        if (
            $galeri->foto &&
            str_starts_with($galeri->foto, 'images/galeri/')
        ) {
            $foto = public_path($galeri->foto);

            if (File::exists($foto)) {
                File::delete($foto);
            }
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
