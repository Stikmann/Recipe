<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Recipe;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Recipe $recipe)
    {
        $request->validate([
            'text' => 'required'
        ]);

        Comment::create([
            'recipe_id' => $recipe->id,
            'user_id' => auth()->id(),
            'text' => $request->text,
        ]);

        return redirect()->back();
    }

    public function destroy(Comment $comment)
{
    if ($comment->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
        abort(403);
    }

    $recipeId = $comment->recipe_id;

    $comment->delete();

    return redirect()->route('recipes.show', $recipeId);
}
}