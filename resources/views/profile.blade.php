@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Profile</h1>
    <div class="bg-white shadow rounded p-6">
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <!-- Add more user info as needed -->
        <a href="{{ route('wallet') }}">
            <button type="button" class="btn btn-success mt-4">Wallet</button>
        </a>
    </div>
</div>
@endsection
