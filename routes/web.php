
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Models\Category;
use App\Models\Article;

Route::get('/', function () {

    // Get all categories from the database
    $categories = Category::all();

    // Get the 4 latest articles with their categories
    $articles = Article::with('category')
        ->latest()
        ->take(4)
        ->get();

    return view('welcome', compact('categories', 'articles'));

})->name('home');


Route::get('/articles', [ArticleController::class, 'index'])
    ->name('index');

Route::get('/articles/create', [ArticleController::class, 'create'])
    ->name('create');

Route::get('/articles/edit/{article}', [ArticleController::class, 'edit'])
    ->name('articles.edit');


Route::get('/categories/{category}', [CategoryController::class, 'show'])
    ->name('categories.show');
