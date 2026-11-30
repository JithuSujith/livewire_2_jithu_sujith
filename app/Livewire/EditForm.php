<?php
namespace App\Livewire;

use App\Models\Article;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class EditForm extends Component
{
    use WithFileUploads;

    public $article_id;
    public $article;
    public $title;
    public $description;
    public $content;
    public $img;
    public $existingImage;
    public $category_id;

    public function mount($article_id)
    {
        $this->article = Article::findOrFail($article_id);

        $this->article_id = $this->article->id;
        $this->title = $this->article->title;
        $this->description = $this->article->description;
        $this->content = $this->article->content;
        $this->existingImage = $this->article->img;
        $this->category_id = $this->article->category_id;
    }

    public function update()
    {
        $this->validate([
            'title' => 'required|min:3',
            'description' => 'required|min:15',
            'content' => 'required|min:20',
            'img' => 'nullable|image|max:1024',
            'category_id' => 'required|exists:categories,id',
        ]);

        $article = Article::findOrFail($this->article_id);

        $imagePath = $this->existingImage;

        if ($this->img) {

            if ($this->existingImage) {
                Storage::disk('public')->delete($this->existingImage);
            }

            $imagePath = $this->img->store('images', 'public');
        }

        $article->update([
            'title' => $this->title,
            'description' => $this->description,
            'content' => $this->content,
            'img' => $imagePath,
            'category_id' => $this->category_id,
        ]);

        session()->flash('success', 'Article updated successfully!');

        return redirect()->route('articles.index');
    }

    public function render()
    {
        $categories = Category::all();

        return view('livewire.edit-form', compact('categories'));
    }
}
