<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to the Secure Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center p-6">

    <div class="w-full max-w-xl text-center">
        <h1 class="text-6xl font-extrabold text-indigo-700">Catacutan Blog App</h1>
        <p class="mt-4 text-xl text-gray-600">
            Authentication and CRUD functionality integrated.
        </p>

        <div class="mt-10 flex justify-center space-x-4">
            @guest
                <a href="{{ route('login') }}" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl shadow-lg hover:bg-indigo-700 transition duration-300 transform hover:scale-105">
                    Login
                </a>
                <a href="{{ route('register') }}" class="px-6 py-3 border border-indigo-600 text-indigo-600 font-semibold rounded-xl shadow-lg hover:bg-indigo-50 transition duration-300 transform hover:scale-105">
                    Register
                </a>
            @else
                <a href="{{ route('posts.index') }}" class="px-6 py-3 bg-green-600 text-white font-semibold rounded-xl shadow-lg hover:bg-green-700 transition duration-300 transform hover:scale-105">
                    Go to Your Posts
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-xl shadow-lg hover:bg-gray-100 transition duration-300 transform hover:scale-105">
                        Logout
                    </button>
                </form>
            @endguest
        </div>

        <p class="mt-12 text-sm text-gray-500">
            Your project is ready! Please log in to view and manage your content.
        </p>
    </div>

</body>
</html>