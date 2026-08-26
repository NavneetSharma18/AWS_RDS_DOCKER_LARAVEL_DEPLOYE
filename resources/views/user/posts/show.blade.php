@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto p-6 bg-gray-200 shadow-lg rounded-lg
">
        <!-- Post Title -->
        <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $post->title }}</h1>

        <!-- Post Body -->
        <p class="text-gray-700 leading-relaxed mb-6">
            {{ $post->body }}
        </p>

        <!-- Back Button -->
        <a 
            href="{{ route('user.posts.index') }}" 
            class="inline-block px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-300"
        >
            ← Back to all posts
        </a>
    </div>
@endsection
