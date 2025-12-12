<x-layout />
<x-admin.sidebar />

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 min-h-screen">
    <x-header />

    <div class="mt-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">User Management</h1>
        <p class="text-gray-400 mt-2">View and manage all system users</p>

    </div>

    <!-- Users Table -->
    <div class="mt-8 bg-gradient-to-br from-gray-800/50 to-gray-800/30 shadow-xl rounded-2xl overflow-hidden border border-cyan-500/20 backdrop-blur-sm hover:shadow-[0_0_20px_5px_rgba(56,189,248,0.1)] transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-700">
            <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                All Users
            </h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-800/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Profile</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Role</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Contact Number</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-transparent divide-y divide-gray-700">
                    @foreach($users as $user)
                        <tr class="hover:bg-cyan-900/20 transition-all duration-300 cursor-pointer user-row" data-user-id="{{ $user->user_id }}">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex-shrink-0 h-12 w-12">
                                    @if(isset($user->profile_picture) && $user->profile_picture)
                                        @php
                                            $initial = substr($user->name, 0, 1);
                                        @endphp
                                        <img src="{{ $user->profile_picture }}" alt="{{ $user->name }}" class="h-12 w-12 rounded-full object-cover shadow-[0_0_10px_2px_rgba(56,189,248,0.3)] border-2 border-cyan-500/50" onerror="this.src='https://placehold.co/50x50/1e293b/94a3b8?text={{ $initial }}'">
                                    @else
                                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-cyan-600 to-blue-700 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                                            <span class="text-white font-bold text-lg">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="text-base font-bold text-gray-200">{{ $user->name }}</div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="text-base text-gray-300">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap">
                                @if($user->role === 'admin')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-700 text-white">
                                        Admin
                                    </span>
                                @elseif($user->role === 'landlord')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-700 text-white">
                                        Landlord
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-700 text-white">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap text-base text-gray-300">
                                {{ $user->contact_number ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap">
                                @if($user->status === 'approved')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-700 text-white">
                                        Approved
                                    </span>
                                @elseif($user->status === 'rejected')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-700 text-white">
                                        Rejected
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-700 text-white">
                                        Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- User Details Modal -->
<div id="userDetailsModal" class="fixed inset-0 bg-black/80 backdrop-blur-xl flex justify-center items-center z-50 p-4 hidden transition-all duration-300 overflow-y-auto">
    <div class="bg-gray-900 w-full max-w-3xl rounded-xl shadow-2xl overflow-hidden relative border border-gray-700 transform transition-all duration-300 my-8">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center bg-gray-800">
            <h2 class="text-xl font-semibold text-white">User Details</h2>
            <button id="closeUserDetailsModalBtn" class="text-gray-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 max-h-[70vh] overflow-y-auto bg-gray-850">
            <div id="userDetailsContent">
                <!-- User details will be loaded here dynamically -->
            </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="px-6 py-4 border-t border-gray-700 bg-gray-800 flex justify-end gap-3 modal-action-buttons">
            <button type="button" id="approveUserBtn" class="px-4 py-2 bg-green-600 hover:bg-green-500 text-white rounded-lg transition duration-300">
                Approve
            </button>
            <button type="button" id="rejectUserBtn" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg transition duration-300">
                Reject
            </button>
        </div>
    </div>
</div>

<script>
    // Modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        // User details modal elements
        const userDetailsModal = document.getElementById('userDetailsModal');
        const closeUserDetailsModalBtn = document.getElementById('closeUserDetailsModalBtn');
        const approveUserBtn = document.getElementById('approveUserBtn');
        const rejectUserBtn = document.getElementById('rejectUserBtn');
        const userRows = document.querySelectorAll('.user-row');
        
        // Current user ID being viewed
        let currentUserId = null;

        // Show user details modal when clicking on a user row
        userRows.forEach(row => {
            row.addEventListener('click', function() {
                const userId = this.getAttribute('data-user-id');
                currentUserId = userId;
                loadUserDetails(userId);
            });
        });
        
        // Load user details via AJAX
        function loadUserDetails(userId) {
            fetch(`/admin/users/${userId}/details`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayUserDetails(data.user);
                    userDetailsModal.classList.remove('hidden');
                } else {
                    alert('Failed to load user details.');
                }
            })
            .catch(error => {
                console.error('Error loading user details:', error);
                alert('An error occurred while loading user details.');
            });
        }
        
        // Display user details in the modal
        function displayUserDetails(user) {
            // Determine if approve/reject buttons should be shown
            const showActionButtons = user.status === 'pending';
            
            // Generate content based on user role
            let content = '';
            
            if (user.role === 'client') {
                // Client-specific view
                content = generateClientView(user);
            } else {
                // Landlord/Admin view (existing implementation)
                content = generateLandlordView(user);
            }
            
            document.getElementById('userDetailsContent').innerHTML = content;
            
            // Add click event listeners to all image previews
            document.querySelectorAll('.image-preview').forEach(img => {
                img.addEventListener('click', function() {
                    const src = this.getAttribute('data-src');
                    const label = this.getAttribute('data-label');
                    openImageLightbox(src, label);
                });
            });
            
            // Show/hide action buttons based on user status
            if (showActionButtons) {
                document.querySelector('.modal-action-buttons').classList.remove('hidden');
            } else {
                document.querySelector('.modal-action-buttons').classList.add('hidden');
            }
        }
        
        // Generate client-specific view
        function generateClientView(user) {
            // Generate image gallery HTML for client documents
            const imageFields = [
                { label: 'Valid ID Document', url: user.valid_id_document, placeholder: 'https://placehold.co/300x200/1e293b/94a3b8?text=Valid+ID' }
            ];
            
            let imagesHtml = '';
            imageFields.forEach(field => {
                // Ensure proper URL handling for images
                let imageUrl = field.placeholder;
                if (field.url) {
                    // If it's already a full URL, use it as is
                    if (field.url.startsWith('http')) {
                        imageUrl = field.url;
                    } 
                    // If it starts with '/storage/', it's already correctly formatted
                    else if (field.url.startsWith('/storage/')) {
                        imageUrl = field.url;
                    }
                    // If it starts with 'images/', format it correctly
                    else if (field.url.startsWith('images/')) {
                        imageUrl = '/storage/' + field.url;
                    }
                    // For other paths that might be in the images directory
                    else if (field.url.includes('/') && 
                         (field.url.includes('profile_pictures/') || 
                          field.url.includes('valid_ids/') || 
                          field.url.includes('selfies/') || 
                          field.url.includes('proof_of_billing/') || 
                          field.url.includes('land_titles/') || 
                          field.url.includes('lease_authority/') || 
                          field.url.includes('business_permits/'))) {
                        imageUrl = '/storage/images/' + field.url;
                    }
                    // For other relative paths, prepend with storage
                    else {
                        imageUrl = '/storage/' + field.url;
                    }
                }
                imagesHtml += `
                <div class="border border-gray-700 rounded-lg overflow-hidden bg-gray-800 cursor-pointer image-preview" data-src="${imageUrl}" data-label="${field.label}">
                    <div class="p-2 bg-gray-750">
                        <span class="text-xs font-medium text-gray-300">${field.label}</span>
                    </div>
                    <img src="${imageUrl}" alt="${field.label}" class="w-full h-32 object-contain bg-gray-900" onerror="this.src='${field.placeholder}'">
                    ${!field.url ? '<div class="text-center text-gray-500 text-xs p-1">No image uploaded</div>' : ''}
                </div>
            `;
            });
            
            return `
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- User Profile Section -->
                    <div class="md:col-span-1">
                        <div class="bg-gray-800 rounded-lg p-4 border border-gray-700">
                            <div class="flex flex-col items-center">
                                ${user.profile_picture ? 
                                    `<img src="${user.profile_picture}" alt="${user.name}" class="h-24 w-24 rounded-full object-cover border-2 border-gray-600 cursor-pointer image-preview" data-src="${user.profile_picture}" data-label="Profile Picture" onerror="this.src='https://placehold.co/100x100/1e293b/94a3b8?text=${encodeURIComponent(user.name.charAt(0))}'">` :
                                    `<div class="h-24 w-24 rounded-full bg-gradient-to-br from-cyan-600 to-blue-700 flex items-center justify-center cursor-pointer image-preview" data-src="https://placehold.co/100x100/1e293b/94a3b8?text=${encodeURIComponent(user.name.charAt(0))}" data-label="Profile Picture">
                                        <span class="text-white font-bold text-2xl">${user.name.charAt(0)}</span>
                                    </div>`
                                }
                                <h3 class="text-lg font-semibold text-white mt-3">${user.name}</h3>
                                <div class="flex gap-2 mt-2">
                                    <span class="px-2 py-1 rounded text-xs font-medium ${
                                        user.role === 'admin' ? 'bg-red-900 text-red-200' : 
                                        user.role === 'landlord' ? 'bg-green-900 text-green-200' : 'bg-gray-700 text-gray-300'
                                    }">
                                        ${user.role.charAt(0).toUpperCase() + user.role.slice(1)}
                                    </span>
                                    <span class="px-2 py-1 rounded text-xs font-medium ${
                                        user.status === 'approved' ? 'bg-green-900 text-green-200' : 
                                        user.status === 'rejected' ? 'bg-red-900 text-red-200' : 'bg-yellow-900 text-yellow-200'
                                    }">
                                        ${user.status.charAt(0).toUpperCase() + user.status.slice(1)}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Client Information Section -->
                    <div class="md:col-span-2">
                        <div class="bg-gray-800 rounded-lg p-4 border border-gray-700">
                            <h3 class="text-lg font-semibold text-white mb-3">Client Information</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Email</label>
                                    <div class="text-white text-sm mt-1">${user.email}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Contact Number</label>
                                    <div class="text-white text-sm mt-1">${user.contact_number || 'N/A'}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Documents Section -->
                <div class="mt-6 bg-gray-800 rounded-lg p-4 border border-gray-700">
                    <h3 class="text-lg font-semibold text-white mb-3">Uploaded Documents</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                        ${imagesHtml}
                    </div>
                </div>
            `;
        }
        
        // Generate landlord/admin view (existing implementation)
        function generateLandlordView(user) {
            // Generate image gallery HTML with placeholders for missing images
            // Exclude profile picture from documents since it's displayed in the profile section
            const imageFields = [
                { label: 'Valid ID Document', url: user.valid_id_document, placeholder: 'https://placehold.co/300x200/1e293b/94a3b8?text=Valid+ID' },
                { label: 'Selfie with ID', url: user.selfie_with_id, placeholder: 'https://placehold.co/300x200/1e293b/94a3b8?text=Selfie+with+ID' },
                { label: 'Proof of Billing', url: user.proof_of_billing, placeholder: 'https://placehold.co/300x200/1e293b/94a3b8?text=Proof+of+Billing' },
                { label: 'Land Title Document', url: user.land_title_document, placeholder: 'https://placehold.co/300x200/1e293b/94a3b8?text=Land+Title' },
                { label: 'Lease Authority Document', url: user.lease_authority_document, placeholder: 'https://placehold.co/300x200/1e293b/94a3b8?text=Lease+Authority' },
                { label: 'Business Permit Document', url: user.business_permit_document, placeholder: 'https://placehold.co/300x200/1e293b/94a3b8?text=Business+Permit' }
            ];
            
            let imagesHtml = '';
            imageFields.forEach(field => {
                // Ensure proper URL handling for images
                let imageUrl = field.placeholder;
                if (field.url) {
                    // If it's already a full URL, use it as is
                    if (field.url.startsWith('http')) {
                        imageUrl = field.url;
                    } 
                    // If it starts with '/storage/', it's already correctly formatted
                    else if (field.url.startsWith('/storage/')) {
                        imageUrl = field.url;
                    }
                    // If it starts with 'images/', format it correctly
                    else if (field.url.startsWith('images/')) {
                        imageUrl = '/storage/' + field.url;
                    }
                    // For other paths that might be in the images directory
                    else if (field.url.includes('/') && 
                         (field.url.includes('profile_pictures/') || 
                          field.url.includes('valid_ids/') || 
                          field.url.includes('selfies/') || 
                          field.url.includes('proof_of_billing/') || 
                          field.url.includes('land_titles/') || 
                          field.url.includes('lease_authority/') || 
                          field.url.includes('business_permits/'))) {
                        imageUrl = '/storage/images/' + field.url;
                    }
                    // For other relative paths, prepend with storage
                    else {
                        imageUrl = '/storage/' + field.url;
                    }
                }
                imagesHtml += `
                <div class="border border-gray-700 rounded-lg overflow-hidden bg-gray-800 cursor-pointer image-preview" data-src="${imageUrl}" data-label="${field.label}">
                    <div class="p-2 bg-gray-750">
                        <span class="text-xs font-medium text-gray-300">${field.label}</span>
                    </div>
                    <img src="${imageUrl}" alt="${field.label}" class="w-full h-32 object-contain bg-gray-900" onerror="this.src='${field.placeholder}'">
                    ${!field.url ? '<div class="text-center text-gray-500 text-xs p-1">No image uploaded</div>' : ''}
                </div>
            `;
            });
            
            return `
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- User Profile Section -->
                    <div class="md:col-span-1">
                        <div class="bg-gray-800 rounded-lg p-4 border border-gray-700">
                            <div class="flex flex-col items-center">
                                ${user.profile_picture ? 
                                    `<img src="${user.profile_picture}" alt="${user.name}" class="h-24 w-24 rounded-full object-cover border-2 border-gray-600 cursor-pointer image-preview" data-src="${user.profile_picture}" data-label="Profile Picture" onerror="this.src='https://placehold.co/100x100/1e293b/94a3b8?text=${encodeURIComponent(user.name.charAt(0))}'">` :
                                    `<div class="h-24 w-24 rounded-full bg-gradient-to-br from-cyan-600 to-blue-700 flex items-center justify-center cursor-pointer image-preview" data-src="https://placehold.co/100x100/1e293b/94a3b8?text=${encodeURIComponent(user.name.charAt(0))}" data-label="Profile Picture">
                                        <span class="text-white font-bold text-2xl">${user.name.charAt(0)}</span>
                                    </div>`
                                }
                                <h3 class="text-lg font-semibold text-white mt-3">${user.name}</h3>
                                <div class="flex gap-2 mt-2">
                                    <span class="px-2 py-1 rounded text-xs font-medium ${
                                        user.role === 'admin' ? 'bg-red-900 text-red-200' : 
                                        user.role === 'landlord' ? 'bg-green-900 text-green-200' : 'bg-gray-700 text-gray-300'
                                    }">
                                        ${user.role.charAt(0).toUpperCase() + user.role.slice(1)}
                                    </span>
                                    <span class="px-2 py-1 rounded text-xs font-medium ${
                                        user.status === 'approved' ? 'bg-green-900 text-green-200' : 
                                        user.status === 'rejected' ? 'bg-red-900 text-red-200' : 'bg-yellow-900 text-yellow-200'
                                    }">
                                        ${user.status.charAt(0).toUpperCase() + user.status.slice(1)}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Information Section -->
                    <div class="md:col-span-2">
                        <div class="bg-gray-800 rounded-lg p-4 border border-gray-700">
                            <h3 class="text-lg font-semibold text-white mb-3">User Information</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Email</label>
                                    <div class="text-white text-sm mt-1">${user.email}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Contact Number</label>
                                    <div class="text-white text-sm mt-1">${user.contact_number || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Valid ID Type</label>
                                    <div class="text-white text-sm mt-1">${user.valid_id_type || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Ownership Type</label>
                                    <div class="text-white text-sm mt-1">${user.ownership_type || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Business Name</label>
                                    <div class="text-white text-sm mt-1">${user.business_name || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">TIN Number</label>
                                    <div class="text-white text-sm mt-1">${user.tin_number || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Rental Units</label>
                                    <div class="text-white text-sm mt-1">${user.number_of_rental_units || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">Property Location</label>
                                    <div class="text-white text-sm mt-1">${user.primary_property_location || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">GCash Name</label>
                                    <div class="text-white text-sm mt-1">${user.gcash_name || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-xs uppercase tracking-wide">GCash Number</label>
                                    <div class="text-white text-sm mt-1">${user.gcash_number || 'N/A'}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Documents Section -->
                <div class="mt-6 bg-gray-800 rounded-lg p-4 border border-gray-700">
                    <h3 class="text-lg font-semibold text-white mb-3">Uploaded Documents</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                        ${imagesHtml}
                    </div>
                </div>
            `;
        }
    
    // Function to open image lightbox
    function openImageLightbox(src, label) {
        // Create lightbox if it doesn't exist
        let lightbox = document.getElementById('imageLightbox');
        if (!lightbox) {
            lightbox = document.createElement('div');
            lightbox.id = 'imageLightbox';
            lightbox.className = 'fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-50 hidden';
            lightbox.innerHTML = `
                <div class="relative max-w-4xl max-h-full">
                    <button id="closeLightbox" class="absolute -top-10 right-0 text-white text-2xl hover:text-gray-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                    <img id="lightboxImage" src="" alt="" class="max-h-screen max-w-full object-contain">
                    <div id="lightboxLabel" class="absolute bottom-4 left-0 right-0 text-center text-white text-lg font-semibold"></div>
                </div>
            `;
            document.body.appendChild(lightbox);
            
            // Add event listeners for closing
            document.getElementById('closeLightbox').addEventListener('click', closeImageLightbox);
            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) {
                    closeImageLightbox();
                }
            });
        }
        
        // Set image source and label
        document.getElementById('lightboxImage').src = src;
        document.getElementById('lightboxImage').alt = label;
        document.getElementById('lightboxLabel').textContent = label;
        
        // Show lightbox
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
    }
    
    // Function to close image lightbox
    function closeImageLightbox() {
        const lightbox = document.getElementById('imageLightbox');
        if (lightbox) {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
        }
    }
    
    // Add keyboard support for lightbox
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('imageLightbox');
        if (lightbox && !lightbox.classList.contains('hidden')) {
            if (e.key === 'Escape') {
                closeImageLightbox();
            }
        }
    });
    
    // Hide user details modal
    function hideUserDetailsModal() {
        userDetailsModal.classList.add('hidden');
    }
        
        // Close user details modal events
        closeUserDetailsModalBtn.addEventListener('click', hideUserDetailsModal);
        
        // Close user details modal when clicking outside
        userDetailsModal.addEventListener('click', function(e) {
            if (e.target === userDetailsModal) {
                hideUserDetailsModal();
            }
        });
        
        // Approve user
        approveUserBtn.addEventListener('click', function() {
            if (!currentUserId) return;
            
            if (confirm('Are you sure you want to approve this user?')) {
                fetch(`/admin/users/approve/${currentUserId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('User approved successfully!');
                        location.reload();
                    } else {
                        alert('Failed to approve user: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error approving user:', error);
                    alert('An error occurred while approving the user.');
                });
            }
        });
        
        // Reject user
        rejectUserBtn.addEventListener('click', function() {
            if (!currentUserId) return;
            
            if (confirm('Are you sure you want to reject this user?')) {
                fetch(`/admin/users/reject/${currentUserId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('User rejected successfully!');
                        location.reload();
                    } else {
                        alert('Failed to reject user: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error rejecting user:', error);
                    alert('An error occurred while rejecting the user.');
                });
            }
        });
    });
</script>