<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama dengan semua postingan blog.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua postingan blog terbaru
        $posts = Blog::with(['user', 'category'])->latest()->get();

        return view('home', [
            'title' => 'Home',
            'posts' => $posts // Kirimkan data dengan kunci 'posts'
        ]);
    }
}