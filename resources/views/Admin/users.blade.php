<x-layout />
<x-admin.sidebar />

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 min-h-screen">
    <x-header />

    <div class="mt-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">User Management</h1>
        <p class="text-gray-400 mt-2">View and manage all system users</p>
    </div>

    <!-- Create Landlord Button -->
    <div class="mt-6">
        <button id="createLandlordBtn" class="bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white px-5 py-3 rounded-xl font-medium transition-all duration-300 hover:scale-[1.02] shadow-lg hover:shadow-cyan-500/20 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Create Landlord
        </button>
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
                        <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Created At</th>
                    </tr>
                </thead>
                <tbody class="bg-transparent divide-y divide-gray-700">
                    @foreach($users as $user)
                        <tr class="hover:bg-cyan-900/20 transition-all duration-300">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex-shrink-0 h-12 w-12">
                                    @if(isset($user->avatar) && $user->avatar)
                                        <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="h-12 w-12 rounded-full object-cover shadow-[0_0_10px_2px_rgba(56,189,248,0.3)] border-2 border-cyan-500/50">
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
                            <td class="px-6 py-5 whitespace-nowrap text-base text-gray-300">
                                {{ date('M j, Y', strtotime($user->created_at)) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Create Landlord Modal -->
<div id="createLandlordModal" class="fixed inset-0 bg-black/80 backdrop-blur-xl flex justify-center items-center z-50 p-4 hidden transition-all duration-300 overflow-y-auto">
    <div class="bg-gradient-to-br from-gray-900 to-gray-800 w-full max-w-md rounded-3xl shadow-2xl overflow-hidden relative border border-cyan-500/30 transform transition-all duration-300 scale-95 hover:scale-100 my-8 backdrop-blur-lg">
        <!-- Modal Header -->
        <div class="px-6 py-5 border-b border-gray-700 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                Create Landlord
            </h2>
            <button id="closeModalBtn" class="text-gray-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <form id="createLandlordForm" action="{{ route('admin.landlord.store') }}" method="POST">
                @csrf
                
                <!-- Success Message -->
                <div id="successMessage" class="hidden mb-4 p-3 bg-green-900/50 text-green-300 rounded-lg border border-green-500/30">
                    Landlord registered successfully!
                </div>
                
                <!-- Error Message -->
                <div id="errorMessage" class="hidden mb-4 p-3 bg-red-900/50 text-red-300 rounded-lg border border-red-500/30">
                    Please fix the errors below.
                </div>

                <div class="space-y-5">
                    <div>
                        <label for="name" class="block text-gray-300 font-medium mb-2">Full Name</label>
                        <input type="text" name="name" id="name" placeholder="Landlord Full Name" required
                            class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 backdrop-blur-sm transition-all duration-300">
                    </div>

                    <div>
                        <label for="email" class="block text-gray-300 font-medium mb-2">Email</label>
                        <input type="email" name="email" id="email" placeholder="landlord@example.com" required
                            class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 backdrop-blur-sm transition-all duration-300">
                    </div>

                    <div>
                        <label for="password" class="block text-gray-300 font-medium mb-2">Password</label>
                        <input type="password" name="password" id="password" placeholder="Enter password" required
                            class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 backdrop-blur-sm transition-all duration-300">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-gray-300 font-medium mb-2">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm password" required
                            class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 backdrop-blur-sm transition-all duration-300">
                    </div>

                    <div>
                        <label for="role" class="block text-gray-300 font-medium mb-2">Role</label>
                        <select name="role" id="role" required
                            class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 backdrop-blur-sm transition-all duration-300">
                            <option value="">Select Role</option>
                            <option value="landlord" selected>Landlord</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div>
                        <label for="contact_number" class="block text-gray-300 font-medium mb-2">Contact Number</label>
                        <input type="text" name="contact_number" id="contact_number" placeholder="0912-345-6789"
                            class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 backdrop-blur-sm transition-all duration-300">
                    </div>

                    <div>
                        <label for="birthdate" class="block text-gray-300 font-medium mb-2">Birthdate (Optional)</label>
                        <input type="date" name="birthdate" id="birthdate"
                            class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 backdrop-blur-sm transition-all duration-300">
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" id="cancelModalBtn" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 px-4 rounded-xl transition duration-300">
                            Cancel
                        </button>
                        <button type="submit" id="submitLandlordBtn"
                            class="flex-1 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-semibold py-3 px-4 rounded-xl transition duration-300">
                            Register Landlord
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        const createLandlordBtn = document.getElementById('createLandlordBtn');
        const createLandlordModal = document.getElementById('createLandlordModal');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const cancelModalBtn = document.getElementById('cancelModalBtn');
        const createLandlordForm = document.getElementById('createLandlordForm');
        const successMessage = document.getElementById('successMessage');
        const errorMessage = document.getElementById('errorMessage');

        // Show modal
        createLandlordBtn.addEventListener('click', function() {
            createLandlordModal.classList.remove('hidden');
            // Reset form and messages
            createLandlordForm.reset();
            successMessage.classList.add('hidden');
            errorMessage.classList.add('hidden');
        });

        // Hide modal
        function hideModal() {
            createLandlordModal.classList.add('hidden');
        }

        // Close modal events
        closeModalBtn.addEventListener('click', hideModal);
        cancelModalBtn.addEventListener('click', hideModal);

        // Close modal when clicking outside
        createLandlordModal.addEventListener('click', function(e) {
            if (e.target === createLandlordModal) {
                hideModal();
            }
        });

        // Handle form submission
        createLandlordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Hide previous messages
            successMessage.classList.add('hidden');
            errorMessage.classList.add('hidden');
            
            // Get form data
            const formData = new FormData(createLandlordForm);
            
            // Show loading state
            const submitBtn = document.getElementById('submitLandlordBtn');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = 'Registering...';
            submitBtn.disabled = true;
            
            // Submit form via fetch
            fetch(createLandlordForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                
                if (!contentType || !contentType.includes('application/json')) {
                    return response.text().then(text => {
                        throw new Error('Received HTML instead of JSON. This usually means you are not properly logged in as admin.');
                    });
                }
                
                if (!response.ok) {
                    // For validation errors (422), we still want to parse the JSON
                    if (response.status === 422) {
                        return response.json();
                    }
                    throw new Error('Network response was not ok: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    successMessage.classList.remove('hidden');
                    createLandlordForm.reset();
                    // Reload the page after a short delay to show the new user
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    let errorMsg = data.message || 'An error occurred. Please try again.';
                    
                    // If there are validation errors, show them
                    if (data.errors) {
                        let errorList = '<ul class="list-disc list-inside mt-2">';
                        for (const [field, messages] of Object.entries(data.errors)) {
                            messages.forEach(message => {
                                errorList += `<li>${message}</li>`;
                            });
                        }
                        errorList += '</ul>';
                        errorMsg += errorList;
                    }
                    
                    errorMessage.innerHTML = errorMsg;
                    errorMessage.classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                errorMessage.innerHTML = 'An error occurred. Please try again. Error: ' + error.message;
                errorMessage.classList.remove('hidden');
            })
            .finally(() => {
                // Reset button state
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
            });
        });
    });
</script>