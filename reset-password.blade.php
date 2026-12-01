@extends('auth.layout')
@section('auth_content')
<h2>Reset password</h2>
<form method="POST" action="{{ route('password.update') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<label for="email" class="form-label">Email</label><input id="email" class="form-control mb-3" type="email" name="email" value="{{ old('email',request('email')) }}" required>
<label for="password" class="form-label">New password</label><input id="password" class="form-control mb-3" type="password" name="password" minlength="12" maxlength="72" required>
<label for="password_confirmation" class="form-label">Confirm password</label><input id="password_confirmation" class="form-control mb-3" type="password" name="password_confirmation" minlength="12" maxlength="72" required>
<button class="btn btn-primary">Reset password</button></form>
@endsection
