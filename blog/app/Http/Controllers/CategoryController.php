<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $category->load('blogs');
        $blogs = $category->blogs;
        return view('home', [
            'title' => "category : $category->name",
            'posts' => $blogs,
        ]);
    }
}
