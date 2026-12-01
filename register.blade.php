@extends('auth.layout')
@section('auth_content')
<h2>Register</h2>
<form method="POST" action="{{ route('register.store') }}" id="register-form">
    @csrf
    <label class="form-label" for="name">First name</label>
    <input id="name" name="name" class="form-control mb-2" value="{{ old('name') }}" maxlength="100" required>
    <label class="form-label" for="surname">Last name</label>
    <input id="surname" name="surname" class="form-control mb-2" value="{{ old('surname') }}" maxlength="100" required>
    <label class="form-label" for="username">Username</label>
    <input id="username" name="username" class="form-control mb-2" value="{{ old('username') }}" minlength="4" maxlength="50" pattern="[A-Za-z0-9_\-]+" autocomplete="username" required>
    <label class="form-label" for="email">Email</label>
    <input id="email" name="email" type="email" class="form-control mb-2" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
    <label class="form-label" for="password">Password (at least 12 characters)</label>
    <input id="password" name="password" type="password" class="form-control mb-2" minlength="12" maxlength="72" autocomplete="new-password" required>
    <label class="form-label" for="password_confirmation">Confirm password</label>
    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control mb-3" minlength="12" maxlength="72" autocomplete="new-password" required>
    <div class="form-check mb-3">
      <input id="terms" name="terms" type="checkbox" value="1" class="form-check-input" required @checked(old('terms'))>
      <label class="form-check-label" for="terms">I agree to the <a href="{{ route('terms') }}" target="_blank" rel="noopener">terms of use</a>.</label>
    </div>
    <button type="submit" id="register-button" class="btn btn-primary" disabled>Register</button>
    <noscript>JavaScript is required to activate this button.</noscript>
</form>
<p class="mt-3 mb-0"><a href="{{ route('login') }}">Already registered? Sign in</a></p>
<script>
const form = document.getElementById('register-form');
const button = document.getElementById('register-button');
function updateButton() {
    const password = form.elements.password.value;
    const confirmation = form.elements.password_confirmation;
    confirmation.setCustomValidity(password === confirmation.value ? '' : 'Passwords do not match');
    button.disabled = !form.checkValidity();
}
form.addEventListener('input', updateButton);
form.addEventListener('change', updateButton);
updateButton();
</script>
@endsection
