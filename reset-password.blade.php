@extends('auth.layout')

@section('auth_content')

<h2 class="mb-4">Reset password</h2>

<form method="POST"
      action="{{ route('password.update') }}">

    @csrf

    <input type="hidden" name="token"
           value="{{ $token }}">

    <label for="email" class="form-label">
        Email
    </label>

    <input type="email" id="email" name="email"
           class="form-control mb-3"
           value="{{ old('email', $email) }}"
           required>

    <label for="password" class="form-label">
        New password
    </label>

    <input type="password" id="password" name="password"
           class="form-control mb-3"
           minlength="12" maxlength="72"
           autocomplete="new-password" required>

    <label for="password_confirmation" class="form-label">
        Confirm password
    </label>

    <input type="password"
           id="password_confirmation"
           name="password_confirmation"
           class="form-control mb-3"
           minlength="12" maxlength="72"
           autocomplete="new-password" required>

    <button type="submit" class="btn btn-primary">
        Reset password
    </button>

</form>

@endsection