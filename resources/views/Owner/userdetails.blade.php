<x-layout />
<x-Owner.sidebar />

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

            <!-- GCash Payment Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">GCash Payment Information</h3>
                <p class="text-sm text-gray-500 mb-4">Add your GCash details to receive payments from clients</p>
                <form id="gcashForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">GCash Account Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" id="gcashAccountName" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" 
                                       value="{{ $user['gcash_account_name'] ?? '' }}" placeholder="Enter your GCash account name">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">GCash Mobile Number</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-mobile-alt text-gray-400"></i>
                                </div>
                                <input type="text" id="gcashAccountNumber" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" 
                                       value="{{ $user['gcash_account_number'] ?? '' }}" placeholder="Enter your GCash mobile number">
                            </div>
                        </div>
                    </div>
                    
                    <!-- GCash QR Code Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">GCash QR Code</label>
                        <div class="flex flex-col md:flex-row items-start gap-6 p-4 bg-gray-50 rounded-xl">
                            <div class="flex-shrink-0">
                                @if(isset($user['gcash_qr_code']) && $user['gcash_qr_code'])
                                    <div class="relative group">
                                        <img src="{{ asset($user['gcash_qr_code']) }}" alt="GCash QR Code" class="w-32 h-32 rounded-xl object-cover border-2 border-gray-200">
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 rounded-xl transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                            <i class="fas fa-expand text-white text-2xl"></i>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-white border-2 border-dashed border-gray-300 rounded-xl w-32 h-32 flex items-center justify-center text-gray-400">
                                        <i class="fas fa-qrcode text-3xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 mb-3">Upload your GCash QR code image for easier payments from clients</p>
                                <div class="flex flex-wrap gap-3">
                                    <button type="button" id="changeQrBtn" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                        <i class="fas fa-upload mr-2"></i> Upload QR Code
                                    </button>
                                    @if(isset($user['gcash_qr_code']) && $user['gcash_qr_code'])
                                    <button type="button" onclick="previewQRCode('{{ asset($user['gcash_qr_code']) }}')" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                        <i class="fas fa-eye mr-2"></i> Preview
                                    </button>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 mt-3">Recommended size: 300x300 pixels. Supported formats: JPG, PNG, GIF</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-medium shadow-md transition-all">
                            <i class="fas fa-save mr-2"></i> Save GCash Details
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

<!-- Hidden file inputs for uploads -->
<input type="file" id="avatarInput" class="hidden" accept="image/*">
<input type="file" id="qrCodeInput" class="hidden" accept="image/*">

<script>
// Pass user data to JavaScript
window.userData = {
    firstName: "{{ explode(' ', $user['name'])[0] ?? '' }}",
    lastName: "{{ explode(' ', $user['name'])[1] ?? '' }}",
    email: "{{ $user['email'] }}",
    phone: "{{ $user['contact_number'] ?? '' }}",
    gcash_account_name: "{{ $user['gcash_account_name'] ?? '' }}",
    gcash_account_number: "{{ $user['gcash_account_number'] ?? '' }}",
    avatar: "{{ $user['avatar'] ?? '' }}",
    gcash_qr_code: "{{ $user['gcash_qr_code'] ?? '' }}"
};

// Function to preview QR code
function previewQRCode(qrCodeUrl) {
    // Create a modal for QR code preview
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4';
    modal.innerHTML = `
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">QR Code Preview</h3>
                <button onclick="this.closest('.fixed').remove()" class="text-gray-500 hover:text-gray-700 rounded-full p-1 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="flex justify-center">
                <img src="${qrCodeUrl}" alt="GCash QR Code" class="w-64 h-64 object-contain p-2 bg-white border border-gray-200 rounded-xl">
            </div>
            <div class="mt-4 text-center">
                <p class="text-gray-600">Scan this QR code with your GCash app to test</p>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
    
    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.remove();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Handle change photo button
    document.getElementById('changePhotoBtn').addEventListener('click', function() {
        document.getElementById('avatarInput').click();
    });
    
    // Handle change QR code button
    document.getElementById('changeQrBtn').addEventListener('click', function() {
        document.getElementById('qrCodeInput').click();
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
            formData.append('gcash_account_name', document.getElementById('gcashAccountName').value);
            formData.append('gcash_account_number', document.getElementById('gcashAccountNumber').value);
            
            // Send data to server
            fetch('{{ route("owner.userdetails.update") }}', {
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
                    
                    // Update GCash fields
                    document.getElementById('gcashAccountName').value = data.user.gcash_account_name || '';
                    document.getElementById('gcashAccountNumber').value = data.user.gcash_account_number || '';
                    
                    // Update session data
                    window.userData.gcash_account_name = data.user.gcash_account_name || '';
                    window.userData.gcash_account_number = data.user.gcash_account_number || '';
                    window.userData.gcash_qr_code = data.user.gcash_qr_code || '';
                    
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
    
    // Handle QR code file selection
    document.getElementById('qrCodeInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Create FormData object
            const formData = new FormData();
            formData.append('gcash_qr_code', file);
            formData.append('firstName', document.getElementById('firstName').value);
            formData.append('lastName', document.getElementById('lastName').value);
            formData.append('phone', document.getElementById('phone').value);
            formData.append('gcash_account_name', document.getElementById('gcashAccountName').value);
            formData.append('gcash_account_number', document.getElementById('gcashAccountNumber').value);
            
            // Send data to server
            fetch('{{ route("owner.userdetails.update") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update QR code image on page
                    if (data.user.gcash_qr_code) {
                        document.querySelectorAll('.flex-shrink-0 img')[1]?.remove();
                        const qrContainer = document.querySelectorAll('.flex-shrink-0')[1];
                        if (qrContainer) {
                            qrContainer.innerHTML = `<img src="${data.user.gcash_qr_code}" alt="GCash QR Code" class="w-32 h-32 rounded-xl object-cover">`;
                        }
                    }
                    
                    // Update GCash fields
                    document.getElementById('gcashAccountName').value = data.user.gcash_account_name || '';
                    document.getElementById('gcashAccountNumber').value = data.user.gcash_account_number || '';
                    
                    // Update session data
                    window.userData.gcash_account_name = data.user.gcash_account_name || '';
                    window.userData.gcash_account_number = data.user.gcash_account_number || '';
                    window.userData.gcash_qr_code = data.user.gcash_qr_code || '';
                    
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
        const formData = new FormData();
        formData.append('firstName', document.getElementById('firstName').value);
        formData.append('lastName', document.getElementById('lastName').value);
        formData.append('phone', document.getElementById('phone').value);
        formData.append('gcash_account_name', document.getElementById('gcashAccountName').value);
        formData.append('gcash_account_number', document.getElementById('gcashAccountNumber').value);
        
        // Send data to server
        fetch('{{ route("owner.userdetails.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update session data
                window.userData.firstName = data.user.firstName;
                window.userData.lastName = data.user.lastName;
                window.userData.phone = data.user.phone;
                window.userData.gcash_account_name = data.user.gcash_account_name || '';
                window.userData.gcash_account_number = data.user.gcash_account_number || '';
                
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
    
    // Handle GCash form submission
    document.getElementById('gcashForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData();
        formData.append('firstName', document.getElementById('firstName').value);
        formData.append('lastName', document.getElementById('lastName').value);
        formData.append('phone', document.getElementById('phone').value);
        formData.append('gcash_account_name', document.getElementById('gcashAccountName').value);
        formData.append('gcash_account_number', document.getElementById('gcashAccountNumber').value);
        
        // Send data to server
        fetch('{{ route("owner.userdetails.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update session data
                window.userData.gcash_account_name = data.user.gcash_account_name || '';
                window.userData.gcash_account_number = data.user.gcash_account_number || '';
                
                // Show success message
                alert(data.message);
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating your GCash details. Please try again.');
        });
    });
    
    // Handle password form submission
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const currentPassword = document.getElementById('currentPassword').value;
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        // Validate passwords
        if (newPassword !== confirmPassword) {
            alert('New passwords do not match!');
            return;
        }
        
        if (newPassword.length < 8) {
            alert('Password must be at least 8 characters long!');
            return;
        }
        
        // Send data to server
        fetch('{{ route("owner.change.password") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                current_password: currentPassword,
                new_password: newPassword,
                new_password_confirmation: confirmPassword
            })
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