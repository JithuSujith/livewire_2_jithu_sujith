<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
     protected $fillable = [
        'name',
        'img',
        'description'
    ];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
