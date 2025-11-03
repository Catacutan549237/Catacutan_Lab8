<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Success</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-lg">
        <div class="bg-white p-8 sm:p-10 rounded-xl shadow-2xl border-l-4 border-green-500">
           
            <div class="text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <h1 class="mt-4 text-3xl font-extrabold text-gray-900">Registration Complete!</h1>
                <p class="mt-2 text-lg text-gray-600">
                    Welcome aboard, **{{ $name }}**! Your account is ready.
                </p>
            </div>

         
            <div class="mt-8 border-t border-gray-200 pt-6">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Your Details:</h2>
                <ul class="space-y-3">
                    <li class="flex justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="font-medium text-gray-800">Name:</span>
                        <span class="text-indigo-600 font-semibold">{{ $name }}</span>
                    </li>
                    <li class="flex justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="font-medium text-gray-800">Email:</span>
                        <span class="text-indigo-600 font-semibold">{{ $email }}</span>
                    </li>
                    <li class="text-center text-sm text-gray-500 italic mt-2">
                        (Password is secured and not displayed here.)
                    </li>
                </ul>
            </div>

           
            <div class="mt-8 flex flex-col space-y-3 sm:flex-row sm:space-y-0 sm:space-x-3">
                <a href="{{ route('login') }}"
                   class="w-full sm:w-1/2 flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                    Go to Login
                </a>
                <a href="{{ route('register') }}"
                   class="w-full sm:w-1/2 flex justify-center py-3 px-4 border border-gray-300 rounded-lg shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                    Register Another Account
                </a>
            </div>
        </div>
    </div>
</body>
</html>
