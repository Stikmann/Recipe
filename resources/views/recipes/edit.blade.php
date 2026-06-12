<h1>{{ __('messages.edit_recipe') }}</h1>

<form action="{{ route('recipes.update', $recipe->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>{{ __('messages.name') }}</label><br>
    <input type="text" name="name" value="{{ $recipe->name }}" required>
    <br><br>

    <label>{{ __('messages.category') }}</label><br>
    <select name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <br><br>

    <label>{{ __('messages.description') }} </label><br>
    <textarea name="description" required>{{ $recipe->description }}</textarea>
    <br><br>

    <label>{{ __('messages.preparation_steps') }}</label><br>
    <textarea name="preparation_steps" required>{{ $recipe->preparation_steps }}</textarea>
    <br><br>

    <label>
        <input type="checkbox" name="visibility"
            {{ $recipe->visibility ? 'checked' : '' }}>
        {{ __('messages.public') }}
    </label>
    <br><br>

    <button type="submit">{{ __('messages.update_recipe') }}</button>
</form>

<br>
<a href="{{ route('recipes.index') }}">{{ __('messages.back') }}</a>