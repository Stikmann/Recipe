<h1>Categories</h1>

@auth
    @if(auth()->user()->isAdmin())
        <a href="/categories/create">Create Category</a>
    @endif
@endauth

<hr>

@foreach($categories as $category)
    <p>
        {{ $category->name }}

        @auth
            @if(auth()->user()->isAdmin())
                <a href="/categories/{{ $category->id }}/edit">Edit</a>

                <form method="POST" action="/categories/{{ $category->id }}" style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit">Delete</button>
                </form>
            @endif
        @endauth
    </p>
@endforeach