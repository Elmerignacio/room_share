<x-layout />
  <x-admin.sidebar />
    
    <style>
    .modal-container {
        display: none;
        align-items: center;
        justify-content: center;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        padding: 1rem;
        backdrop-filter: blur(4px);
        background-color: rgba(0, 0, 0, 0.5);
    }
    
    .modal-container.show {
        display: flex;
    }
    
    .modal-content {
        transform: scale(0.95);
        transition: transform 0.3s ease-out;
        max-height: 90vh;
        overflow-y: auto;
        margin: 0;
        width: 100%;
        max-width: 64rem; /* 1024px */
        background: white;
        border-radius: 0.75rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        padding: 1.5rem; /* Added padding inside modal content */
    }
    
    .modal-container.show .modal-content {
        transform: scale(1);
    }
    
    .status-badge-sm {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .data-card {
        transition: all 0.2s ease-in-out;
    }
    
    .data-card:hover {
        transform: translateY(-2px);
    }
    
    .status-indicator {
        width: 12px;
        height: 12px;
    }
    
    /* Responsive modal adjustments */
    @media (max-width: 768px) {
        .modal-container {
            padding: 0.5rem;
        }
        
        .modal-content {
            max-height: 95vh;
            padding: 1rem; /* Adjust padding for mobile */
        }
    }
    
    /* Additional padding for modal headers and footers */
    .modal-header {
        padding: 1.5rem 0 1rem 0; /* Increased padding for header */
    }
    
    .modal-footer {
        padding: 1.5rem 0 0 0; /* Increased padding for footer */
    }
    
    /* Add some padding to the modal body */
    .modal-body {
        padding: 1.5rem 0; /* Increased padding for body */
    }
</style>

    <main class="flex-1 p-6 overflow-y-auto">
      
      <x-header />

      <div class="mt-6 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
          <h1 class="text-2xl font-bold">Booking Management</h1>
          <p class="text-gray-500">Manage all property bookings</p>
        </div>
        <button class="mt-4 md:mt-0 bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-md">
          + Add Booking
        </button>
      </div>

      <div class="bg-white border rounded-lg shadow-sm p-4 mt-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white shadow-md p-4 rounded-lg">
          <p class="text-gray-500">Pending Requests</p>
          <h2 class="text-2xl font-bold">
            {{ $bookings->where('status', 'pending')->count() }}
          </h2>
        </div>
        <div class="bg-white shadow-md p-4 rounded-lg">
          <p class="text-gray-500">Active Bookings</p>
          <h2 class="text-2xl font-bold">
            {{ $bookings->whereIn('status', ['reserved', 'confirmed'])->count() }}
          </h2>
        </div>
        <div class="bg-white shadow-md p-4 rounded-lg">
          <p class="text-gray-500">This Month</p>
          <h2 class="text-2xl font-bold">
            {{ $bookings->where('created_at', '>=', now()->startOfMonth())->count() }}
          </h2>
        </div>
        <div class="bg-white shadow-md p-4 rounded-lg">
          <p class="text-gray-500">Occupancy Rate</p>
          <h2 class="text-2xl font-bold text-yellow-600">
            {{ $bookings->count() > 0 ? round(($bookings->whereIn('status', ['reserved', 'confirmed'])->count() / $bookings->count()) * 100) : 0 }}%
          </h2>
        </div>
      </div>

      <div class="bg-white border rounded-lg shadow-sm p-4 mt-6">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-lg font-semibold">Recent Bookings</h2>
          <div class="flex space-x-2">
            <select class="border rounded px-2 py-1 text-sm">
              <option>All Status</option>
              <option>Pending</option>
              <option>Reserved</option>
              <option>Confirmed</option>
              <option>Cancelled</option>
              <option>Completed</option>
            </select>
            <select class="border rounded px-2 py-1 text-sm">
              <option>All Properties</option>
              <option>Apartment 1</option>
              <option>Apartment 2</option>
            </select>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse" id="bookings-table">
            <thead class="text-gray-600 text-sm">
              <tr>
                <th class="py-2 px-3">Name</th>
                <th class="py-2 px-3">Email</th>
                <th class="py-2 px-3">Phone</th>
                <th class="py-2 px-3">Apartment</th>
                <th class="py-2 px-3">Move-in Date</th>
                <th class="py-2 px-3">Duration</th>
                <th class="py-2 px-3">Status</th>
                <th class="py-2 px-3">Actions</th>
              </tr>
            </thead>
            <tbody class="text-gray-800 text-sm md:text-base">
              @forelse($bookings as $booking)
              <tr class="border-t" data-booking-id="{{ $booking->id }}">
                <td class="py-3 px-3 font-semibold">{{ $booking->client_name }}</td>
                <td class="px-3">{{ $booking->client_email }}</td>
                <td class="px-3">{{ $booking->client_phone ?? 'N/A' }}</td>
                <td class="px-3"><span class="px-2 py-1 text-xs rounded-full bg-gray-200">{{ $booking->property_name }}</span></td>
                <td class="px-3">{{ \Carbon\Carbon::parse($booking->move_in_date)->format('M d, Y') }}</td>
                <td class="px-3">{{ $booking->duration_months }} {{ $booking->rental_type === 'Daily rentals' ? ($booking->duration_months > 1 ? 'Nights' : 'Night') : ($booking->duration_months > 1 ? 'Months' : 'Month') }}</td>
                <td class="px-3">
                  @if($booking->payment_status == 'pending_verification')
                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 font-medium">Pending Verification</span>
                  @else
                    @if($booking->status == 'pending')
                      <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-600 status-badge" data-status="pending">Pending</span>
                    @elseif($booking->status == 'reserved')
                      <span class="px-2 py-1 text-xs rounded-full bg-teal-100 text-teal-600 status-badge" data-status="reserved">Reserved</span>
                    @elseif($booking->status == 'confirmed')
                      <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-600 status-badge" data-status="confirmed">Confirmed</span>
                    @elseif($booking->status == 'active')
                      <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-600 status-badge" data-status="active">Active</span>
                    @elseif($booking->status == 'cancelled')
                      <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-600 status-badge" data-status="cancelled">Cancelled</span>
                    @elseif($booking->status == 'rejected')
                      <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-600 status-badge" data-status="rejected">Rejected</span>
                    @else
                      <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600 status-badge" data-status="{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                    @endif
                  @endif
                </td>
                <td class="px-3 space-x-2">
                  <button class="text-blue-500 hover:text-blue-700 view-btn" data-booking-id="{{ $booking->id }}">View</button>
                  <button class="text-green-500 hover:text-green-700 edit-btn" data-booking-id="{{ $booking->id }}">Edit</button>
                </td>
              </tr>
              @empty
              <tr class="border-t">
                <td colspan="8" class="py-3 px-3 text-center text-gray-500">
                  No bookings found.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </main>

    <!-- View Booking Details Modal -->
    <div id="view-booking-modal" class="modal-container">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-200 modal-header">
                <h3 class="text-2xl font-bold text-gray-800">Booking Details</h3>
                <button id="close-view-modal" class="text-gray-500 hover:text-gray-700 text-2xl p-2">&times;</button>
            </div>
            <div id="booking-details-content" class="mb-6 modal-body">
                <!-- Booking details will be loaded here -->
            </div>
            <div class="flex justify-end pt-4 border-t border-gray-200 modal-footer">
                <button id="close-view-details" class="px-6 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition duration-200">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Edit Status Modal -->
    <div id="edit-status-modal" class="modal-container">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-200 modal-header">
                <h3 class="text-2xl font-bold text-gray-800">Edit Booking Status</h3>
                <button id="close-modal" class="text-gray-500 hover:text-gray-700 text-2xl p-2">&times;</button>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-6 modal-body">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-xl shadow-sm">
                    <h4 class="font-semibold text-xl text-gray-800 mb-4 pb-2 border-b border-gray-200">Booking Information</h4>
                    <div id="edit-booking-details" class="space-y-4">
                        <!-- Booking details will be loaded here -->
                    </div>
                </div>
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-6 rounded-xl shadow-sm">
                    <h4 class="font-semibold text-xl text-gray-800 mb-4 pb-2 border-b border-gray-200">Update Status</h4>
                    <form id="edit-status-form">
                        <input type="hidden" id="booking-id" name="booking_id">
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-medium mb-2" for="status">
                                Select New Status
                            </label>
                            <select id="status" name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 shadow-sm">
                                <option value="pending">Pending</option>
                                <option value="reserved">Reserved</option>
                                <option value="active">Active</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="rejected">Rejected</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="flex justify-end space-x-3 pt-4">
                            <button type="button" id="cancel-edit" class="px-5 py-2.5 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100 transition duration-200">
                                Cancel
                            </button>
                            <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-teal-500 to-teal-600 text-white rounded-lg hover:from-teal-600 hover:to-teal-700 transition duration-200 shadow-md">
                                Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Ensure DOM is fully loaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeModals);
        } else {
            // DOM is already loaded
            initializeModals();
        }
        
        function initializeModals() {
            // Small delay to ensure DOM is fully ready
            setTimeout(function() {
                // Ensure modals are hidden on page load
                const modals = document.querySelectorAll('.modal-container');
                if (modals.length > 0) {
                    modals.forEach(modal => {
                        modal.classList.remove('show');
                    });
                }
                
                // View button click handler
                const viewButtons = document.querySelectorAll('.view-btn');
            
            viewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const bookingId = this.getAttribute('data-booking-id');
                    
                    // Show loading state
                    document.getElementById('booking-details-content').innerHTML = '<p class="text-center py-4">Loading booking details...</p>';
                    const viewModal = document.getElementById('view-booking-modal');
                    viewModal.classList.add('show');
                    
                    // Fetch booking details and display in modal
                    fetch(`/admin/bookings/details/${bookingId}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                if (!data.booking) {
                                    document.getElementById('booking-details-content').innerHTML = '<p class="text-red-500 text-center py-4">No booking data received.</p>';
                                    return;
                                }
                                
                                document.getElementById('booking-details-content').innerHTML = `
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Booking Details</h3>
                    <p class="text-sm text-gray-600 mt-1">Reference ID: ${bookingId}</p>
                </div>
                <div class="mt-3 md:mt-0">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${getStatusClass(data.booking.status)}">
                        ${getStatusText(data.booking.status)}
                    </span>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Client Information -->
                <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                    <h4 class="font-semibold text-lg text-gray-800 mb-4 pb-2 border-b border-gray-200">Client Information</h4>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-blue-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Full Name</p>
                                <p class="font-medium text-gray-900">${data.booking.client_name || 'N/A'}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-purple-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Email Address</p>
                                <p class="font-medium text-gray-900">${data.booking.client_email || 'N/A'}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-green-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Phone Number</p>
                                <p class="font-medium text-gray-900">${data.booking.client_phone || 'N/A'}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Property Information -->
                <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                    <h4 class="font-semibold text-lg text-gray-800 mb-4 pb-2 border-b border-gray-200">Property Information</h4>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-yellow-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Apartment</p>
                                <p class="font-medium text-gray-900">${data.booking.property_name || 'N/A'}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-red-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Location</p>
                                <p class="font-medium text-gray-900">${data.booking.property_location || 'N/A'}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-indigo-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Move-in Date</p>
                                <p class="font-medium text-gray-900">${data.booking.move_in_date ? new Date(data.booking.move_in_date).toLocaleDateString() : 'N/A'}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-pink-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Duration</p>
                                <p class="font-medium text-gray-900">${getDurationText(data.booking.duration_months, data.booking.rental_type)}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Booking Summary -->
                <div class="lg:col-span-2 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-5 border border-blue-200">
                    <h4 class="font-semibold text-lg text-gray-800 mb-4 pb-2 border-b border-blue-200">Booking Summary</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-500">Total Amount</p>
                            <p class="text-xl font-bold text-gray-900">₱${data.booking.total_amount ? parseFloat(data.booking.total_amount).toFixed(2) : '0.00'}</p>
                        </div>
                        
                        <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-500">Deposit Required</p>
                            <p class="text-xl font-bold text-green-600">₱${data.booking.deposit_amount ? parseFloat(data.booking.deposit_amount).toFixed(2) : '0.00'}</p>
                        </div>
                        
                        <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-500">Payment Status</p>
                            <p class="text-lg font-bold ${getPaymentStatusClass(data.booking.payment_status)}">
                                ${getPaymentStatusText(data.booking.payment_status)}
                            </p>
                        </div>
                    </div>
                    
                    <!-- Additional Information -->
                    <div class="mt-5 pt-5 border-t border-blue-200">
                        <h5 class="font-medium text-gray-800 mb-3">Additional Information</h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Special Requirements</p>
                                <p class="font-medium text-gray-900">${data.booking.special_requirements || 'None specified'}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500">Number of Guests</p>
                                <p class="font-medium text-gray-900">${data.booking.number_of_guests || 'N/A'}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
`;
                            } else {
                                document.getElementById('booking-details-content').innerHTML = `<p class="text-red-500 text-center py-4">Error loading booking details: ${data.message || 'Unknown error'}</p>`;
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching booking details:', error);
                            document.getElementById('booking-details-content').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the booking details: ${error.message || 'Unknown error'}</p>`;
                        });
                });
            });
            
            // Edit button click handler
            const editButtons = document.querySelectorAll('.edit-btn');
            
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const bookingId = this.getAttribute('data-booking-id');
                    const row = this.closest('tr');
                    
                    // Show loading state
                    document.getElementById('edit-booking-details').innerHTML = '<p class="text-center py-4">Loading booking details...</p>';
                    const editModal = document.getElementById('edit-status-modal');
                    editModal.classList.add('show');
                    
                    // Fetch booking details and display in edit modal
                    fetch(`/admin/bookings/details/${bookingId}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                if (!data.booking) {
                                    document.getElementById('edit-booking-details').innerHTML = '<p class="text-red-500 text-center py-4">No booking data received.</p>';
                                    return;
                                }
                                
                                document.getElementById('edit-booking-details').innerHTML = `
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Booking ID</p>
                                                <p class="font-semibold text-gray-900 text-lg">${bookingId}</p>
                                            </div>
                                            <div class="bg-teal-100 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Client Name</p>
                                                <p class="font-semibold text-gray-900 text-lg">${data.booking.client_name || 'N/A'}</p>
                                            </div>
                                            <div class="bg-blue-100 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Client Email</p>
                                                <p class="font-semibold text-gray-900 text-lg">${data.booking.client_email || 'N/A'}</p>
                                            </div>
                                            <div class="bg-purple-100 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Phone Number</p>
                                                <p class="font-semibold text-gray-900 text-lg">${data.booking.client_phone || 'N/A'}</p>
                                            </div>
                                            <div class="bg-green-100 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Apartment</p>
                                                <p class="font-semibold text-gray-900 text-lg">${data.booking.property_name || 'N/A'}</p>
                                            </div>
                                            <div class="bg-yellow-100 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Location</p>
                                                <p class="font-semibold text-gray-900 text-lg">${data.booking.property_location || 'N/A'}</p>
                                            </div>
                                            <div class="bg-red-100 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Move-in Date</p>
                                                <p class="font-semibold text-gray-900 text-lg">${data.booking.move_in_date ? new Date(data.booking.move_in_date).toLocaleDateString() : 'N/A'}</p>
                                            </div>
                                            <div class="bg-indigo-100 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Duration</p>
                                                <p class="font-semibold text-gray-900 text-lg">${getDurationText(data.booking.duration_months, data.booking.rental_type)}</p>
                                            </div>
                                            <div class="bg-pink-100 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Current Status</p>
                                                <p class="font-semibold text-gray-900 text-lg">${getStatusText(data.booking.status) || data.booking.status || 'N/A'}</p>
                                            </div>
                                            <div class="flex items-center justify-center w-10 h-10 rounded-full ${getStatusClass(data.booking.status).includes('yellow') ? 'bg-yellow-100' : getStatusClass(data.booking.status).includes('teal') ? 'bg-teal-100' : getStatusClass(data.booking.status).includes('green') ? 'bg-green-100' : getStatusClass(data.booking.status).includes('blue') ? 'bg-blue-100' : getStatusClass(data.booking.status).includes('red') ? 'bg-red-100' : 'bg-gray-100'}">
                                                <div class="w-4 h-4 rounded-full ${getStatusClass(data.booking.status).includes('yellow') ? 'bg-yellow-600' : getStatusClass(data.booking.status).includes('teal') ? 'bg-teal-600' : getStatusClass(data.booking.status).includes('green') ? 'bg-green-600' : getStatusClass(data.booking.status).includes('blue') ? 'bg-blue-600' : getStatusClass(data.booking.status).includes('red') ? 'bg-red-600' : 'bg-gray-600'}"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-500 text-sm font-medium">Payment Status</p>
                                                <p class="font-semibold text-gray-900 text-lg">${getPaymentStatusText(data.booking.payment_status) || data.booking.payment_status || 'N/A'}</p>
                                            </div>
                                            <div class="flex items-center justify-center w-10 h-10 rounded-full ${getPaymentStatusClass(data.booking.payment_status).includes('yellow') ? 'bg-yellow-100' : getPaymentStatusClass(data.booking.payment_status).includes('green') ? 'bg-green-100' : getPaymentStatusClass(data.booking.payment_status).includes('red') ? 'bg-red-100' : 'bg-gray-100'}">
                                                <div class="w-4 h-4 rounded-full ${getPaymentStatusClass(data.booking.payment_status).includes('yellow') ? 'bg-yellow-600' : getPaymentStatusClass(data.booking.payment_status).includes('green') ? 'bg-green-600' : getPaymentStatusClass(data.booking.payment_status).includes('red') ? 'bg-red-600' : 'bg-gray-600'}"></div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                                
                                // Set the booking ID in the form
                                document.getElementById('booking-id').value = bookingId;
                                
                                // Set the current status in the dropdown
                                const statusSelect = document.getElementById('status');
                                statusSelect.value = data.booking.status;
                            } else {
                                document.getElementById('edit-booking-details').innerHTML = `<p class="text-red-500 text-center py-4">Error loading booking details: ${data.message || 'Unknown error'}</p>`;
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching booking details:', error);
                            document.getElementById('edit-booking-details').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the booking details: ${error.message || 'Unknown error'}</p>`;
                        });
                });
            });
            
            // Close modal handlers
            document.getElementById('close-modal').addEventListener('click', function() {
                document.getElementById('edit-status-modal').classList.remove('show');
            });
            
            document.getElementById('cancel-edit').addEventListener('click', function() {
                document.getElementById('edit-status-modal').classList.remove('show');
            });
            
            // Close view modal handlers
            document.getElementById('close-view-modal').addEventListener('click', function() {
                document.getElementById('view-booking-modal').classList.remove('show');
            });
            
            document.getElementById('close-view-details').addEventListener('click', function() {
                document.getElementById('view-booking-modal').classList.remove('show');
            });
            
            // Close modals when clicking outside
            document.getElementById('edit-status-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            document.getElementById('view-booking-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            // Form submission handler
            document.getElementById('edit-status-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const bookingId = document.getElementById('booking-id').value;
                const newStatus = document.getElementById('status').value;
                
                // Send AJAX request to update status
                fetch(`/admin/bookings/update/${bookingId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update the UI
                        const row = document.querySelector(`tr[data-booking-id="${bookingId}"]`);
                        if (row) {
                            const statusBadge = row.querySelector('.status-badge');
                            statusBadge.setAttribute('data-status', newStatus);
                            
                            // Update the badge text and class based on status
                            statusBadge.textContent = getStatusText(newStatus);
                            statusBadge.className = 'px-2 py-1 text-xs rounded-full status-badge ' + getStatusClass(newStatus);
                        }
                        
                        // Hide modal
                        document.getElementById('edit-status-modal').classList.remove('show');
                        
                        // Show success message
                        alert('Status updated successfully!');
                    } else {
                        alert('Error updating status: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating the status.');
                });
            });
            
            // Helper function to format dates safely
            function formatDate(dateString) {
                try {
                    const date = new Date(dateString);
                    if (isNaN(date.getTime())) {
                        return 'Invalid Date';
                    }
                    return date.toLocaleDateString();
                } catch (e) {
                    console.error('Error formatting date:', e);
                    return 'N/A';
                }
            }
            
            // Helper functions for status display
            function getStatusText(status) {
                const statusTexts = {
                    'pending': 'Pending',
                    'reserved': 'Reserved',
                    'confirmed': 'Confirmed',
                    'active': 'Active',
                    'cancelled': 'Cancelled',
                    'rejected': 'Rejected',
                    'completed': 'Completed'
                };
                return statusTexts[status] || status.charAt(0).toUpperCase() + status.slice(1);
            }
            
            function getStatusClass(status) {
                const statusClasses = {
                    'pending': 'bg-yellow-100 text-yellow-600',
                    'reserved': 'bg-teal-100 text-teal-600',
                    'confirmed': 'bg-green-100 text-green-600',
                    'active': 'bg-blue-100 text-blue-600',
                    'cancelled': 'bg-red-100 text-red-600',
                    'rejected': 'bg-red-100 text-red-600',
                    'completed': 'bg-gray-200 text-gray-800'
                };
                return statusClasses[status] || 'bg-gray-100 text-gray-600';
            }
            
            // Helper function to get payment status text and class
            function getPaymentStatusText(status) {
                const statusTexts = {
                    'pending': 'Pending',
                    'pending_verification': 'Pending Verification',
                    'paid': 'Paid',
                    'rejected': 'Rejected'
                };
                return statusTexts[status] || status.charAt(0).toUpperCase() + status.slice(1);
            }
            
            function getPaymentStatusClass(status) {
                const statusClasses = {
                    'pending': 'bg-yellow-100 text-yellow-600',
                    'pending_verification': 'bg-yellow-100 text-yellow-800 font-medium',
                    'paid': 'bg-green-100 text-green-600',
                    'rejected': 'bg-red-100 text-red-600'
                };
                return statusClasses[status] || 'bg-gray-100 text-gray-600';
            }
            
            // Helper function to get duration text based on rental type
            function getDurationText(duration, rentalType) {
                if (!duration) return 'N/A';
                
                if (rentalType === 'Daily rentals') {
                    return duration + ' Night' + (duration > 1 ? 's' : '');
                } else {
                    return duration + ' Month' + (duration > 1 ? 's' : '');
                }
            }
        }, 100); // End of setTimeout
        }
    </script>
