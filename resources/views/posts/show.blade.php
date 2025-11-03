<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .post-content { white-space: pre-wrap; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center">
            <a href="{{ route('posts.index') }}" class="text-xl font-bold text-indigo-600 hover:text-indigo-800 transition duration-150">← Back to My Posts</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-8 md:p-10 rounded-xl shadow-2xl">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">{{ $post->title }}</h1>

            <div class="flex items-center justify-between text-sm text-gray-500 border-b pb-4 mb-6">
                @auth
                    <p>Authored by: <span class="font-medium text-indigo-600">{{ Auth::user()->name }}</span></p>
                @endauth
                <p>Published: <span class="font-medium text-gray-700">{{ $post->created_at->format('F d, Y') }}</span></p>
            </div>

            <div class="post-content text-gray-700 leading-relaxed text-lg">
                {{ $post->body }}
            </div>

            <hr class="mt-8 mb-6 border-gray-200">

            <div class="flex justify-end">
                <a href="{{ route('posts.edit', $post) }}" class="px-5 py-2 text-base font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md">
                    Edit This Post
                </a>
            </div>
        </div>
    </div>
</body>
</html>