<h1>{{ __('messages.edit_category') }}</h1>

<form method="POST" action="/categories/{{ $category->id }}">
    @csrf
    @method('PUT')

   <label>{{ __('messages.category_name') }}</label>
    <br>

    <input type="text" name="name" value="{{ $category->name }}">

    <br><br>

    <button>{{ __('messages.update_category') }}</button>

</form>

<br>

<a href="/categories"> {{ __('messages.back') }} </a>