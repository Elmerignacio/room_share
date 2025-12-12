<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Registration</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-4xl font-bold text-gray-800 mb-3">Tenant Registration</h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Join our platform and start finding your perfect apartment. Please provide all required information to create your account.</p>
            </div>
            
            <!-- Success Message -->
            @if(session('registration_success'))

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        alert("{{ session('success_message') }}");
                        // Redirect to login page after showing the alert
                        setTimeout(function() {
                            window.location.href = "{{ route('login') }}";
                        }, 1000);
                    });
                </script>
            @endif
            
            <!-- Registration Form -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
                
                <form class="p-8" enctype="multipart/form-data" method="POST" action="{{ route('tenant.register.store') }}" id="tenantRegistrationForm">
                    @csrf
                    <input type="hidden" name="role" value="client">
                    
                    <!-- Personal Information -->
                    <div class="mb-10">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Personal Information</h2>
                                <p class="text-gray-600">Please provide your basic information to create an account.</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="full_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Enter your full name" required>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="you@example.com" required>
                                <!-- Email validation message container -->
                                <div id="email-validation-message" class="mt-1 text-sm"></div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Phone Number <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone_number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="0912 345 6789" required>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Password <span class="text-red-500">*</span></label>
                                <input type="password" id="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Create a strong password" required>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Confirm Password <span class="text-red-500">*</span></label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Confirm your password" required>
                                <!-- Password confirmation message -->
                                <div id="password-confirmation-message" class="mt-1 text-sm"></div>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Upload Valid ID (Optional)</label>
                                <div class="flex items-center">
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="valid-id">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <p class="text-gray-600">Drag & drop your valid ID here or <span class="text-blue-500">browse files</span></p>
                                        <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                                        <input type="file" id="valid-id" name="valid_id_document" class="hidden" accept="image/*,application/pdf">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-between mt-8">
                        <a href="{{ route('login') }}" class="bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-lg hover:bg-gray-400 transition duration-300">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Login
                        </a>
                        <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 text-white font-bold py-3 px-8 rounded-lg hover:from-green-600 hover:to-green-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                            <i class="fas fa-user-plus mr-2"></i> Create Account
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Footer -->
            <div class="text-center mt-8 text-gray-600">
                <p>Already have an account? <a href="{{ route('login') }}" class="text-blue-500 hover:underline font-medium">Sign in</a></p>
            </div>
        </div>
    </div>
    
    <script>
        // Set up file upload areas
        document.addEventListener('DOMContentLoaded', function() {
            setupFileUploadAreas();
            
            // Add email validation
            const emailInput = document.getElementById('email');
            const emailValidationMessage = document.getElementById('email-validation-message');
            
            emailInput.addEventListener('blur', function() {
                const email = this.value;
                if (email) {
                    // Simple email format validation
                    if (!validateEmailFormat(email)) {
                        emailValidationMessage.textContent = 'Please enter a valid email address.';
                        emailValidationMessage.className = 'mt-1 text-sm text-red-500';
                        this.classList.add('border-red-500');
                    } else {
                        // Check if email already exists
                        checkEmailExists(email);
                    }
                }
            });
            
            // Add password confirmation validation
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const passwordConfirmationMessage = document.getElementById('password-confirmation-message');
            
            passwordConfirmationInput.addEventListener('input', function() {
                validatePasswordConfirmation();
            });
            
            passwordInput.addEventListener('input', function() {
                validatePasswordConfirmation();
            });
        });
        
        // Function to check if email already exists
        function checkEmailExists(email) {
            const emailValidationMessage = document.getElementById('email-validation-message');
            const emailInput = document.getElementById('email');
            
            // Clear previous validation
            emailValidationMessage.textContent = '';
            emailInput.classList.remove('border-red-500', 'border-green-500');
            
            // If email is empty, don't validate
            if (!email) {
                return true;
            }
            
            // Make AJAX request to check if email exists
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/check-email', true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.exists) {
                                emailValidationMessage.textContent = 'This email address is already registered. Please use a different email or login.';
                                emailValidationMessage.className = 'mt-1 text-sm text-red-500';
                                emailInput.classList.add('border-red-500');
                                emailInput.classList.remove('border-green-500');
                            } else {
                                emailValidationMessage.textContent = 'Email address is available.';
                                emailValidationMessage.className = 'mt-1 text-sm text-green-500';
                                emailInput.classList.remove('border-red-500');
                                emailInput.classList.add('border-green-500');
                            }
                        } catch (e) {
                            // In case of parsing error, show a generic message
                            emailValidationMessage.textContent = 'Unable to verify email address. Please try again.';
                            emailValidationMessage.className = 'mt-1 text-sm text-yellow-500';
                        }
                    } else {
                        // In case of error, show a generic message
                        emailValidationMessage.textContent = 'Unable to verify email address. Please try again.';
                        emailValidationMessage.className = 'mt-1 text-sm text-yellow-500';
                    }
                }
            };
            
            xhr.send(JSON.stringify({ email: email }));
            
            // Return true for now, actual validation will happen asynchronously
            return true;
        }
        
        // Function to validate password confirmation
        function validatePasswordConfirmation() {
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const passwordConfirmationMessage = document.getElementById('password-confirmation-message');
            
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmationInput.value;
            
            console.log('Password validation - Password:', password, 'Confirm:', confirmPassword);
            
            // Reset classes
            passwordConfirmationInput.classList.remove('border-red-500', 'border-green-500');
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    passwordConfirmationMessage.textContent = 'Passwords match.';
                    passwordConfirmationMessage.className = 'mt-1 text-sm text-green-500';
                    passwordConfirmationInput.classList.add('border-green-500');
                    console.log('Passwords match');
                    return true;
                } else {
                    passwordConfirmationMessage.textContent = 'Passwords do not match.';
                    passwordConfirmationMessage.className = 'mt-1 text-sm text-red-500';
                    passwordConfirmationInput.classList.add('border-red-500');
                    console.log('Passwords do not match');
                    return false;
                }
            } else if (password.length > 0) {
                // If password is entered but confirmation is empty
                passwordConfirmationMessage.textContent = 'Please confirm your password.';
                passwordConfirmationMessage.className = 'mt-1 text-sm text-red-500';
                passwordConfirmationInput.classList.add('border-red-500');
                console.log('Password entered but confirmation is empty');
                return false;
            } else {
                // Both fields are empty
                passwordConfirmationMessage.textContent = '';
                console.log('Both password fields are empty');
                return true;
            }
        }
        
        // Form submission validation
        document.getElementById('tenantRegistrationForm').addEventListener('submit', function(e) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            
            // Validate all fields
            const isEmailFormatValid = validateEmailFormat(emailInput.value);
            const isPasswordValid = validatePasswordConfirmation();
            
            // Check if required fields are filled
            const isEmailFilled = emailInput.value.trim() !== '';
            const isPasswordFilled = passwordInput.value.trim() !== '';
            const isPasswordConfirmationFilled = passwordConfirmationInput.value.trim() !== '';
            
            // If any required field is empty, prevent submission
            if (!isEmailFilled || !isPasswordFilled || !isPasswordConfirmationFilled) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            // If email format is invalid, prevent submission
            if (!isEmailFormatValid) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return false;
            }
            
            // If password confirmation is invalid, prevent submission
            if (!isPasswordValid) {
                e.preventDefault();
                alert('Passwords do not match.');
                return false;
            }
        });
        
        // Function to validate email format
        function validateEmailFormat(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Set up file upload areas
        function setupFileUploadAreas() {
            // Get all file upload areas
            const fileUploadAreas = document.querySelectorAll('.file-upload-area');
            
            fileUploadAreas.forEach(area => {
                const targetId = area.getAttribute('data-target');
                const fileInput = document.getElementById(targetId);
                
                // Click on the area triggers the file input
                area.addEventListener('click', () => {
                    fileInput.click();
                });
                
                // Handle file selection
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const fileName = this.files[0].name;
                        const fileSize = (this.files[0].size / (1024 * 1024)).toFixed(2); // in MB
                        
                        // Create a new div to display file info without replacing the input
                        let fileInfo = document.createElement('div');
                        fileInfo.className = 'file-info';
                        fileInfo.innerHTML = '<i class="fas fa-file-alt text-3xl text-blue-500 mb-2"></i>' +
                            '<p class="text-gray-700 font-medium">' + fileName + '</p>' +
                            '<p class="text-sm text-gray-500 mt-1">' + fileSize + ' MB</p>' +
                            '<p class="text-blue-500 text-sm mt-2">Click to change file</p>';
                        
                        // Remove any existing file info
                        const existingFileInfo = area.querySelector('.file-info');
                        if (existingFileInfo) {
                            area.removeChild(existingFileInfo);
                        }
                        
                        // Add the new file info
                        area.insertBefore(fileInfo, fileInput);
                    }
                });
                
                // Handle drag and drop
                area.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    area.classList.add('border-blue-500', 'bg-blue-50');
                });
                
                area.addEventListener('dragleave', () => {
                    area.classList.remove('border-blue-500', 'bg-blue-50');
                });
                
                area.addEventListener('drop', (e) => {
                    e.preventDefault();
                    area.classList.remove('border-blue-500', 'bg-blue-50');
                    
                    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                        fileInput.files = e.dataTransfer.files;
                        
                        const fileName = e.dataTransfer.files[0].name;
                        const fileSize = (e.dataTransfer.files[0].size / (1024 * 1024)).toFixed(2); // in MB
                        
                        // Create a new div to display file info without replacing the input
                        let fileInfo = document.createElement('div');
                        fileInfo.className = 'file-info';
                        fileInfo.innerHTML = '<i class="fas fa-file-alt text-3xl text-blue-500 mb-2"></i>' +
                            '<p class="text-gray-700 font-medium">' + fileName + '</p>' +
                            '<p class="text-sm text-gray-500 mt-1">' + fileSize + ' MB</p>' +
                            '<p class="text-blue-500 text-sm mt-2">Click to change file</p>';
                        
                        // Remove any existing file info
                        const existingFileInfo = area.querySelector('.file-info');
                        if (existingFileInfo) {
                            area.removeChild(existingFileInfo);
                        }
                        
                        // Add the new file info
                        area.insertBefore(fileInfo, fileInput);
                    }
                });
            });
        }
    </script>
</body>
</html>