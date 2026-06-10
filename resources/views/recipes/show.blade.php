<h1>{{ $recipe->name }}</h1>

<p><strong>Category:</strong> {{ $recipe->category->name }}</p>

<p><strong>Description:</strong></p>
<p>{{ $recipe->description }}</p>

<p><strong>Preparation Steps:</strong></p>
<p>{{ $recipe->preparation_steps }}</p>

<hr>

<h2>Comments</h2>

@foreach($recipe->comments as $comment)
    <div>
        <strong>{{ $comment->user->name }}</strong>
        <p>{{ $comment->text }}</p>

        @if(auth()->check() && auth()->id() === $comment->user_id)
    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit">Delete Comment</button>
    </form>
@endif

    </div>
@endforeach

@auth
    <h3>Add Comment</h3>

    <form action="{{ route('comments.store', $recipe->id) }}" method="POST">
        @csrf

        <textarea name="text" required></textarea>

        <br>

        <button type="submit">Add Comment</button>
    </form>
@endauth

<br>

<a href="{{ route('recipes.index') }}">Back</a>