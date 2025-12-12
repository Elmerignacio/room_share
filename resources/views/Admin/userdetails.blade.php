 <x-layout />
<x-admin.sidebar />

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white">
    <x-header />

    <div class="mt-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
            Account Settings
        </h1>
        <p class="text-gray-400 mt-2">Manage your profile information and security settings</p>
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
                        @if(isset($user->avatar) && $user->avatar)
                            <img src="{{ asset($user->avatar) }}" alt="Profile Photo" class="w-24 h-24 rounded-xl object-cover border-2 border-cyan-500/50 shadow-[0_0_15px_2px_rgba(56,189,248,0.3)]">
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
                                   value="{{ explode(' ', $user->name)[0] ?? '' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Last Name</label>
                            <input type="text" id="lastName" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                   value="{{ explode(' ', $user->name)[1] ?? '' }}">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Email Address</label>
                            <input type="email" id="email" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                   value="{{ $user->email }}" readonly>
                            <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Phone Number</label>
                            <input type="tel" id="phone" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                   value="{{ $user->contact_number ?? '' }}">
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-cyan-500/20">
                            Save Changes
                        </button>
                    </div>
                </form>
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

            <!-- GCash Payment Details -->
            <div>
                <h3 class="text-lg font-medium text-gray-200 mb-4">GCash Payment Details</h3>
                <div class="bg-gray-700/30 border border-gray-600 rounded-xl p-6">
                    <p class="text-gray-400 mb-6">Set up your GCash account details for payment transactions</p>
                    
                    <form id="gcashForm" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">GCash Name</label>
                                <input type="text" id="gcashName" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                       value="{{ $user->gcash_name ?? '' }}" placeholder="Enter your GCash registered name">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">GCash Number</label>
                                <input type="tel" id="gcashNumber" class="w-full px-4 py-3 bg-gray-700/50 backdrop-blur-sm border border-gray-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300" 
                                       value="{{ $user->gcash_number ?? '' }}" placeholder="0912 345 6789">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">GCash QR Code</label>
                            <div class="flex flex-col md:flex-row gap-6">
                                <div class="flex-shrink-0">
                                    @if(isset($user->gcash_qr_code) && $user->gcash_qr_code)
                                        <img src="{{ asset('storage/admin_qr_code/' . $user->gcash_qr_code) }}" alt="GCash QR Code" class="w-48 h-48 object-contain border-2 border-cyan-500/50 rounded-xl shadow-lg" id="gcashQrPreview">
                                    @else
                                        <div class="bg-gray-700/50 border-2 border-dashed border-gray-600 rounded-xl w-48 h-48 flex items-center justify-center text-gray-400" id="gcashQrPreview">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col justify-center flex-grow">
                                    <p class="text-sm text-gray-400 mb-4">Upload your GCash QR code for easy payment transactions</p>
                                    <div>
                                        <input type="file" id="gcashQrCodeInput" class="hidden" accept="image/*">
                                        <button type="button" id="uploadQrBtn" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 focus:outline-none transition-all duration-300 shadow-lg hover:shadow-cyan-500/20">
                                            Upload QR Code
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-cyan-500/20">
                                Save GCash Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Hidden file input for avatar upload -->
<input type="file" id="avatarInput" class="hidden" accept="image/*">

<script>
// Pass user data to JavaScript
window.userData = {
    firstName: "{{ explode(' ', $user->name)[0] ?? '' }}",
    lastName: "{{ explode(' ', $user->name)[1] ?? '' }}",
    email: "{{ $user->email }}",
    phone: "{{ $user->contact_number ?? '' }}",
    avatar: "{{ $user->avatar ?? '' }}",
    gcashName: "{{ $user->gcash_name ?? '' }}",
    gcashNumber: "{{ $user->gcash_number ?? '' }}",
    gcashQrCode: "{{ $user->gcash_qr_code ?? '' }}"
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
            // Create FormData object with only the avatar file
            const formData = new FormData();
            formData.append('avatar', file);
            
            // Show loading message
            const originalBtnText = document.getElementById('changePhotoBtn').innerHTML;
            document.getElementById('changePhotoBtn').innerHTML = 'Uploading...';
            document.getElementById('changePhotoBtn').disabled = true;
            
            // Send data to server
            fetch('{{ route("admin.userdetails.avatar") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Restore button
                document.getElementById('changePhotoBtn').innerHTML = originalBtnText;
                document.getElementById('changePhotoBtn').disabled = false;
                
                if (data.success) {
                    // Update avatar image on page
                    if (data.user.avatar) {
                        document.querySelector('.flex-shrink-0 img')?.remove();
                        const avatarContainer = document.querySelector('.flex-shrink-0');
                        if (avatarContainer) {
                            avatarContainer.innerHTML = `<img src="${data.user.avatar}" alt="Profile Photo" class="w-24 h-24 rounded-xl object-cover border-2 border-cyan-500/50 shadow-[0_0_15px_2px_rgba(56,189,248,0.3)]">`;
                        }
                    }
                    
                    // Show success message
                    alert(data.message);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                // Restore button
                document.getElementById('changePhotoBtn').innerHTML = originalBtnText;
                document.getElementById('changePhotoBtn').disabled = false;
                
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
        
        // Disable submit button during request
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = 'Saving...';
        submitBtn.disabled = true;
        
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
            // Restore button
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
            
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
            // Restore button
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
            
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
        
        // Disable submit button during request
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = 'Changing...';
        submitBtn.disabled = true;
        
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
            // Restore button
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
            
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
            // Restore button
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
            
            console.error('Error:', error);
            alert('An error occurred while changing your password. Please try again.');
        });
    });
    
    // Handle GCash QR code upload button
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
            formData.append('gcash_name', document.getElementById('gcashName').value);
            formData.append('gcash_number', document.getElementById('gcashNumber').value);
            
            // Show loading message
            const originalBtnText = document.getElementById('uploadQrBtn').innerHTML;
            document.getElementById('uploadQrBtn').innerHTML = 'Uploading...';
            document.getElementById('uploadQrBtn').disabled = true;
            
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
                // Restore button
                document.getElementById('uploadQrBtn').innerHTML = originalBtnText;
                document.getElementById('uploadQrBtn').disabled = false;
                
                if (data.success) {
                    // Update QR code image on page
                    if (data.user && data.user.gcash_qr_code) {
                        document.querySelector('#gcashQrPreview img')?.remove();
                        const qrContainer = document.querySelector('#gcashQrPreview');
                        if (qrContainer) {
                            qrContainer.innerHTML = `<img src="/storage/admin_qr_code/${data.user.gcash_qr_code}" alt="GCash QR Code" class="w-48 h-48 object-contain border-2 border-cyan-500/50 rounded-xl shadow-lg">`;
                        }
                    }
                    
                    // Update session data
                    if (data.user) {
                        window.userData.gcashName = (data.user.gcash_name !== undefined) ? data.user.gcash_name : window.userData.gcashName;
                        window.userData.gcashNumber = (data.user.gcash_number !== undefined) ? data.user.gcash_number : window.userData.gcashNumber;
                        window.userData.gcashQrCode = (data.user.gcash_qr_code !== undefined) ? data.user.gcash_qr_code : window.userData.gcashQrCode;
                        
                        // Update form fields
                        if (data.user.gcash_name !== undefined) {
                            document.getElementById('gcashName').value = data.user.gcash_name;
                        }
                        if (data.user.gcash_number !== undefined) {
                            document.getElementById('gcashNumber').value = data.user.gcash_number;
                        }
                    }
                    
                    // Show success message
                    alert(data.message);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                // Restore button
                document.getElementById('uploadQrBtn').innerHTML = originalBtnText;
                document.getElementById('uploadQrBtn').disabled = false;
                
                console.error('Error:', error);
                alert('An error occurred while updating your GCash details. Please try again.');
            });
        }
    });
    
    // Handle GCash form submission
    document.getElementById('gcashForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Check if a new QR code file has been selected
        const qrCodeFile = document.getElementById('gcashQrCodeInput').files[0];
        
        // If a file is selected, it has already been handled by the change event
        // We just need to update the GCash name and number if they have changed
        if (!qrCodeFile) {
            // If no file is selected, update GCash name and number only
            const formData = {
                gcash_name: document.getElementById('gcashName').value,
                gcash_number: document.getElementById('gcashNumber').value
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
                    window.userData.gcashName = (formData.gcash_name !== undefined) ? formData.gcash_name : window.userData.gcashName;
                    window.userData.gcashNumber = (formData.gcash_number !== undefined) ? formData.gcash_number : window.userData.gcashNumber;
                    
                    // Update form fields to reflect saved data
                    if (formData.gcash_name !== undefined) {
                        document.getElementById('gcashName').value = formData.gcash_name;
                    }
                    if (formData.gcash_number !== undefined) {
                        document.getElementById('gcashNumber').value = formData.gcash_number;
                    }
                    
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
            // If a file was selected, it was already uploaded via the change event
            // Just show a success message
            alert('GCash details updated successfully.');
        }
    });
});
</script>