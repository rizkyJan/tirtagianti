<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    // Method untuk menampilkan daftar semua blog (untuk publik)
    public function index()
    {
        $posts = Blog::with(['user', 'category'])->latest()->get();

        return view('home', [
            'title' => 'All Blogs',
            'posts' => $posts
        ]);
    }

    public function blog()
    {
        $posts = Blog::with(['user', 'category'])->latest()->get();

        return view('blog.blog', [
            'title' => 'All Blogs',
            'posts' => $posts
        ]);
    }

    public function userPosts()
    {
        // Ambil semua postingan yang hanya dibuat oleh user yang sedang login
        $posts = auth()->user()->blogs()->with(['category', 'user'])->latest()->get();

        return view('dashboard', [
            'posts' => $posts,
            'title' => 'Dashboard Saya'
        ]);
    }


    public function adminIndex()
    {
        // Periksa apakah user yang sedang login adalah admin
        if (Auth::user()->is_admin) {
            // Admin dapat melihat semua postingan
            $posts = Blog::with(['user', 'category'])->latest()->get();
        } else {
            // User biasa hanya dapat melihat postingan miliknya
            $posts = Auth::user()->blogs()->with('category')->latest()->get();
        }

        return view('admin.blogs.index', [
            'title' => 'Dashboard',
            'posts' => $posts
        ]);
    }

    // Method untuk menampilkan single blog (untuk publik)
    public function show(Blog $blog)
    {
        return view('blog.blogs', [
            'title' => 'single Post',
            'post' => $blog
        ]);
    }

    // Method untuk menampilkan formulir tambah blog (untuk semua yang login)
    public function create()
    {
        // Cukup pastikan user sudah login
        if (!Auth::check()) {
            abort(403);
        }

        $users = User::all();
        $categories = Category::all();

        return view('admin.blogs.create', [
            'title' => 'Create Blog',
            'users' => $users,
            'categories' => $categories
        ]);
    }

    // Method untuk menyimpan blog baru (untuk semua yang login)
    public function store(Request $request)
    {
        // Cukup pastikan user sudah login
        if (!Auth::check()) {
            abort(403);
        }

        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required',
        ]);

        $validatedData['slug'] = Str::slug($request->title);
        Blog::create($validatedData);

        return redirect('/')->with('success', 'Blog post created successfully!');
    }

    // Method untuk menampilkan formulir edit (khusus pemilik atau admin)
    // app/Http/Controllers/BlogController.php
    // ...

    // Method untuk menampilkan formulir edit (khusus pemilik atau admin)
    public function edit(Blog $blog)
    {
        // Cek apakah user adalah admin ATAU pemilik blog
        if (!auth()->user()->is_admin && $blog->user_id !== auth()->id()) {
            abort(403, 'Anda tidak diizinkan untuk mengedit postingan ini.');
        }

        $users = User::all();
        $categories = Category::all();

        // Logika baru untuk mengembalikan view yang berbeda
        if (auth()->user()->is_admin) {
            return view('admin.blogs.edit', [
                'title' => 'Edit Blog',
                'blog' => $blog,
                'users' => $users,
                'categories' => $categories
            ]);
        } else {
            return view('blog.edit', [
                'title' => 'Edit Postingan Anda',
                'blog' => $blog,
                'users' => $users,
                'categories' => $categories
            ]);
        }
    }

    // Method untuk memperbarui blog (khusus pemilik atau admin)
    // app/Http/Controllers/BlogController.php

    // ...

    // Method untuk memperbarui blog (khusus pemilik atau admin)
   public function update(Request $request, Blog $blog)
{
    // Cek apakah user adalah admin ATAU pemilik blog
    if (!auth()->user()->is_admin && $blog->user_id !== auth()->id()) {
        abort(403, 'Anda tidak diizinkan untuk memperbarui postingan ini.');
    }
    
    // Aturan validasi
    $rules = [
        'title' => 'required|max:255',
        'category_id' => 'required|exists:categories,id',
        'body' => 'required',
    ];

    // Jika judul berubah, tambahkan aturan unique
    if ($request->title != $blog->title) {
        $rules['title'] .= '|unique:blogs';
    }

    $validatedData = $request->validate($rules);
    
    $validatedData['slug'] = Str::slug($request->title);

    // Perbarui postingan di database
    $blog->update($validatedData);

    // Logika redireksi yang diperbarui
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.blogs.index')->with('success', 'Postingan berhasil diperbarui!');
    } else {
        return redirect()->route('user.posts')->with('success', 'Postingan berhasil diperbarui!');
    }
}

    // Method untuk menghapus blog (khusus pemilik atau admin)
    public function destroy(Blog $blog)
    {
        // ... (Logika otorisasi) ...

        $blog->delete();

        // Logika redireksi yang diperbarui
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.blogs.index')->with('success', 'Postingan berhasil dihapus!');
        } else {
            return redirect()->route('user.posts')->with('success', 'Postingan berhasil dihapus!');
        }
    }
}
