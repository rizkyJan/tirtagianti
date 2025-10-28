<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function show(User $user)
    {
        $user->load('blogs');
        $blogs = $user->blogs;
        return view('home', [
            'title' => "Posts by Author : $user->name",
            'posts' => $blogs,
        ]);
    }
}
