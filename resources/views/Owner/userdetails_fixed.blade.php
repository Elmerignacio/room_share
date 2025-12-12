<x-layout />
<x-Owner.sidebar />

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white">
    <x-header :user-data="$user" />

    <div class="mt-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
            Account Settings
        </h1>
        <p class="text-gray-400 mt-2">Manage your profile information and GCash payment details</p>
    </div>

    <div class="mt-8 bg-gradient-to-br from-gray-800/50 to-gray-800/30 rounded-2xl shadow-xl overflow-hidden border border-cyan-500/20 backdrop-blur-sm hover:shadow-[0_0_20px_5px_rgba(56,189,248,0.1)] transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-700">
            <h2 class="text-xl font-semibold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                Profile Information
            </h2>
        </div>
        
        <div class="p-6 space-y-8">
            <!-- Profile Photo -->
            <div>
                <h3 class="text-lg font-medium text-gray-200 mb-4">Profile Photo</h3>
                <div class="flex items-start gap-6">
                    <div class="flex-shrink-0">
                        @if(isset($user['avatar']) && $user['avatar'])
                            <img src="{{ asset($user['avatar']) }}" alt="Profile Photo" class="w-24 h-24 rounded-xl object-cover border-2 border-cyan-500/50 shadow-[0_0_15px_2px_rgba(56,189,248,0.3)]">
                        @else
                            <div class="bg-gradient-to-br from-gray-700 to-gray-800 border-2 border-dashed border-gray-600 rounded-xl w-24 h-24 flex items-center justify-center text-gray-400 shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="text-sm text-gray-400">Upload a new profile photo</p>
                        <div class="mt-2">
                            <button type="button" id="changePhotoBtn" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 focus:outline-none transition-all duration-300 shadow-lg hover:shadow-cyan-500/20">
                                Change Photo
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Information Form -->
            <div>
                <h3 class="text-lg font-medium text-gray-200 mb-4">Personal Information</h3>
                <form id="profileForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">First Name</label>
                            <input type="text" id="firstName" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                   value="{{ explode(' ', $user['name'])[0] ?? '' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Last Name</label>
                            <input type="text" id="lastName" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                   value="{{ explode(' ', $user['name'])[1] ?? '' }}">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Email Address</label>
                            <input type="email" id="email" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                   value="{{ $user['email'] }}" readonly>
                            <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Phone Number</label>
                            <input type="tel" id="phone" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                   value="{{ $user['contact_number'] ?? '' }}">
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-cyan-500/20">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- GCash Payment Details -->
            <div>
                <h3 class="text-lg font-medium text-gray-200 mb-4">GCash Payment Details</h3>
                <div class="bg-gray-700/30 border border-gray-600 rounded-xl p-6">
                    <p class="text-gray-400 mb-6">Set up your GCash account details so clients can make payments to you</p>
                    
                    <form id="gcashForm" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">GCash Account Name</label>
                                <input type="text" id="gcashAccountName" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                       value="{{ $user['gcash_name'] ?? '' }}" placeholder="Enter your GCash account name">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">GCash Mobile Number</label>
                                <input type="tel" id="gcashAccountNumber" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                       value="{{ $user['gcash_number'] ?? '' }}" placeholder="Enter your GCash mobile number">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">GCash QR Code</label>
                            <div class="flex flex-col md:flex-row gap-6">
                                <div class="flex-shrink-0">
                                    @if(isset($user['gcash_qr_code']) && $user['gcash_qr_code'])
                                        <img src="{{ asset($user['gcash_qr_code']) }}" alt="GCash QR Code" class="w-48 h-48 object-contain border-2 border-cyan-500/50 rounded-xl shadow-lg" id="gcashQrPreview">
                                    @else
                                        <div class="bg-gray-700/50 border-2 border-dashed border-gray-600 rounded-xl w-48 h-48 flex items-center justify-center text-gray-400" id="gcashQrPreview">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1zm0 10h2a1 1 0 001-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1zM5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1zm0 10h2a1 1 0 001-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1zM9 4h.01M9 20h.01" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col justify-center flex-1">
                                    <p class="text-sm text-gray-400 mb-4">Upload your GCash QR code so clients can easily scan to pay you</p>
                                    <div>
                                        <input type="file" id="gcashQrCodeInput" class="hidden" accept="image/*">
                                        <button type="button" id="uploadQrBtn" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 focus:outline-none transition-all duration-300 shadow-lg hover:shadow-cyan-500/20">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                            </svg>
                                            Upload QR Code
                                        </button>
                                        <p class="text-xs text-gray-500 mt-2">PNG, JPG, or GIF up to 2MB</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Hidden input to store the current QR code value -->
                            <input type="hidden" id="currentGcashQrCode" value="{{ $user['gcash_qr_code'] ?? '' }}">
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-cyan-500/20">
                                Save GCash Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div>
                <h3 class="text-lg font-medium text-gray-200 mb-4">Change Password</h3>
                <form id="passwordForm" class="space-y-4 max-w-md">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Current Password</label>
                        <input type="password" id="currentPassword" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">New Password</label>
                        <input type="password" id="newPassword" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300">
                        <p class="text-xs text-gray-500 mt-1">Must be at least 8 characters long</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Confirm New Password</label>
                        <input type="password" id="confirmPassword" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300">
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-cyan-500/20">
                            Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<!-- Hidden file inputs -->
<input type="file" id="avatarInput" class="hidden" accept="image/*">
<input type="file" id="gcashQrCodeInput" class="hidden" accept="image/*">

<script>
// Pass user data to JavaScript
window.userData = {
    firstName: "{{ explode(' ', $user['name'])[0] ?? '' }}",
    lastName: "{{ explode(' ', $user['name'])[1] ?? '' }}",
    email: "{{ $user['email'] }}",
    phone: "{{ $user['contact_number'] ?? '' }}",
    avatar: "{{ $user['avatar'] ?? '' }}",
    gcashAccountName: "{{ $user['gcash_name'] ?? '' }}",
    gcashAccountNumber: "{{ $user['gcash_number'] ?? '' }}",
    gcashQrCode: "{{ $user['gcash_qr_code'] ?? '' }}"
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
                            avatarContainer.innerHTML = `<img src="${data.user.avatar}" alt="Profile Photo" class="w-24 h-24 rounded-xl object-cover border-2 border-cyan-500/50 shadow-[0_0_15px_2px_rgba(56,189,248,0.3)]">`;
                        }
                        // Update session data
                        window.userData.avatar = data.user.avatar;
                    }
                    
                    // Update other profile details
                    document.getElementById('firstName').value = data.user.name.split(' ')[0] || '';
                    document.getElementById('lastName').value = data.user.name.split(' ')[1] || '';
                    document.getElementById('phone').value = data.user.phone || '';
                    
                    // Update session data
                    window.userData.firstName = data.user.name.split(' ')[0] || '';
                    window.userData.lastName = data.user.name.split(' ')[1] || '';
                    window.userData.phone = data.user.phone || '';
                    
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
    
    // Handle upload QR code button
    document.getElementById('uploadQrBtn').addEventListener('click', function() {
        document.getElementById('gcashQrCodeInput').click();
    });
    
    // Handle GCash QR code file selection
    document.getElementById('gcashQrCodeInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Create FormData object for GCash QR code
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
                        document.querySelector('.flex-shrink-0 img')?.remove();
                        const qrContainer = document.querySelector('.flex-shrink-0');
                        if (qrContainer) {
                            qrContainer.innerHTML = `<img src="${data.user.gcash_qr_code}" alt="GCash QR Code" class="w-48 h-48 object-contain border-2 border-cyan-500/50 rounded-xl shadow-lg">`;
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
                alert('An error occurred while uploading your QR code. Please try again.');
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
            phone: document.getElementById('phone').value,
            gcash_account_name: document.getElementById('gcashAccountName').value,
            gcash_account_number: document.getElementById('gcashAccountNumber').value
        };
        
        // Send data to server
        fetch('{{ route("owner.userdetails.update") }}', {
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
                window.userData.gcashAccountName = formData.gcash_account_name;
                window.userData.gcashAccountNumber = formData.gcash_account_number;
                
                // Update form fields to reflect saved data
                document.getElementById('firstName').value = formData.firstName;
                document.getElementById('lastName').value = formData.lastName;
                document.getElementById('phone').value = formData.phone;
                document.getElementById('gcashAccountName').value = formData.gcash_account_name;
                document.getElementById('gcashAccountNumber').value = formData.gcash_account_number;
                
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
        
        // Check if a new QR code file has been selected
        const qrCodeFile = document.getElementById('gcashQrCodeInput').files[0];
        
        if (qrCodeFile) {
            // If a file is selected, use FormData to upload it
            const formData = new FormData();
            formData.append('gcash_qr_code', qrCodeFile);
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
                        const qrPreview = document.getElementById('gcashQrPreview');
                        if (qrPreview) {
                            if (qrPreview.tagName === 'IMG') {
                                qrPreview.src = data.user.gcash_qr_code;
                            } else {
                                qrPreview.innerHTML = `<img src="${data.user.gcash_qr_code}" alt="GCash QR Code" class="w-48 h-48 object-contain border-2 border-cyan-500/50 rounded-xl shadow-lg">`;
                            }
                        }
                        // Also update the hidden input with the new QR code value
                        document.getElementById('currentGcashQrCode').value = data.user.gcash_qr_code;
                    }
                    
                    // Update other GCash details
                    document.getElementById('gcashAccountName').value = data.user.gcash_account_name || '';
                    document.getElementById('gcashAccountNumber').value = data.user.gcash_account_number || '';
                    
                    // Update session data
                    window.userData.gcashAccountName = data.user.gcash_account_name || '';
                    window.userData.gcashAccountNumber = data.user.gcash_account_number || '';
                    window.userData.gcashQrCode = data.user.gcash_qr_code || '';
                    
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
        } else {
            // If no file is selected, send form data as JSON
            const formData = {
                firstName: document.getElementById('firstName').value,
                lastName: document.getElementById('lastName').value,
                phone: document.getElementById('phone').value,
                gcash_account_name: document.getElementById('gcashAccountName').value,
                gcash_account_number: document.getElementById('gcashAccountNumber').value
            };
            
            // Send data to server
            fetch('{{ route("owner.userdetails.update") }}', {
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
                    window.userData.gcashAccountName = formData.gcash_account_name;
                    window.userData.gcashAccountNumber = formData.gcash_account_number;
                    
                    // Update form fields to reflect saved data
                    document.getElementById('firstName').value = formData.firstName;
                    document.getElementById('lastName').value = formData.lastName;
                    document.getElementById('phone').value = formData.phone;
                    document.getElementById('gcashAccountName').value = formData.gcash_account_name;
                    document.getElementById('gcashAccountNumber').value = formData.gcash_account_number;
                    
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
        }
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
        fetch('{{ route("owner.change.password") }}', {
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
                        a l e r t ( ' A n   e r r o r   o c c u r r e d   w h i l e   u p d a t i n g   y o u r   G C a s h   d e t a i l s .   P l e a s e   t r y   a g a i n . ' ) ; 
                 } ) ; 
         } ) ; 
 } ) ; 
 < / s c r i p t > 
 < / b o d y > 
 < / h t m l > 
 
 