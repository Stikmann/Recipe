<h1>{{ __('messages.create_category') }}</h1>

<form method="POST" action="/categories">
    @csrf

    <label>{{ __('messages.category_name') }}</label>
    <br>

    <input type="text" name="name">

    <br><br>

    <button>{{ __('messages.save_category') }}</button>

</form>