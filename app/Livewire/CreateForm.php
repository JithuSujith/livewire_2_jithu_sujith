<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Category;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

class CreateForm extends Component
{
    use WithFileUploads;

    #[Validate('required|min:3')]
    public $title = '';

    #[Validate('required|min:15')]
    public $description = '';

    #[Validate('required|min:20')]
    public $content = '';

    #[Validate('required|image|max:1024')]
    public $img;

    #[Validate('required|exists:categories,id')]
    public $category_id = '';

    public function store()
    {
        $this->validate();

        $imagepath = $this->img->store('images', 'public');

        Article::create([
            'title' => $this->title,
            'description' => $this->description,
            'content' => $this->content,
            'img' => $imagepath,
            'category_id' => $this->category_id,
        ]);

        session()->flash('success', 'Article published successfully!');

        $this->reset([
            'title',
            'description',
            'content',
            'img',
            'category_id'
        ]);
    }

    public function render()
    {
        $categories = Category::all();

        return view('livewire.create-form', compact('categories'));
    }
}