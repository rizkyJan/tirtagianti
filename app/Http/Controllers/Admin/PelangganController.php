<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { {
            // 1. Ambil semua data user yang rolenya 'pelanggan'
            $pelanggan = User::where('role', 'pelanggan')->orderBy('name', 'asc')->get();

            // 2. Kirim data ke view
            return view('admin.pelanggan.index', compact('pelanggan'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Method ini hanya bertugas menampilkan view form 'create'
        return view('admin.pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'no_sambungan' => ['nullable', 'string', 'max:255', 'unique:' . User::class],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
        ]);

        // 2. Jika validasi lolos, buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
            'no_sambungan' => $request->no_sambungan,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'role' => 'pelanggan', // Otomatis set role sebagai 'pelanggan'
        ]);

        // 3. Arahkan kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan baru (' . $user->name . ') berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        // 2. Tampilkan view 'edit' dan kirim data pelanggan
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pelanggan = User::findOrFail($id);

        // 2. Validasi data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Rule 'unique' harus mengabaikan ID user ini sendiri
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($pelanggan->id)],
            'no_sambungan' => ['nullable', 'string', 'max:255', Rule::unique('users')->ignore($pelanggan->id)],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            // Password dibuat 'nullable' (opsional)
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        // 3. Siapkan data untuk di-update
        $data = $request->only('name', 'email', 'no_sambungan', 'nomor_hp', 'alamat');

        // 4. Cek jika admin mengisi password baru
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        // Jika tidak diisi, password lama tidak akan berubah

        // 5. Update data pelanggan
        $pelanggan->update($data);

        // 6. Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan (' . $pelanggan->name . ') berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        // 2. Simpan namanya untuk pesan sukses
        $namaPelanggan = $pelanggan->name;

        // 3. Hapus user dari database
        $pelanggan->delete();

        // 4. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan (' . $namaPelanggan . ') berhasil dihapus.');
    }
}
