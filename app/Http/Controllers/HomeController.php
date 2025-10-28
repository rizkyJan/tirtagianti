<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        if ($role == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role == 'pelanggan') {
            return redirect()->route('pelanggan.dashboard');
        } else {
            // Fallback, jika role tidak terdefinisi
            return redirect('/login');
        }
    }
}