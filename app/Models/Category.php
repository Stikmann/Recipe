<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
    'name',
    'creator_user_id'
];

public function recipes()
{
    return $this->hasMany(Recipe::class);
}

public function creator()
{
    return $this->belongsTo(User::class, 'creator_user_id');
}
}
