<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return view('articles.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {    
         $categories = Category::all();
        return view('articles.create', compact('categories'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        return view('articles.edit',['article_id'=>$article->id]);
    }

   

    
}
