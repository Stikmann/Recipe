<h1>{{ __('messages.create_recipe') }}</h1>

<form method="POST" action="/recipes">
    @csrf

   <label>{{ __('messages.category') }}:</label><br>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <br><br>

    <label>{{ __('messages.name') }}:</label><br>
    <input type="text" name="name">

    <br><br>

    <label>{{ __('messages.description') }}:</label><br>
    <textarea name="description"></textarea>

    <br><br>

    <label>{{ __('messages.preparation_steps') }}:</label><br>
    <textarea name="preparation_steps"></textarea>

    <br><br>

    <label>
        <input type="checkbox" name="visibility" checked>
        {{ __('messages.public') }}
    </label>

    <br><br>

    <button type="submit">{{ __('messages.save_recipe') }}</button>
</form>

<br>

<a href="/recipes">{{ __('messages.back') }}</a>