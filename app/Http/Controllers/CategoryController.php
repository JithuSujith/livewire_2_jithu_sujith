<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
  public function show(Category $category)
    {
        $articles = $category->articles()->latest()->get();

        return view('categories.show', compact('category', 'articles'));
    }
}
