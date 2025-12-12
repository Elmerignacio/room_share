<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto">
            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-4xl font-bold text-gray-800 mb-3">Welcome Back</h1>
                <p class="text-lg text-gray-600">Sign in to your account</p>
            </div>
            
            <!-- Login Form -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
                
                <form class="p-8" method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-6">
                        <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="email" name="email" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="you@example.com" required>
                        </div>
                    </div>
                    
                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Enter your password" required>
                        </div>
                    </div>
                    
                    <!-- Remember Me & Forgot Password -->
                    <div class="flex justify-between items-center mb-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="remember" class="rounded text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Remember me</span>
                        </label>
                        <a href="#" class="text-blue-500 hover:underline">Forgot password?</a>
                    </div>
                    
                    <!-- Login Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                        Sign In
                    </button>
                    
                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="mt-6 p-4 bg-red-50 text-red-700 rounded-lg">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </form>
            </div>
            
            <!-- Sign Up Link -->
            <div class="text-center mt-8">
                <p class="text-gray-600">
                    Don't have an account? 
                    <a href="#" onclick="showRoleModal()" class="text-blue-500 hover:underline font-medium">Sign up</a>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Role Selection Modal -->
    <div id="roleModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200 max-w-md w-full mx-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Select Your Role</h3>
                    <button onclick="hideRoleModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <p class="text-gray-600 mb-6">Please select your role to continue with registration</p>
                
                <!-- Role Selection Cards -->
                <div class="space-y-4">
                    <div class="bg-blue-50 rounded-xl p-4 border border-blue-200 cursor-pointer hover:bg-blue-100 transition duration-300" onclick="selectRole('landlord')">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                <i class="fas fa-user-tie text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Landlord</h4>
                                <p class="text-sm text-gray-600">Manage your properties and tenants</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-green-50 rounded-xl p-4 border border-green-200 cursor-pointer hover:bg-green-100 transition duration-300" onclick="selectRole('client')">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-4">
                                <i class="fas fa-user text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Tenant</h4>
                                <p class="text-sm text-gray-600">Find and rent your perfect apartment</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Show role selection modal
        function showRoleModal() {
            document.getElementById('roleModal').classList.remove('hidden');
        }
        
        // Hide role selection modal
        function hideRoleModal() {
            document.getElementById('roleModal').classList.add('hidden');
        }
        
        // Select role and redirect to appropriate registration page
        function selectRole(role) {
            hideRoleModal();
            
            if (role === 'landlord') {
                window.location.href = `{{ route('landlord.register') }}`;
            } else if (role === 'client') {
                window.location.href = `{{ route('tenant.register') }}`;
            }
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('roleModal');
            if (event.target == modal) {
                modal.classList.add('hidden');
            }
        }
    </script>
</body>
</html>