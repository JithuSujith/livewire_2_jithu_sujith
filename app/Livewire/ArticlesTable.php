<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;

class ArticlesTable extends Component
{
    public function delete(Article $article)
    {
        $article->delete();
    }

    public function render()
    {
        $articles = Article::with('category')->get();

        return view('livewire.articles-table', compact('articles'));
    }
}
