<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keyword extends Model
{
    protected $fillable = [
    'term',
    'created_by_user_id'
];

public function recipes()
{
    return $this->belongsToMany(
        Recipe::class,
        'recipe_keywords'
    );
}
}
