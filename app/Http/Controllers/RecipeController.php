<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\Category;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $recipes = Recipe::query();

if (!auth()->check() || !auth()->user()->isAdmin()) {
    $recipes->where('visibility', true);
}

    if ($request->search) {
        $recipes->where(function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        });
    }

    if ($request->category_id) {
        $recipes->where('category_id', $request->category_id);
    }

    $recipes = $recipes->get();

    $categories = Category::all();

    return view('recipes.index', compact('recipes', 'categories'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->check()) {
    abort(403);
}
        $categories = Category::all();

    return view('recipes.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->check()) {
    abort(403);
}
        $request->validate([
        'category_id' => 'required',
        'name' => 'required|max:255',
        'description' => 'required',
        'preparation_steps' => 'required',
    ]);

    Recipe::create([
        'category_id' => $request->category_id,
        'author_user_id' => auth()->id(),
        'name' => $request->name,
        'description' => $request->description,
        'preparation_steps' => $request->preparation_steps,
        'visibility' => $request->has('visibility'),
    ]);

    return redirect('/recipes');
    }

    /**
     * Display the specified resource.
     */
   public function show(Recipe $recipe)
{
    if (!$recipe->visibility &&
        (!auth()->check() || !auth()->user()->isAdmin()))
    {
        abort(403);
    }

    $recipe->load('comments.user');

    return view('recipes.show', compact('recipe'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
   $recipe = Recipe::findOrFail($id);

if ($recipe->author_user_id !== auth()->id() && !auth()->user()->isAdmin()) {
    abort(403);
}

    $recipe = Recipe::findOrFail($id);
    $categories = Category::all();

    return view('recipes.edit', compact('recipe', 'categories'));
}

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
{
    

    $request->validate([
        'category_id' => 'required',
        'name' => 'required|max:255',
        'description' => 'required',
        'preparation_steps' => 'required',
    ]);

    $recipe = Recipe::findOrFail($id);
    if ($recipe->author_user_id !== auth()->id() && !auth()->user()->isAdmin()) {
    abort(403);
}

    $recipe->update([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'description' => $request->description,
        'preparation_steps' => $request->preparation_steps,
        'visibility' => $request->has('visibility'),
    ]);

    return redirect()->route('recipes.index');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    

    $recipe = Recipe::findOrFail($id);
    if ($recipe->author_user_id !== auth()->id() && !auth()->user()->isAdmin()) {
    abort(403);
}

    $recipe->delete();

    return redirect()->route('recipes.index');
}
}
