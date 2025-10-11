<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="w-full max-w-sm bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center mb-6">Login</h2>
        
        <!-- Display Error Messages -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Display Success Messages -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Display Error Messages -->
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        
        <!-- Email/Password Form -->
        <form action="{{ url('/login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" id="email" placeholder="you@example.com" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <button type="submit"
                    class="w-full bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-600 transition duration-300">
                    Login
                </button>
            </div>
        </form>

        <!-- OR Separator -->
        <div class="flex items-center justify-center mt-4 mb-4">
            <span class="border-b w-1/4 border-gray-300"></span>
            <span class="px-2 text-gray-500 text-sm">OR</span>
            <span class="border-b w-1/4 border-gray-300"></span>
        </div>

        <!-- Google Login -->
        <div class="flex justify-center">
            <a href="{{ route('auth.google') }}" 
                class="flex items-center justify-center w-12 h-12 rounded-full border border-gray-300 hover:bg-gray-100 transition duration-300">
                <!-- Google SVG Icon -->
                <svg class="w-6 h-6" viewBox="0 0 533.5 544.3">
                    <path fill="#4285F4" d="M533.5 278.4c0-17.7-1.6-35-4.7-51.7H272v97.9h146.9c-6.3 34.1-25.3 63-53.8 82.3v68.3h87c50.9-46.9 80.4-116 80.4-196.8z"/>
                    <path fill="#34A853" d="M272 544.3c72.4 0 133-23.9 177-64.8l-87-68.3c-24.2 16.3-55.4 25.8-90 25.8-69 0-127.4-46.6-148.4-109.2H34v68.6c44.1 87 133.2 148 238 148z"/>
                    <path fill="#FBBC05" d="M123.6 327.8c-10.7-31.5-10.7-65.7 0-97.2V161H34c-42 82-42 180 0 262l89.6-95.2z"/>
                    <path fill="#EA4335" d="M272 107.3c37.1-.6 72.7 13.6 99.7 39.7l74.7-74.7C404.7 24 344 0 272 0 167.2 0 78.1 61 34 148l89.6 68.1c21-62.6 79.4-109.2 148.4-108.8z"/>
                </svg>
            </a>
        </div>

        <!-- Signup Link -->
        <p class="text-sm text-center text-gray-500 mt-3">
            Don't have an account? 
            <a href="/register" class="text-blue-500 hover:underline">Sign up</a>
        </p>

    </div>

</body>
</html>