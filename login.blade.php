@extends('auth.layout')
@section('auth_content')
<h2>Sign in</h2>
<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <label class="form-label" for="username">Username</label>
    <input id="username" name="username" class="form-control mb-3" value="{{ old('username') }}" autocomplete="username" required>
    <label class="form-label" for="password">Password</label>
    <input id="password" name="password" type="password" class="form-control mb-3" autocomplete="current-password" required>
    <button class="btn btn-primary">Sign in</button>
    <a class="ms-3" href="{{ route('password.request') }}">Forgot password?</a>
</form>
<p class="mt-3 mb-0">No account? @if (Route::has('password.request'))
    <a href="{{ route('password.request') }}">
        Forgot password?
    </a>
@endif</p>
@endsection
