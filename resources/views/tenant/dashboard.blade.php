@extends('layouts.app')

@section('content')
    <div class="text-center">
        <h2 class="text-2xl font-bold mb-4">Dashboard</h2>
        <p class="mb-4 text-gray-600">You are logged in as <strong>{{ Auth::user()->name }}</strong></p>
        <p class="mb-6 text-sm text-gray-500">Tenant: {{ tenant('id') }}</p>

        <form method="POST" action="{{ route('tenant.logout') }}">
            @csrf
            <button type="submit" class="btn-primary bg-red-600 hover:bg-red-700">
                Log Out
            </button>
        </form>
    </div>
@endsection