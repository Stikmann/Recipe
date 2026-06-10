<h1>Recipes</h1>

@auth
    @if(auth()->user()->isAdmin())
        <a href="/recipes/create">Create Recipe</a>
    @endif
@endauth

<form method="GET" action="{{ route('recipes.index') }}">

    <input
        type="text"
        name="search"
        placeholder="Search recipes"
        value="{{ request('search') }}"
    >

    <select name="category_id">
        <option value="">All Categories</option>

        @foreach($categories as $category)
            <option
                value="{{ $category->id }}"
                {{ request('category_id') == $category->id ? 'selected' : '' }}
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">
        Search
    </button>

</form>

<hr>

@foreach($recipes as $recipe)
    <div>
        <h2>{{ $recipe->name }}</h2>

        <p><strong>Description:</strong> {{ $recipe->description }}</p>

        <p><strong>Preparation Steps:</strong> {{ $recipe->preparation_steps }}</p>

        <p><strong>Category:</strong> {{ $recipe->category->name }}</p>

        <a href="{{ route('recipes.show', $recipe->id) }}">View</a>
      
        @auth
    @if(auth()->user()->isAdmin())
<a href="{{ route('recipes.edit', $recipe->id) }}">Edit</a>

<form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit">Delete</button>
     </form>
    @endif
@endauth



</div>

<hr>
@endforeach