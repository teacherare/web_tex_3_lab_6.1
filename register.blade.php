@extends('auth.layout')

@section('auth_content')

<h2 class="mb-4">Register</h2>

<form id="registerForm"
      method="POST"
      action="{{ route('register.store') }}">

    @csrf

    <label class="form-label">First name</label>
    <input type="text" name="name"
           class="form-control mb-3"
           value="{{ old('name') }}"
           maxlength="100" required>

    <label class="form-label">Last name</label>
    <input type="text" name="surname"
           class="form-control mb-3"
           value="{{ old('surname') }}"
           maxlength="100" required>

    <label class="form-label">Username</label>
    <input type="text" name="username"
           class="form-control mb-3"
           value="{{ old('username') }}"
           minlength="4" maxlength="50"
           pattern="[a-zA-Z0-9_\-]+"
           autocomplete="username" required>

    <label class="form-label">Email</label>
    <input type="email" name="email"
           class="form-control mb-3"
           value="{{ old('email') }}"
           maxlength="255"
           autocomplete="email" required>

    <label class="form-label">Password</label>
    <input type="password" name="password"
           class="form-control mb-3"
           minlength="12" maxlength="72"
           autocomplete="new-password" required>

    <label class="form-label">Confirm password</label>
    <input type="password" name="password_confirmation"
           class="form-control mb-3"
           minlength="12" maxlength="72"
           autocomplete="new-password" required>

    <details class="mb-3">
        <summary>Terms of use</summary>

        <p class="small mt-2">
            By registering, you agree to provide
            accurate information, use this website
            responsibly and allow your registration
            data to be processed for account
            management.
        </p>
    </details>

    <div class="form-check mb-3">
        <input type="checkbox"
               name="terms"
               value="1"
               id="terms"
               class="form-check-input"
               @checked(old('terms'))
               required>

        <label for="terms" class="form-check-label">
            I agree to the terms of use.
        </label>
    </div>

    <button type="submit"
            id="registerButton"
            class="btn btn-primary"
            disabled>
        Register
    </button>

    <a href="{{ route('stud') }}"
       class="btn btn-secondary">
        Back
    </a>

</form>

<script>
    const form = document.getElementById('registerForm');
    const button = document.getElementById('registerButton');

    function checkForm() {
        const passwordsMatch =
            form.elements.password.value ===
            form.elements.password_confirmation.value;

        button.disabled =
            !form.checkValidity() || !passwordsMatch;
    }

    form.addEventListener('input', checkForm);
    form.addEventListener('change', checkForm);

    checkForm();
</script>

@endsection