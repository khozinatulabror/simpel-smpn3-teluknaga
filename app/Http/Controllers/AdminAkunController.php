<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminAkunController extends Controller
{
    public function index()
    {
        $akuns = User::where('role', 'admin')
            ->latest()
            ->paginate(10);

        return view('admin.akun.index', compact('akuns'));
    }

    public function create()
    {
        return view('admin.akun.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'admin',
        ]);

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun administrator berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $akun = User::where('role', 'admin')
            ->findOrFail($id);

        return view('admin.akun.edit', compact('akun'));
    }

    public function update(Request $request, string $id)
    {
        $akun = User::where('role', 'admin')
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($akun->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $akun->name = $validated['name'];
        $akun->email = $validated['email'];

        if (!empty($validated['password'])) {
            $akun->password = $validated['password'];
        }

        $akun->save();

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun administrator berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $akun = User::where('role', 'admin')
            ->findOrFail($id);

        // Admin tidak boleh menghapus akun yang sedang digunakan.
        if ((string) $akun->id === (string) session('admin_id')) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        // Lindungi akun administrator terakhir.
        if (User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun administrator.');
        }

        $akun->delete();

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun administrator berhasil dihapus.');
    }
}
