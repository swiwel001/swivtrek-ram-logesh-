@extends('layouts.app')
@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Vendor Wallet</h1>
    <div class="bg-white shadow rounded p-6">
        <p><strong>Current Balance:</strong> ₹{{ $vendor->wallet_balance ?? 0 }}</p>
        <form action="{{ route('vendor.wallet.withdraw') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-danger">Withdraw</button>
        </form>
    </div>
</div>
@endsection
