@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <h3 class="text-white mb-4">Register</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <div class="mb-3">
            <label class="text-white">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="text-white">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="text-white">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="text-white">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-success w-100 mt-3">Create Account</button>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="text-white">Already have an account?</a>
        </div>
    </form>
@endsection
