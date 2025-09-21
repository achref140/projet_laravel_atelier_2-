@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Access Denied</h1>
        <p class="text-lg text-red-600">
            Sorry, you must be over 18 years old to access this service.
        </p>
        <a href="{{ url('/') }}" class="text-blue-600 hover:underline">Return to Home</a>
    </div>
@endsection