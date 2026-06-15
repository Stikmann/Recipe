<h1>{{ $recipe->name }}</h1>



<p><strong>{{ __('messages.category') }}:</strong> {{ $recipe->category->name }}</p>

<p><strong>{{ __('messages.description') }}:</strong></p>
<p>{{ $recipe->description }}</p>

<p><strong>{{ __('messages.preparation_steps') }}:</strong></p>
<p>{{ $recipe->preparation_steps }}</p>

<hr>

<h2>{{ __('messages.comments') }}:</h2>

@foreach($recipe->comments as $comment)
    <div>
        <strong>{{ $comment->user->name }}</strong>
        <p>{{ $comment->text }}</p>

       @if(auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->isAdmin()))
    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit">{{ __('messages.delete_comment') }}</button>
    </form>
@endif

    </div>
@endforeach

@auth
    <h3>{{ __('messages.add_comment') }}:</h3>

    <form action="{{ route('comments.store', $recipe->id) }}" method="POST">
        @csrf

        <textarea name="text" required></textarea>

        <br>

        <button type="submit">{{ __('messages.add_comment') }}:</button>
    </form>
@endauth

<br>

<a href="{{ route('recipes.index') }}"> {{ __('messages.back') }} </a>