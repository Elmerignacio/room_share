<x-layout /> 
<meta name="csrf-token" content="{{ csrf_token() }}">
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
    
    /* Status badge styles */
    .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .bg-yellow-100.text-yellow-800 {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .bg-blue-100.text-blue-800 {
        background-color: #dbeafe;
        color: #1e40af;
    }
    
    .bg-green-100.text-green-800 {
        background-color: #dcfce7;
        color: #166534;
    }
    
    .bg-red-100.text-red-800 {
        background-color: #fee2e2;
        color: #991b1b;
    }
    
    .bg-gray-100.text-gray-800 {
        background-color: #f3f4f6;
        color: #1f2937;
    }
</style>
<main class="flex-1 flex flex-col">
  <x-Client.header :user="$user"/>

  <div class="p-6 flex-grow flex flex-col">
     <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">My Bookings</h1>
        <p class="text-gray-600">Manage your property bookings and reservations</p>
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

    <!-- Container -->
    <div class="bg-white rounded-lg shadow-md p-6 flex-grow">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">My Bookings</h2>
        <a href="{{ route('client.findingapartment') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
          Book New Apartment
        </a>
      </div>

      @if($bookings->count() > 0)
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white">
            <thead>
              <tr class="bg-gray-100">
                <th class="py-3 px-4 text-left">Booking Reference</th>
                <th class="py-3 px-4 text-left">Property</th>
                <th class="py-3 px-4 text-left">Move-in Date</th>
                <th class="py-3 px-4 text-left">Duration</th>
                <th class="py-3 px-4 text-left">Total Amount</th>
                <th class="py-3 px-4 text-left">Status</th>
                <th class="py-3 px-4 text-left">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($bookings as $booking)
                <tr class="border-b hover:bg-gray-50">
                  <td class="py-3 px-4">{{ $booking->booking_id }}</td>
                  <td class="py-3 px-4">
                    <div class="font-medium">{{ $booking->property_name ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-500">{{ $booking->property_location ?? 'N/A' }}</div>
                  </td>
                  <td class="py-3 px-4">{{ $booking->move_in_date ? \Carbon\Carbon::parse($booking->move_in_date)->format('M d, Y') : 'N/A' }}</td>
                  <td class="py-3 px-4">
                    @if($booking->rental_type === 'Daily rentals')
                      {{ $booking->duration_months }} nights
                    @else
                      {{ $booking->duration_months }} months
                    @endif
                  </td>
                  <td class="py-3 px-4">₱{{ number_format($booking->total_amount, 2) }}</td>
                  <td class="py-3 px-4">
                    @if($booking->status == 'pending' || ($booking->status == 'reserved' && $booking->payment_status == 'pending'))
                      <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending Payment</span>
                    @elseif($booking->status == 'reserved' && $booking->payment_status == 'pending_verification')
                  <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 font-medium">Pending Verification</span>
                    @elseif($booking->status == 'reserved' && $booking->payment_status == 'paid')
                      <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Reserved</span>
                    @elseif($booking->status == 'confirmed')
                      <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Confirmed</span>
                    @elseif($booking->status == 'cancelled')
                      <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Cancelled</span>
                    @elseif($booking->status == 'completed')
                      <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Completed</span>
                    @elseif($booking->status == 'rejected')
                      <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>
                    @else
                      <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ ucfirst($booking->status) }}</span>
                    @endif
                    
                    <!-- Show rejection reason if booking is rejected -->
                    @if($booking->status == 'rejected' && $booking->rejection_reason)
                      <div class="text-xs text-red-600 mt-1">
                        Reason: {{ $booking->rejection_reason }}
                      </div>
                    @endif
                  </td>
                  <td class="py-3 px-4">
                    <button class="text-blue-600 hover:text-blue-900 mr-2 view-booking-btn" data-booking-id="{{ $booking->booking_id }}">View</button>
                    @if($booking->status == 'reserved' || $booking->status == 'pending')
                      <button class="text-red-600 hover:text-red-900 cancel-booking-btn" data-booking-id="{{ $booking->booking_id }}">Cancel</button>
                    @elseif($booking->status == 'cancelled')
                      <button class="text-gray-600 hover:text-gray-900 delete-booking-btn" data-booking-id="{{ $booking->booking_id }}">Delete</button>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="text-center py-12">
          <div class="text-gray-400 mb-4">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
          </div>
          <h3 class="text-lg font-medium text-gray-900 mb-1">No bookings yet</h3>
          <p class="text-gray-500 mb-4">You haven't made any bookings. Start by finding an apartment that suits your needs.</p>
          <a href="{{ route('client.findingapartment') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
            Find Apartments
          </a>
        </div>
      @endif
    </div>
  </div>
   
</main>

<!-- Booking Details Modal -->
<div id="booking-details-modal" class="modal-container">
  <div class="modal-content">
    <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-200 modal-header">
      <h3 class="text-2xl font-bold text-gray-800">Booking Details</h3>
      <button id="close-modal" class="text-gray-500 hover:text-gray-700 text-2xl p-2">&times;</button>
    </div>
    <div id="modal-content" class="mb-6 modal-body">
      <!-- Booking details will be loaded here -->
    </div>
    <div class="flex justify-end pt-4 border-t border-gray-200 modal-footer">
      <button id="close-view-details" class="px-6 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition duration-200">
        Close
      </button>
    </div>
  </div>
</div>

<!-- Cancel Booking Confirmation Modal -->
<div id="cancel-booking-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-xl font-bold text-gray-800">Cancel Booking</h3>
      <button onclick="closeCancelModal()" class="text-gray-500 hover:text-gray-700 rounded-full p-1 hover:bg-gray-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    <p class="text-gray-600 mb-6">Are you sure you want to cancel this booking? This action cannot be undone.</p>
    <div class="flex justify-end space-x-3">
      <button onclick="closeCancelModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">Cancel</button>
      <button id="confirm-cancel-btn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-colors">Confirm Cancellation</button>
    </div>
  </div>
</div>

<!-- Delete Booking Confirmation Modal -->
<div id="delete-booking-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-xl font-bold text-gray-800">Delete Booking</h3>
      <button onclick="closeDeleteModal()" class="text-gray-500 hover:text-gray-700 rounded-full p-1 hover:bg-gray-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    <p class="text-gray-600 mb-6">Are you sure you want to delete this cancelled booking? This action cannot be undone.</p>
    <div class="flex justify-end space-x-3">
      <button onclick="closeDeleteModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">Cancel</button>
      <button id="confirm-delete-btn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-colors">Delete Booking</button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('booking-details-modal');
  const closeModalBtn = document.getElementById('close-modal');
  const closeViewDetailsBtn = document.getElementById('close-view-details');
  const modalContent = document.getElementById('modal-content');
  
  // Close modal when clicking the close button
  closeModalBtn.addEventListener('click', function() {
    modal.classList.remove('show');
  });
  
  closeViewDetailsBtn.addEventListener('click', function() {
    modal.classList.remove('show');
  });
  
  // Close modal when clicking outside the modal content
  window.addEventListener('click', function(event) {
    if (event.target === modal) {
      modal.classList.remove('show');
    }
  });
  
  // View booking button click handler
  document.querySelectorAll('.view-booking-btn').forEach(button => {
    button.addEventListener('click', function() {
      const bookingId = this.getAttribute('data-booking-id');
      fetchBookingDetails(bookingId);
    });
  });
  
  // Add event listener for cancel booking buttons
  document.querySelectorAll('.cancel-booking-btn').forEach(button => {
    button.addEventListener('click', function() {
      const bookingId = this.getAttribute('data-booking-id');
      openCancelModal(bookingId);
    });
  });
  
  // Add event listener for delete booking buttons
  document.querySelectorAll('.delete-booking-btn').forEach(button => {
    button.addEventListener('click', function() {
      const bookingId = this.getAttribute('data-booking-id');
      openDeleteModal(bookingId);
    });
  });
  
  // Add event listener for confirm cancel button
  document.getElementById('confirm-cancel-btn').addEventListener('click', function() {
    if (!currentBookingId) return;
    
    // Show loading state
    const btn = this;
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Cancelling...';
    
    // Make AJAX request to cancel booking
    fetch(`/client/bookings/cancel/${currentBookingId}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        location.reload(); // Refresh the page to update the table
      } else {
        alert(data.message || 'Failed to cancel booking. Please try again.');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred. Please try again.');
    })
    .finally(() => {
      btn.disabled = false;
      btn.textContent = originalText;
      closeCancelModal();
    });
  });
  
  // Add event listener for confirm delete button
  document.getElementById('confirm-delete-btn').addEventListener('click', function() {
    if (!currentBookingId) return;
    
    // Show loading state
    const btn = this;
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Deleting...';
    
    // Make AJAX request to delete booking
    fetch(`/client/bookings/delete/${currentBookingId}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        location.reload(); // Refresh the page to update the table
      } else {
        alert(data.message || 'Failed to delete booking. Please try again.');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred. Please try again.');
    })
    .finally(() => {
      btn.disabled = false;
      btn.textContent = originalText;
      closeDeleteModal();
    });
  });
  
  // Close modal when clicking outside
  document.getElementById('cancel-booking-modal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeCancelModal();
    }
  });
  
  // Close delete modal when clicking outside
  document.getElementById('delete-booking-modal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeDeleteModal();
    }
  });
  
  // Function to fetch booking details
  function fetchBookingDetails(bookingId) {
    // Show loading state
    modalContent.innerHTML = '<div class="text-center py-8"><div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-blue-500 mb-4"></div><p>Loading booking details...</p></div>';
    modal.classList.add('show');
    
    // Fetch booking details
    fetch(`/client/bookings/details/${bookingId}`, {
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        displayBookingDetails(data.booking);
      } else {
        modalContent.innerHTML = `<div class="text-center py-8"><p class="text-red-500">${data.message || 'Failed to load booking details'}</p></div>`;
      }
    })
    .catch(error => {
      console.error('Error fetching booking details:', error);
      modalContent.innerHTML = '<div class="text-center py-8"><p class="text-red-500">An error occurred while loading booking details</p></div>';
    });
  }
  
  // Function to display booking details in the modal
  function displayBookingDetails(booking) {
    // Safe date formatting function
    function formatDate(dateString) {
      try {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return 'Invalid Date';
        return date.toLocaleDateString('en-US', {
          year: 'numeric',
          month: 'long',
          day: 'numeric'
        });
      } catch (e) {
        console.error('Error formatting date:', e);
        return 'N/A';
      }
    }
    
    // Format dates
    const moveInDate = formatDate(booking.move_in_date);
    
    // Calculate end date safely
    let endDateFormatted = 'N/A';
    let durationText = '';
    try {
      if (booking.move_in_date) {
        const endDate = new Date(booking.move_in_date);
        if (!isNaN(endDate.getTime())) {
          if (booking.rental_type === 'Daily rentals') {
            endDate.setDate(endDate.getDate() + parseInt(booking.duration_months));
            durationText = `${booking.duration_months} nights`;
          } else {
            endDate.setMonth(endDate.getMonth() + parseInt(booking.duration_months));
            durationText = `${booking.duration_months} months`;
          }
          
          endDateFormatted = endDate.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
          });
        }
      }
    } catch (e) {
      console.error('Error calculating end date:', e);
      endDateFormatted = 'N/A';
    }
    
    // Format amounts
    const totalAmount = parseFloat(booking.total_amount).toLocaleString('en-US', {
      style: 'currency',
      currency: 'PHP'
    });
    
    const depositAmount = parseFloat(booking.deposit_amount).toLocaleString('en-US', {
      style: 'currency',
      currency: 'PHP'
    });
    
    // Status badge - Fixed to ensure Pending Verification has yellow background
    let statusBadge = '';
    if (booking.status === 'pending' || (booking.status === 'reserved' && booking.payment_status === 'pending')) {
      statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending Payment</span>';
    } else if (booking.status === 'reserved' && booking.payment_status === 'pending_verification') {
      statusBadge = '<span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 font-medium">Pending Verification</span>';
    } else if (booking.status === 'reserved' && booking.payment_status === 'paid') {
      statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Reserved</span>';
    } else if (booking.status === 'confirmed') {
      statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Confirmed</span>';
    } else if (booking.status === 'cancelled') {
      statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Cancelled</span>';
    } else if (booking.status === 'completed') {
      statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Completed</span>';
    } else if (booking.status === 'rejected') {
      statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>';
    } else {
      // Format status text to remove underscores and capitalize words
      const formattedStatus = booking.status.replace(/_/g, ' ').replace(/\w\S*/g, (txt) => txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase());
      statusBadge = `<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">${formattedStatus}</span>`;
    }
    
    // Payment method
    let paymentMethod = 'Not specified';
    if (booking.payment_method) {
      // Format payment method to remove underscores and capitalize words
      paymentMethod = booking.payment_method.replace(/_/g, ' ').replace(/\w\S*/g, (txt) => txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase());
    }
    
    // Payment date
    let paymentDate = 'N/A';
    if (booking.payment_date) {
      paymentDate = formatDate(booking.payment_date);
    }
    
    // Payment reference
    let paymentReference = 'N/A';
    if (booking.payment_reference) {
      paymentReference = booking.payment_reference;
    }
    
    // Payment status - Updated to match owner's styling
    let paymentStatus = 'N/A';
    let paymentStatusClass = 'bg-gray-100 text-gray-600';
    
    if (booking.payment_status) {
      // Apply the same styling as owner's booking page
      switch(booking.payment_status) {
        case 'pending':
          paymentStatusClass = 'bg-yellow-100 text-yellow-600';
          break;
        case 'pending_verification':
          paymentStatusClass = 'bg-yellow-100 text-yellow-800 font-medium';
          break;
        case 'paid':
          paymentStatusClass = 'bg-green-100 text-green-600';
          break;
        case 'rejected':
          paymentStatusClass = 'bg-red-100 text-red-600';
          break;
        default:
          paymentStatusClass = 'bg-gray-100 text-gray-600';
      }
      
      // Format payment status to remove underscores and capitalize words
      paymentStatus = booking.payment_status.replace(/_/g, ' ').replace(/\w\S*/g, (txt) => txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase());
    }
    
    // Special requirements
    let specialRequirements = 'None';
    if (booking.special_requirements) {
      specialRequirements = booking.special_requirements;
    }
    
    // Number of guests
    const numberOfGuests = booking.number_of_guests || 'Not specified';
    
    // Client contact
    const clientContact = booking.client_phone || 'Not provided';
    
    // Owner contact
    let ownerContact = 'Not assigned';
    if (booking.owner_phone) {
      ownerContact = booking.owner_phone;
    }
    
    // Rejection reason
    let rejectionReason = '';
    if (booking.status === 'rejected' && booking.rejection_reason) {
      rejectionReason = `
        <div class="mt-4">
          <h4 class="font-medium text-gray-900">Rejection Reason:</h4>
          <p class="text-red-600">${booking.rejection_reason}</p>
        </div>
      `;
    }
    
    modalContent.innerHTML = `
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
              <h3 class="text-xl font-bold text-gray-900">Booking Details</h3>
              <p class="text-sm text-gray-600 mt-1">Reference ID: ${booking.booking_id}</p>
            </div>
            <div class="mt-3 md:mt-0">
              ${statusBadge}
            </div>
          </div>
        </div>
        
        <div class="p-6">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Client Information -->
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
              <h4 class="font-semibold text-lg text-gray-800 mb-4 pb-2 border-b border-gray-200">Your Information</h4>
              <div class="space-y-4">
                <div class="flex items-start">
                  <div class="flex-shrink-0 bg-blue-100 p-2 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </div>
                  <div class="ml-4">
                    <p class="text-sm text-gray-500">Full Name</p>
                    <p class="font-medium text-gray-900">${booking.client_name}</p>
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
                    <p class="font-medium text-gray-900">${booking.client_email}</p>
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
                    <p class="font-medium text-gray-900">${clientContact}</p>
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
                    <p class="font-medium text-gray-900">${booking.property_name || 'N/A'}</p>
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
                    <p class="font-medium text-gray-900">${booking.property_location || 'N/A'}</p>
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
                    <p class="font-medium text-gray-900">${moveInDate}</p>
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
                    <p class="font-medium text-gray-900">${durationText}</p>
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
                  <p class="text-xl font-bold text-gray-900">${totalAmount}</p>
                </div>
                
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                  <p class="text-sm text-gray-500">Deposit Required</p>
                  <p class="text-xl font-bold text-green-600">${depositAmount}</p>
                </div>
                
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                  <p class="text-sm text-gray-500">Payment Status</p>
                  <p class="text-lg font-bold ${paymentStatusClass} px-2 py-1 text-xs rounded-full inline-block">${paymentStatus}</p>
                </div>
              </div>
              
              <!-- Additional Information -->
              <div class="mt-5 pt-5 border-t border-blue-200">
                <h5 class="font-medium text-gray-800 mb-3">Additional Information</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <p class="text-sm text-gray-500">Special Requirements</p>
                    <p class="font-medium text-gray-900">${specialRequirements}</p>
                  </div>
                  
                  <div>
                    <p class="text-sm text-gray-500">Number of Guests</p>
                    <p class="font-medium text-gray-900">${numberOfGuests}</p>
                  </div>
                </div>
              </div>
              
              ${rejectionReason}
            </div>
          </div>
        </div>
      </div>
    `;
  }
});

let currentBookingId = null;

// Function to open cancel modal
function openCancelModal(bookingId) {
  currentBookingId = bookingId;
  document.getElementById('cancel-booking-modal').classList.remove('hidden');
}

// Function to close cancel modal
function closeCancelModal() {
  document.getElementById('cancel-booking-modal').classList.add('hidden');
}

// Function to open delete modal
function openDeleteModal(bookingId) {
  currentBookingId = bookingId;
  document.getElementById('delete-booking-modal').classList.remove('hidden');
}

// Function to close delete modal
function closeDeleteModal() {
  document.getElementById('delete-booking-modal').classList.add('hidden');
}

</script>