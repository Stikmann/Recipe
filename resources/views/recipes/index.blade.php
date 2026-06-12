<a href="{{ route('language.switch', 'en') }}">EN</a> |
<a href="{{ route('language.switch', 'lv') }}">LV</a>

<h1>{{ __('messages.recipes') }}</h1>

@auth
    @if(auth()->user()->isAdmin())
<a href="{{ route('recipes.create') }}">
    {{ __('messages.create_recipe') }}
</a>
    @endif
@endauth

<form method="GET" action="{{ route('recipes.index') }}">

    <input
        type="text"
        name="search"
        placeholder="{{ __('messages.search') }}"
        value="{{ request('search') }}"
    >

    <select name="category_id">
        <option value="">{{ __('messages.categories') }}</option>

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
    {{ __('messages.search') }}
</button>

</form>

<hr>

@foreach($recipes as $recipe)
    <div>
        <h2>{{ $recipe->name }}</h2>

       <p><strong>{{ __('messages.description') }}:</strong> {{ $recipe->description }}</p>

<p><strong>{{ __('messages.preparation_steps') }}:</strong> {{ $recipe->preparation_steps }}</p>

<p><strong>{{ __('messages.category') }}:</strong> {{ $recipe->category->name }}</p>

<a href="{{ route('recipes.show', $recipe->id) }}">{{ __('messages.view') }}</a>

@auth
    @if(auth()->user()->isAdmin())
        <a href="{{ route('recipes.edit', $recipe->id) }}">{{ __('messages.edit') }}</a>

        <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit">{{ __('messages.delete') }}</button>
        </form>
    @endif
@endauth



</div>

<hr>
@endforeach