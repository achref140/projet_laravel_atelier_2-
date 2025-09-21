@extends('layouts.app')

@section('title', 'Articles List')
@section('content')
    <div class="container mx-auto p-4">
        <!-- Alert Messages -->
        <x-alert type="success">Articles loaded successfully!</x-alert>
        <x-alert type="error">Some articles could not be loaded.</x-alert>
        <x-alert type="info">Check out our latest articles below.</x-alert>

        <!-- Articles -->
        <h1 class="text-2xl font-bold mb-4">Articles</h1>
        @foreach($articles as $article)
            <x-article-card :title="$article['title']" :author="$article['author']">
                {{ $article['content'] }}
            </x-article-card>
        @endforeach
    </div>
@endsection