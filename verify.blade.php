@extends('auth.layout')

@section('auth_content')

<h2>Verify your email</h2>

<div class="alert alert-success">
    Your account has been created successfully.
</div>

<p>
    Your email address:
    <strong>{{ $user->email }}</strong>
</p>

<p>
    Your email address has not been verified yet.
</p>

<a href="{{ route('stud') }}"
   class="btn btn-secondary">
    Back to Students
</a>

@endsection