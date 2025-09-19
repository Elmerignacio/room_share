<x-layout />
<x-admin.sidebar />

<main class="flex-1 p-6 overflow-y-auto">
    <x-header />

    <div class="mt-6">
        <h1 class="text-2xl font-bold">Account Settings</h1>
        <p class="text-gray-500">Manage your profile information and security settings</p>
    </div>

    <div class="mt-8 bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Profile Information</h2>
        </div>
        
        <div class="p-6 space-y-8">
            <!-- Profile Photo -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Profile Photo</h3>
                <div class="flex items-start gap-6">
                    <div class="flex-shrink-0">
                        @if(isset($user['avatar']) && $user['avatar'])
                            <img src="{{ asset($user['avatar']) }}" alt="Profile Photo" class="w-24 h-24 rounded-xl object-cover">
                        @else
                            <div class="bg-gray-200 border-2 border-dashed rounded-xl w-24 h-24 flex items-center justify-center text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="text-sm text-gray-500">Upload a new profile photo</p>
                        <div class="mt-2">
                            <button type="button" id="changePhotoBtn" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                Change Photo
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Information Form -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                <form id="profileForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                            <input type="text" id="firstName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" 
                                   value="{{ explode(' ', $user['name'])[0] ?? '' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                            <input type="text" id="lastName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" 
                                   value="{{ explode(' ', $user['name'])[1] ?? '' }}">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" id="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" 
                                   value="{{ $user['email'] }}" readonly>
                            <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" id="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" 
                                   value="{{ $user['contact_number'] ?? '' }}">
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                <form id="passwordForm" class="space-y-4 max-w-md">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                        <input type="password" id="currentPassword" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <input type="password" id="newPassword" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Must be at least 8 characters long</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                        <input type="password" id="confirmPassword" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<!-- Hidden file input for avatar upload -->
<input type="file" id="avatarInput" class="hidden" accept="image/*">

<script>
// Pass user data to JavaScript
window.userData = {
    firstName: "{{ explode(' ', $user['name'])[0] ?? '' }}",
    lastName: "{{ explode(' ', $user['name'])[1] ?? '' }}",
    email: "{{ $user['email'] }}",
    phone: "{{ $user['contact_number'] ?? '' }}",
    avatar: "{{ $user['avatar'] ?? '' }}"
};

document.addEventListener('DOMContentLoaded', function() {
    // Handle change photo button
    document.getElementById('changePhotoBtn').addEventListener('click', function() {
        document.getElementById('avatarInput').click();
    });
    
    // Handle avatar file selection
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Create FormData object
            const formData = new FormData();
            formData.append('avatar', file);
            formData.append('firstName', document.getElementById('firstName').value);
            formData.append('lastName', document.getElementById('lastName').value);
            formData.append('phone', document.getElementById('phone').value);
            
            // Send data to server
            fetch('{{ route("admin.userdetails.update") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update avatar image on page
                    if (data.user.avatar) {
                        document.querySelector('.flex-shrink-0 img')?.remove();
                        const avatarContainer = document.querySelector('.flex-shrink-0');
                        if (avatarContainer) {
                            avatarContainer.innerHTML = `<img src="${data.user.avatar}" alt="Profile Photo" class="w-24 h-24 rounded-xl object-cover">`;
                        }
                    }
                    
                    // Show success message
                    alert(data.message);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating your profile. Please try again.');
            });
        }
    });
    
    // Handle profile form submission
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = {
            firstName: document.getElementById('firstName').value,
            lastName: document.getElementById('lastName').value,
            phone: document.getElementById('phone').value
        };
        
        // Send data to server
        fetch('{{ route("admin.userdetails.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update session data
                window.userData.firstName = formData.firstName;
                window.userData.lastName = formData.lastName;
                window.userData.phone = formData.phone;
                
                // Show success message
                alert(data.message);
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating your profile. Please try again.');
        });
    });
    
    // Handle password form submission
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = {
            current_password: document.getElementById('currentPassword').value,
            new_password: document.getElementById('newPassword').value,
            new_password_confirmation: document.getElementById('confirmPassword').value
        };
        
        // Validate passwords match
        if (formData.new_password !== formData.new_password_confirmation) {
            alert('New passwords do not match!');
            return;
        }
        
        // Send data to server
        fetch('{{ route("admin.change.password") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear password fields
                document.getElementById('currentPassword').value = '';
                document.getElementById('newPassword').value = '';
                document.getElementById('confirmPassword').value = '';
                
                // Show success message
                alert(data.message);
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while changing your password. Please try again.');
        });
    });
});
</script>