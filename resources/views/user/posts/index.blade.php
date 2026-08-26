@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800">All Posts</h1>
            <a 
                href="{{ route('user.posts.create') }}" 
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300"
            >
                + Create New Post
            </a>
        </div>

        <!-- Posts List -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <ul class="divide-y divide-gray-200">
                @foreach ($posts as $post)
                    <li class="p-4 flex items-center justify-between">
                        <div>
                            <a 
                                href="{{ route('user.posts.show', $post->id) }}" 
                                class="text-lg font-semibold text-blue-600 hover:underline"
                            >
                                {{ $post->title }}
                            </a>
                        </div>
                        <div class="flex items-center space-x-3">
                            <a 
                                href="{{ route('user.posts.edit', $post->id) }}" 
                                class="text-sm px-3 py-1 bg-yellow-500 text-black rounded hover:bg-yellow-600 transition duration-300"
                            >
                                Edit
                            </a>

                            <form action="{{ route('user.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit"
                                    class="text-sm px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition duration-300"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
