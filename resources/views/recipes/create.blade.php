<h1>Create Recipe</h1>

<form method="POST" action="/recipes">
    @csrf

    <label>Category:</label><br>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <br><br>

    <label>Name:</label><br>
    <input type="text" name="name">

    <br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea>

    <br><br>

    <label>Preparation Steps:</label><br>
    <textarea name="preparation_steps"></textarea>

    <br><br>

    <label>
        <input type="checkbox" name="visibility" checked>
        Public
    </label>

    <br><br>

    <button type="submit">Save Recipe</button>
</form>

<br>

<a href="/recipes">Back</a>