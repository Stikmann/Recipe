<h1>Edit Category</h1>

<form method="POST" action="/categories/{{ $category->id }}">
    @csrf
    @method('PUT')

    <label>Category Name:</label>
    <br>

    <input type="text" name="name" value="{{ $category->name }}">

    <br><br>

    <button type="submit">
        Update Category
    </button>
</form>

<br>

<a href="/categories">Back</a>