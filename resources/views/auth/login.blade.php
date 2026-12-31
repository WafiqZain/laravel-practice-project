<h2>User Login</h2>

@if (session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ url('/login') }}" method="POST">

    @csrf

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

    <button type="submit">Login</button>
</form>

<p>
    Don't have an account?
    <a href="{{ url('/register') }}">Register here!</a>
</p>