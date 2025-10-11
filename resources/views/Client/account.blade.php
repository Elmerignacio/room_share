<x-layout /> 
<meta name="csrf-token" content="{{ csrf_token() }}">
<main class="flex-1 overflow-y-auto">
    
  <x-Client.header :user="$user"/>

  <div class="p-6">
     <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Account Settings</h1>
        <p class="text-gray-600">Manage your account settings and preferences</p>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200 mb-8">
      <nav class="flex space-x-8">
        <a href="{{ route('client.account') }}" class="py-4 px-1 {{ request()->routeIs('client.account') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none">
          Account
        </a>
        <a href="{{ route('client.bookings') }}" class="py-4 px-1 {{ request()->routeIs('client.bookings') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none">
          My Bookings
        </a>
        <a href="{{ route('client.inquiry') }}" class="py-4 px-1 {{ request()->routeIs('client.inquiry') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none">
          Inquiries
        </a>
      </nav>
    </div>

    <!-- Continue Renting Requests -->
    <div class="mt-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Continue Renting Requests</h2>
        
        @if(isset($rentalRequests) && count($rentalRequests) > 0)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($rentalRequests as $request)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $request->property_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $request->property_location }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($request->created_at)->format('M j, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Pending Response
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button data-property-id="{{ $request->property_id }}" data-response="yes" class="renting-response-btn text-green-600 hover:text-green-900 mr-3">Yes, Continue</button>
                                    <button data-property-id="{{ $request->property_id }}" data-response="no" class="renting-response-btn text-red-600 hover:text-red-900">No, Thanks</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No rental requests</h3>
                <p class="mt-1 text-sm text-gray-500">You don't have any pending requests to continue renting.</p>
            </div>
        @endif
    </div>

    <!-- Account Section -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Account Information</h2>
        </div>
        
        <div class="p-6 space-y-8">

          <!-- Personal Info -->
          <div>
            <div class="flex items-center justify-between mb-6">
              <h3 class="text-lg font-medium text-gray-900">Personal Information</h3>
              <a href="#" id="editProfileBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none">
                Edit Profile
              </a>

              <x-Client.editprofile /> 
              
            </div>
            <div class="flex items-start gap-6">
              <div class="flex-shrink-0">
                @if(isset($user['avatar']) && $user['avatar'])
                  <img src="{{ $user['avatar'] }}" alt="Profile Photo" class="w-24 h-24 rounded-xl object-cover">
                @else
                  <div class="bg-gray-200 border-2 border-dashed rounded-xl w-24 h-24 flex items-center justify-center text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                  </div>
                @endif
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <div>
                  <p class="text-sm text-gray-500">Full Name</p>
                  <p class="font-medium">{{ $user['name'] }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Contact Details -->
          <div>
            <h3 class="text-lg font-medium text-gray-900 mb-6">Contact Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Email Address</p>
                <p class="font-medium">{{ $user['email'] }}</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                  Verified
                </span>
              </div>
              <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Phone Number</p>
                <p class="font-medium">{{ $user['contact_number'] ?? 'Not provided' }}</p>
              </div>
            </div>
          </div>

          <!-- Settings -->
          <div>
            <h3 class="text-lg font-medium text-gray-900 mb-6">Preferences</h3>
            <div class="bg-gray-50 rounded-lg p-6">
              <div class="space-y-4">
                <div class="flex items-start">
                  <div class="flex items-center h-5">
                    <input id="notifications" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" checked>
                  </div>
                  <div class="ml-3 text-sm">
                    <label for="notifications" class="font-medium text-gray-700">Property Notifications</label>
                    <p class="text-gray-500">Receive alerts for new properties matching your preferences</p>
                  </div>
                </div>
                <div class="flex items-start">
                  <div class="flex items-center h-5">
                    <input id="offers" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                  </div>
                  <div class="ml-3 text-sm">
                    <label for="offers" class="font-medium text-gray-700">Special Offers</label>
                    <p class="text-gray-500">Get notified about rental promotions and discounts</p>
                  </div>
                </div>
                <div class="flex items-start">
                  <div class="flex items-center h-5">
                    <input id="newsletter" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" checked>
                  </div>
                  <div class="ml-3 text-sm">
                    <label for="newsletter" class="font-medium text-gray-700">Newsletter</label>
                    <p class="text-gray-500">Receive helpful articles and blog posts</p>
                  </div>
                </div>
              </div>
              
              <div class="mt-6 pt-6 border-t border-gray-200">
                <button type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                  Save Preferences
                </button>
              </div>
            </div>
          </div>
          
          <!-- Payment Methods -->
          <div>
            <h3 class="text-lg font-medium text-gray-900 mb-6">Payment Methods</h3>
            <div class="bg-gray-50 rounded-lg p-6">
              <p class="text-gray-600 mb-4">Your preferred payment methods for booking properties.</p>
              
              <div class="space-y-4">
                <div class="flex items-center p-4 bg-white rounded-lg border border-gray-200">
                  <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-mobile-alt text-blue-600"></i>
                  </div>
                  <div class="ml-4 flex-1">
                    <h4 class="font-medium text-gray-900">GCash</h4>
                    <p class="text-sm text-gray-500">Mobile payment via GCash</p>
                  </div>
                  <div class="flex items-center">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                      Active
                    </span>
                  </div>
                </div>
                
                <div class="flex items-center p-4 bg-white rounded-lg border border-gray-200">
                  <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fab fa-paypal text-blue-600"></i>
                  </div>
                  <div class="ml-4 flex-1">
                    <h4 class="font-medium text-gray-900">PayPal</h4>
                    <p class="text-sm text-gray-500">Online payment via PayPal</p>
                  </div>
                  <div class="flex items-center">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                      Not Set
                    </span>
                  </div>
                </div>
                
                <div class="flex items-center p-4 bg-white rounded-lg border border-gray-200">
                  <div class="flex-shrink-0 w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-credit-card text-gray-600"></i>
                  </div>
                  <div class="ml-4 flex-1">
                    <h4 class="font-medium text-gray-900">Credit Card</h4>
                    <p class="text-sm text-gray-500">Payment via credit/debit card</p>
                  </div>
                  <div class="flex items-center">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                      Not Set
                    </span>
                  </div>
                </div>
              </div>
              
              <div class="mt-6">
                <button type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                  <i class="fas fa-plus mr-2"></i> Add Payment Method
                </button>
              </div>
            </div>
          </div>
        </div>
    </div>


  </div>
   
</main>

<script>
  // Pass user data to JavaScript
  window.userData = {
    firstName: "{{ explode(' ', $user['name'])[0] ?? '' }}",
    lastName: "{{ explode(' ', $user['name'])[1] ?? '' }}",
    email: "{{ $user['email'] }}",
    phone: "{{ $user['contact_number'] ?? '' }}",
    notifications: true,
    offers: false,
    newsletter: true,
    avatar: "{{ $user['avatar'] ?? '' }}"
  };
  
  // Add event listener to the edit profile button
  document.addEventListener('DOMContentLoaded', function() {
    const editProfileBtn = document.getElementById('editProfileBtn');
    if (editProfileBtn) {
      editProfileBtn.addEventListener('click', function(e) {
        e.preventDefault();
        openEditProfileModal();
      });
    }
    
    // Handle renting response buttons
    document.querySelectorAll('.renting-response-btn').forEach(button => {
        button.addEventListener('click', function() {
            const propertyId = this.getAttribute('data-property-id');
            const response = this.getAttribute('data-response');
            
            fetch('{{ route("client.continue.renting") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    property_id: propertyId,
                    response: response
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.redirect) {
                        // Redirect to booking page
                        window.location.href = data.redirect;
                    } else {
                        // Show success message and refresh the page
                        alert(data.message);
                        location.reload();
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing your request.');
            });
        });
    });
  });
</script>