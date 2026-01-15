@extends('layouts.app')

@section('content')
    <div class="mb-4 text-center">
        <h2 class="text-2xl font-bold">Sign In</h2>
        <p class="text-gray-600">Welcome to {{ tenant('id') }}</p>
    </div>

    <form method="POST" action="{{ route('tenant.login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
            <input id="email" class="input-field" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username">
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
            <input id="password" class="input-field" type="password" name="password" required
                autocomplete="current-password">
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" class="btn-primary w-full justify-center">
                Log in
            </button>
        </div>
    </form>
@endsection