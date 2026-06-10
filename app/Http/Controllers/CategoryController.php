<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $categories = \App\Models\Category::all();

    return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->isAdmin()) {
    abort(403);
}
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
    abort(403);
}
         $request->validate([
        'name' => 'required|max:255'
    ]);

    \App\Models\Category::create([
        'name' => $request->name,
        'creator_user_id' => auth()->id()
    ]);

    return redirect('/categories');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
{
    if (!auth()->user()->isAdmin()) {
    abort(403);
}
    return view('categories.edit', compact('category'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
{
    if (!auth()->user()->isAdmin()) {
    abort(403);
}
    $request->validate([
        'name' => 'required|max:255'
    ]);

    $category->update([
        'name' => $request->name
    ]);

    return redirect('/categories');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
{
    if (!auth()->user()->isAdmin()) {
    abort(403);
}
    $category->delete();

    return redirect('/categories');
}
}
