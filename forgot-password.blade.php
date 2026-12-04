@extends('auth.layout')

@section('auth_content')

<h2>Forgot password?</h2>

<p>
    Enter your email address to receive
    a password reset link.
</p>

<form method="POST"
      action="{{ route('password.email') }}">

    @csrf

    <label for="email" class="form-label">
        Email
    </label>

    <input type="email" id="email" name="email"
           class="form-control mb-3"
           value="{{ old('email') }}"
           autocomplete="email" required>

    <button type="submit" class="btn btn-primary">
        Send reset link
    </button>

</form>

<hr>

<a href="{{ route('student.login') }}">
    Student sign in
</a>

<span class="mx-2">|</span>

<a href="{{ route('login') }}">
    Administrator sign in
</a>

@endsection