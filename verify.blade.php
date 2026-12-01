@extends('auth.layout')
@section('auth_content')
<h2>Verify email</h2><p>Enter the six-digit verification code sent to your email.</p>
<form method="POST" action="{{ route('verification.verify') }}">
    @csrf
    <label for="code" class="form-label">Verification code</label>
    <input id="code" name="code" class="form-control mb-3" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required>
    <button class="btn btn-primary">Verify</button>
</form>
<form method="POST" action="{{ route('verification.resend') }}" class="mt-3">@csrf<button class="btn btn-outline-secondary">Resend code</button></form>
<a class="d-block mt-3" href="{{ route('login') }}">Return to sign in</a>
@endsection
