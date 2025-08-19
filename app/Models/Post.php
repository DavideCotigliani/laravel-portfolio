<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //colleghiamo la categoria
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    //colleghiamo i tag al post(avrà diversi tag)
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
