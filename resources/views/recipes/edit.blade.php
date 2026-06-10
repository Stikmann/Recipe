<h1>Edit Recipe</h1>

<form action="{{ route('recipes.update', $recipe->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name</label><br>
    <input type="text" name="name" value="{{ $recipe->name }}" required>
    <br><br>

    <label>Category</label><br>
    <select name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <br><br>

    <label>Description</label><br>
    <textarea name="description" required>{{ $recipe->description }}</textarea>
    <br><br>

    <label>Preparation Steps</label><br>
    <textarea name="preparation_steps" required>{{ $recipe->preparation_steps }}</textarea>
    <br><br>

    <label>
        <input type="checkbox" name="visibility"
            {{ $recipe->visibility ? 'checked' : '' }}>
        Public
    </label>
    <br><br>

    <button type="submit">Update Recipe</button>
</form>

<br>
<a href="{{ route('recipes.index') }}">Back</a>