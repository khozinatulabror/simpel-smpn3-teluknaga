<?php

namespace App\Http\Controllers;

use App\Models\LayananAdministrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminLayananController extends Controller
{
    // ========================================
    // MENAMPILKAN DAFTAR LAYANAN
    // ========================================

    public function index()
    {
        $layanans = LayananAdministrasi::orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.layanan.index', compact('layanans'));
    }


    // ========================================
    // MENAMPILKAN FORM TAMBAH LAYANAN
    // ========================================

    public function create()
    {
        return view('admin.layanan.create');
    }


    // ========================================
    // MENYIMPAN LAYANAN BARU
    // ========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'persyaratan' => 'required|string',
            'prosedur' => 'required|string',
            'waktu_pengerjaan' => 'required|string|max:255',
            'jam_pelayanan' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'aktif' => 'required|boolean',
        ]);

        // Membuat slug otomatis
        $slugAwal = Str::slug($validated['nama_layanan']);
        $slug = $slugAwal;
        $nomor = 1;

        // Memastikan slug tidak duplikat
        while (LayananAdministrasi::where('slug', $slug)->exists()) {
            $slug = $slugAwal . '-' . $nomor++;
        }

        // Menyiapkan folder penyimpanan gambar
        $folder = public_path('images/layanan/admin');

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        // Menyimpan gambar
        $gambar = $request->file('gambar');

        $namaGambar = Str::uuid() . '.' .
            $gambar->getClientOriginalExtension();

        $gambar->move($folder, $namaGambar);

        // Menyimpan data layanan ke database
        LayananAdministrasi::create([
            'nama_layanan' => $validated['nama_layanan'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'persyaratan' => $validated['persyaratan'],
            'prosedur' => $validated['prosedur'],
            'waktu_pengerjaan' => $validated['waktu_pengerjaan'],
            'jam_pelayanan' => $validated['jam_pelayanan'],
            'gambar' => 'images/layanan/admin/' . $namaGambar,
            'aktif' => $validated['aktif'],
        ]);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan administrasi berhasil ditambahkan.');
    }


    // ========================================
    // MENAMPILKAN FORM EDIT LAYANAN
    // ========================================

    public function edit(LayananAdministrasi $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }


    // ========================================
    // MEMPERBARUI DATA LAYANAN
    // ========================================

    public function update(Request $request, LayananAdministrasi $layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'persyaratan' => 'required|string',
            'prosedur' => 'required|string',
            'waktu_pengerjaan' => 'required|string|max:255',
            'jam_pelayanan' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'aktif' => 'required|boolean',
        ]);

        // Membuat slug otomatis
        $slugAwal = Str::slug($validated['nama_layanan']);
        $slug = $slugAwal;
        $nomor = 1;

        // Memastikan slug unik selain milik data saat ini
        while (
            LayananAdministrasi::where('slug', $slug)
                ->where('id', '!=', $layanan->id)
                ->exists()
        ) {
            $slug = $slugAwal . '-' . $nomor++;
        }

        // Data yang akan diperbarui
        $data = [
            'nama_layanan' => $validated['nama_layanan'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'persyaratan' => $validated['persyaratan'],
            'prosedur' => $validated['prosedur'],
            'waktu_pengerjaan' => $validated['waktu_pengerjaan'],
            'jam_pelayanan' => $validated['jam_pelayanan'],
            'aktif' => $validated['aktif'],
        ];

        // Memeriksa apakah admin mengunggah gambar baru
        if ($request->hasFile('gambar')) {

            $folder = public_path('images/layanan/admin');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            // Menyimpan gambar baru
            $gambar = $request->file('gambar');

            $namaGambar = Str::uuid() . '.' .
                $gambar->getClientOriginalExtension();

            $gambar->move($folder, $namaGambar);

            // Menghapus gambar lama hanya jika berasal dari upload admin
            if (Str::startsWith(
                $layanan->gambar,
                'images/layanan/admin/'
            )) {
                $gambarLama = public_path($layanan->gambar);

                if (File::exists($gambarLama)) {
                    File::delete($gambarLama);
                }
            }

            $data['gambar'] = 'images/layanan/admin/' . $namaGambar;
        }

        // Memperbarui database
        $layanan->update($data);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan administrasi berhasil diperbarui.');
    }


    // ========================================
    // MENGHAPUS LAYANAN
    // ========================================

    public function destroy(LayananAdministrasi $layanan)
    {
        // Menghapus gambar hanya jika berasal dari upload admin
        if (Str::startsWith(
            $layanan->gambar,
            'images/layanan/admin/'
        )) {
            $gambar = public_path($layanan->gambar);

            if (File::exists($gambar)) {
                File::delete($gambar);
            }
        }

        // Menghapus data layanan dari database
        $layanan->delete();

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan administrasi berhasil dihapus.');
    }
}
