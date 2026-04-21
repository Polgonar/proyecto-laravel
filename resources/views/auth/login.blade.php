@extends('layouts.app')

@section('content')

<h2>Login</h2>

<form method="POST" action="{{ url('/login') }}">
    @csrf

    <div>
        <label>Email:</label>
        <input type="email" name="email" required>
    </div>

    <div>
        <label>Password:</label>
        <input type="password" name="password" required>
    </div>

    <button type="submit">Login</button>
</form>

@endsection