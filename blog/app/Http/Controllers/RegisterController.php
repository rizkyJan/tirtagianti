<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Menampilkan halaman registrasi
    public function create()
    {
        return view('auth.register', [
            'title' => 'Register'
        ]);
    }

    // Menyimpan data user baru
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'max:255'],
            'username' => ['required', 'unique:users', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:5', 'max:255']
        ]);

        // Mengenkripsi password sebelum disimpan
        $validatedData['password'] = Hash::make($validatedData['password']);
        
        // Atur is_admin secara otomatis menjadi 0 untuk user baru
        $validatedData['is_admin'] = 0;

        // Buat user baru di database
        User::create($validatedData);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}