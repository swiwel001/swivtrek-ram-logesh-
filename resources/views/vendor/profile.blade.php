@extends('layouts.app')
@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Vendor Profile</h1>
    <div class="bg-white shadow rounded p-6 mb-4">
        <p><strong>Name:</strong> {{ $vendor->name }}</p>
        <p><strong>Email:</strong> {{ $vendor->email }}</p>
        <a href="{{ route('vendor.wallet') }}" class="btn btn-success mt-3">Wallet</a>
        <a href="{{ route('courses.upload') }}" class="btn btn-primary mt-3 ms-2">Course Upload</a>
    </div>
    <h2 class="text-xl font-semibold mb-2">Uploaded Videos</h2>
    <div class="bg-white shadow rounded p-4">
        @forelse($videos as $video)
            <div class="mb-3 border-bottom pb-2">
                <p><strong>Title:</strong> {{ $video->title }}</p>
                <p><strong>Price:</strong> ₹{{ $video->price }}</p>
                <p><strong>Purchases:</strong> {{ $video->purchases_count ?? 0 }}</p>
            </div>
        @empty
            <p>No videos uploaded yet.</p>
        @endforelse
    </div>
</div>
@endsection
