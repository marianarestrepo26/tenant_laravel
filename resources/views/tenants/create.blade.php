@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold text-center mb-6">Create Tenant</h2>

    <form method="POST" action="{{ route('tenants.store') }}">
        @csrf

        <!-- Domain ID -->
        <div class="form-group">
            <label for="id" class="block font-medium text-sm text-gray-700">Domain ID (Subdomain)</label>
            <input id="id" class="input-field" type="text" name="id" value="{{ old('id') }}" required autofocus
                autocomplete="off" placeholder="e.g. apple">
            <span class="text-sm text-gray-500">Will be created as
                {id}.{{ config('tenancy.central_domains')[1] ?? 'localhost' }}</span>
        </div>

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="block font-medium text-sm text-gray-700">Company Name</label>
            <input id="name" class="input-field" type="text" name="name" value="{{ old('name') }}" required
                autocomplete="name" placeholder="e.g. Apple Inc.">
        </div>

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="block font-medium text-sm text-gray-700">Admin Email</label>
            <input id="email" class="input-field" type="email" name="email" value="{{ old('email') }}" required
                autocomplete="username" placeholder="admin@example.com">
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
            <input id="password" class="input-field" type="password" name="password" required autocomplete="new-password">
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirm Password</label>
            <input id="password_confirmation" class="input-field" type="password" name="password_confirmation" required
                autocomplete="new-password">
        </div>

        <div class="flex items-center justify-center mt-4">
            <button type="submit" class="btn-primary">
                Create Tenant
            </button>
        </div>
    </form>
@endsection