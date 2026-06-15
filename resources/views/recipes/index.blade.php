@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="recipe-page">

    <header class="top-bar">
        <div class="logo">Recipe Book</div>

        <div class="nav">
            <a href="{{ route('language.switch', 'en') }}">EN</a>
            <a href="{{ route('language.switch', 'lv') }}">LV</a>

            @guest
                <a class="btn" href="{{ route('login') }}">Login</a>
                <a class="btn" href="{{ route('register') }}">Register</a>
            @endguest

            @auth
                <a class="btn" href="{{ route('profile.edit') }}">Profile</a>
            @endauth
        </div>
    </header>

    <main class="container">

        <div class="title-row">
            <h1>{{ __('messages.recipes') }}</h1>

            @auth
                <a class="primary-btn" href="{{ route('recipes.create') }}">
                    {{ __('messages.create_recipe') }}
                </a>
            @endauth
        </div>

        <section class="filter-box">
            <div class="filter-title">
                <strong>Filter</strong>
            </div>

            <form method="GET" action="{{ route('recipes.index') }}" class="filter-form">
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

                <button type="submit">{{ __('messages.search') }}</button>
            </form>

            @auth
                @if(auth()->user()->isAdmin())
                    <div class="admin-links">
                        <a href="{{ route('categories.index') }}">{{ __('messages.categories') }}</a>
                        <a href="{{ route('categories.create') }}">{{ __('messages.create_category') }}</a>
                    </div>
                @endif
            @endauth
        </section>

        <section class="recipe-grid">
            @foreach($recipes as $recipe)
                <div class="recipe-card">
                    <div class="image-placeholder">
                        <span>Recipe</span>
                    </div>

                    <h2>{{ $recipe->name }}</h2>

                    <p class="category">
                        {{ $recipe->category->name }}
                    </p>

                    <p>{{ $recipe->description }}</p>

                    <div class="card-actions">
                        <a href="{{ route('recipes.show', $recipe->id) }}">
                            {{ __('messages.view') }}
                        </a>

                        @auth
                            @if(auth()->user()->isAdmin() || auth()->id() === $recipe->author_user_id)
                                <a href="{{ route('recipes.edit', $recipe->id) }}">
                                    {{ __('messages.edit') }}
                                </a>

                                <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">{{ __('messages.delete') }}</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </section>

    </main>
</div>