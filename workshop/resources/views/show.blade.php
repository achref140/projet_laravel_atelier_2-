@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Advisor Recommendation</h1>
        @if($age > 18)
            <p class="text-lg">
                Hello! You are {{ $age }} years old.
                @if($interet)
                    Based on your interest in <strong>{{ $interet }}</strong>, we recommend exploring resources and courses related to {{ $interet }} to enhance your skills!
                @else
                    Since you didn't specify an interest, we suggest exploring various fields to find your passion!
                @endif
            </p>
        @endif
    </div>
@endsection