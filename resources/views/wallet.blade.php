@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Wallet</h1>
    <div class="bg-white shadow rounded p-6">
        <p><strong>Current Balance:</strong> ₹{{ $user->wallet_balance ?? 0 }}</p>
        <form method="POST" action="{{ route('wallet.add') }}">
            @csrf
            <label for="amount">Add Money:</label>
            <input type="number" name="amount" id="amount" min="1" required>
            <button type="submit" class="btn btn-primary">Add</button>
        </form>
    </div>
</div>
@endsection
