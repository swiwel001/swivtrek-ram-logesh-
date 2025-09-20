@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="alert alert-danger">
        <h4>⚠️ Meeting Could Not Be Started</h4>
        <p>We encountered an issue while trying to create your Google Meet session.</p>
        <a href="{{ url()->previous() }}" class="btn btn-primary">Go Back</a>
        <a href="/" class="btn btn-secondary">Home</a>
    </div>
</div>
@endsection