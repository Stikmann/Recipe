<a href="{{ route('language.switch', 'en') }}">EN</a> |
<a href="{{ route('language.switch', 'lv') }}">LV</a>
<h1>{{ __('messages.categories') }}</h1>

@auth
    @if(auth()->user()->isAdmin())
        <a href="/categories/create">  {{ __('messages.create_category') }} </a>
    @endif
@endauth

<hr>

@foreach($categories as $category)
    <p>
        {{ $category->name }}

        @auth
            @if(auth()->user()->isAdmin())
                <a href="/categories/{{ $category->id }}/edit"> {{ __('messages.edit') }} </a>

                <form method="POST" action="/categories/{{ $category->id }}" style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit"> {{ __('messages.delete') }} </button>
                </form>
            @endif
        @endauth
    </p>
@endforeach