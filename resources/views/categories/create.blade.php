<h1>Create Category</h1>

<form method="POST" action="/categories">
    @csrf

    <label>Category Name:</label>
    <br>

    <input type="text" name="name">

    <br><br>

    <button type="submit">
        Save Category
    </button>
</form>