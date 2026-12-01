@extends('auth.layout')
@section('auth_content')
<h2>Forgot password?</h2><p>Enter the email associated with your account.</p>
<form method="POST" action="{{ route('password.email') }}">@csrf
<label for="email" class="form-label">Email</label><input id="email" class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required>
<button class="btn btn-primary">Send reset link</button></form>
<a class="d-block mt-3" href="{{ route('login') }}">Return to sign in</a>
@endsection
