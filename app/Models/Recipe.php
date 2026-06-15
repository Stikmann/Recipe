<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Recipe extends Model
{
     use SoftDeletes;
 
    protected $fillable = [
    'category_id',
    'author_user_id',
    'name',
    'description',
    'preparation_steps',
    'visibility',

    

];


public function category()
{
    return $this->belongsTo(Category::class);
}

public function author()
{
    return $this->belongsTo(User::class, 'author_user_id');
}

public function ingredients()
{
    return $this->belongsToMany(
        Ingredient::class,
        'recipe_ingredients'
    )->withPivot('quantity', 'unit');
}

public function keywords()
{
    return $this->belongsToMany(
        Keyword::class,
        'recipe_keywords'
    );
}

public function comments()
{
    return $this->hasMany(Comment::class);
}
}
