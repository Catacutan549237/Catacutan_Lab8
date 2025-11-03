<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Posts</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-xl font-bold text-indigo-600">Catacutan Blog App</a>
                </div>
                <div class="flex items-center space-x-4">
                   
                    @auth
                        <span class="text-gray-600 hidden sm:inline">Welcome, {{ Auth::user()->name }}</span>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition duration-150">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Login</a>
                        <a href="{{ route('register') }}" class="px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition duration-150">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

   
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-extrabold text-gray-900">My Blog Posts</h1>
            <a href="{{ route('posts.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-green-500 rounded-lg hover:bg-green-600 transition duration-150 shadow-md">
                + Create New Post
            </a>
        </div>

        
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if($posts->isEmpty())
            <div class="text-center py-12 bg-white rounded-xl shadow-md">
                <p class="text-xl text-gray-500 mb-2">You haven't created any posts yet.</p>
                <p class="text-sm text-gray-400">Posts from other users are not visible here.</p>
            </div>
        @else
           
            <div class="space-y-4">
                @foreach ($posts as $post)
                    <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition duration-300 flex justify-between items-start">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">{{ $post->title }}</h2>
                            <p class="mt-1 text-gray-500 text-sm line-clamp-2">{{ Str::limit($post->body, 100) }}</p>
                           
                        </div>
                        <div class="flex space-x-2 ml-4 flex-shrink-0">
                            <a href="{{ route('posts.show', $post) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View</a>
                            <a href="{{ route('posts.edit', $post) }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">Edit</a>

                            <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</body>
</html>
