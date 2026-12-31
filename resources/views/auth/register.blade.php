<h2>User registration</h2>

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ url('/register') }}" method="POST">

    @csrf

    <div>
        <label>Name: </label>
        <input type="text" name="name" value="{{ old('name') }}">
    </div>

    <br>

    <div>
        <label>Email: </label>
        <input type="email" name="email" value="{{ old('email') }}">
    </div>

    <br>

    <div>
        <label>Password: </label>
        <input type="password" name="password">
    </div>

    <br>

    <div>
        <label>Confirm Password: </label>
        <input type="password" name="password_confirmation">
    </div>

    <br>

    <button type="submit">Register</button>
</form>