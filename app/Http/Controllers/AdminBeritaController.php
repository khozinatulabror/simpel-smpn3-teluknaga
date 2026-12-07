<?php

namespace App\Http\Controllers;

use App\Models\BeritaSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminBeritaController extends Controller
{
    public function index()
    {
        $berita = BeritaSekolah::latest()->paginate(10);

        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'ringkasan' => 'required|string',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'penulis' => 'required|string|max:255',
            'tanggal_publikasi' => 'nullable|date',
            'status' => 'required|in:draft,terbit',
        ]);

        $validated['slug'] = $this->buatSlugUnik($validated['judul']);

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/berita');

            File::ensureDirectoryExists($folder);

            $namaGambar = time() . '_' . uniqid() . '.' .
                $request->file('gambar')->extension();

            $request->file('gambar')->move($folder, $namaGambar);

            $validated['gambar'] = 'images/berita/' . $namaGambar;
        }

        BeritaSekolah::create($validated);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(BeritaSekolah $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, BeritaSekolah $berita)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'ringkasan' => 'required|string',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'penulis' => 'required|string|max:255',
            'tanggal_publikasi' => 'nullable|date',
            'status' => 'required|in:draft,terbit',
        ]);

        if ($berita->judul !== $validated['judul']) {
            $validated['slug'] = $this->buatSlugUnik(
                $validated['judul'],
                $berita->id
            );
        }

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/berita');

            File::ensureDirectoryExists($folder);

            // Hapus gambar lama jika berasal dari folder berita.
            if (
                $berita->gambar &&
                str_starts_with($berita->gambar, 'images/berita/')
            ) {
                $gambarLama = public_path($berita->gambar);

                if (File::exists($gambarLama)) {
                    File::delete($gambarLama);
                }
            }

            $namaGambar = time() . '_' . uniqid() . '.' .
                $request->file('gambar')->extension();

            $request->file('gambar')->move($folder, $namaGambar);

            $validated['gambar'] = 'images/berita/' . $namaGambar;
        }

        $berita->update($validated);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(BeritaSekolah $berita)
    {
        // Hapus gambar jika berasal dari folder berita.
        if (
            $berita->gambar &&
            str_starts_with($berita->gambar, 'images/berita/')
        ) {
            $gambar = public_path($berita->gambar);

            if (File::exists($gambar)) {
                File::delete($gambar);
            }
        }

        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function buatSlugUnik(string $judul, ?int $id = null): string
    {
        $slugDasar = Str::slug($judul);
        $slug = $slugDasar;
        $nomor = 1;

        while (
            BeritaSekolah::where('slug', $slug)
                ->when($id, function ($query) use ($id) {
                    $query->where('id', '!=', $id);
                })
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $nomor;
            $nomor++;
        }

        return $slug;
    }
}
