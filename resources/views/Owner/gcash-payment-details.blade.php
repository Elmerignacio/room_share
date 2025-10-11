<x-layout />
<x-Owner.sidebar />

<style>
    /* Dashboard-style table styling */
    .futuristic-table {
        background: rgba(30, 41, 59, 0.5);
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid rgba(56, 189, 248, 0.1);
    }
    
    .futuristic-table thead {
        background: rgba(30, 41, 59, 0.8);
    }
    
    .futuristic-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 0.75rem;
    }
    
    .futuristic-table tbody tr {
        border-bottom: 1px solid rgba(226, 232, 240, 0.1);
        transition: all 0.2s ease;
    }
    
    .futuristic-table tbody tr:hover {
        background: rgba(30, 41, 59, 0.8);
    }
    
    .futuristic-table td {
        padding: 1rem;
        color: #e2e8f0;
    }
    
    /* Dashboard-style buttons */
    .btn-view {
        background: rgba(30, 41, 59, 0.8);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
        border-radius: 0.5rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
    }
    
    .btn-view:hover {
        background: rgba(59, 130, 246, 0.1);
        border-color: rgba(59, 130, 246, 0.5);
        transform: translateY(-1px);
    }
    
    .btn-edit {
        background: rgba(30, 41, 59, 0.8);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: 0.5rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
    }
    
    .btn-edit:hover {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.5);
        transform: translateY(-1px);
    }
</style>

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white">
  <x-header :user-data="$userData" />

  <div class="mt-6">
    <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
      GCash Payment Management
    </h1>
    <p class="text-gray-400 mt-2">Review and verify payments from clients</p>
  </div>

  <!-- Pending GCash Payments Section -->
  @if(isset($bookings) && count($bookings) > 0)
  <div class="mt-8 futuristic-card">
    <div class="px-6 py-5 border-b border-gray-700">
      <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-yellow-500 to-amber-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(251,191,36,0.3)]">
          <i class="fas fa-clock text-white"></i>
        </div>
        Pending GCash Payments
      </h2>
    </div>
    
    <div class="p-6">
      <div class="overflow-x-auto">
        <table class="w-full text-left divide-y divide-gray-700 futuristic-table">
          <thead class="bg-gray-800/50">
            <tr>
              <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Client</th>
              <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Property</th>
              <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Deposit Paid</th>
              <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Reference #</th>
              <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Date</th>
              <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Status</th>
              <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-transparent divide-y divide-gray-700">
            @foreach($bookings as $booking)
              @if($booking->payment_method === 'gcash' && $booking->payment_status === 'pending_verification')
              <tr class="hover:bg-cyan-900/20 transition-all duration-300" data-booking-id="{{ $booking->booking_id }}">
                <td class="px-6 py-5 whitespace-nowrap">
                  <div class="text-base font-bold text-gray-200">{{ $booking->client_name }}</div>
                  <div class="text-sm text-gray-400">{{ $booking->client_email }}</div>
                </td>
                <td class="px-6 py-5 whitespace-nowrap">
                  <div class="text-base font-medium text-gray-200">{{ $booking->property_name }}</div>
                  <div class="text-sm text-gray-400">Booking #{{ $booking->booking_id }}</div>
                </td>
                <td class="px-6 py-5 whitespace-nowrap">
                  <div class="text-base font-bold text-gray-200">₱{{ number_format($booking->deposit_amount, 2) }}</div>
                </td>
                <td class="px-6 py-5 whitespace-nowrap">
                  @if($booking->payment_reference)
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-500/20 text-blue-300 border border-blue-500/30">
                      {{ $booking->payment_reference }}
                    </span>
                  @else
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-700 text-gray-400">
                      Not provided
                    </span>
                  @endif
                </td>
                <td class="px-6 py-5 whitespace-nowrap">
                  <div class="text-base text-gray-300">{{ \Carbon\Carbon::parse($booking->payment_date)->format('n/j/Y') }}</div>
                </td>
                <td class="px-6 py-5 whitespace-nowrap">
                  <span class="px-3 py-1 text-xs rounded-full bg-yellow-900/50 text-yellow-500 font-medium border border-yellow-500/30">
                    Pending Verification
                  </span>
                </td>
                <td class="px-6 py-5 whitespace-nowrap space-x-2">
                  <button class="btn-view verify-btn" data-booking-id="{{ $booking->booking_id }}" title="Verify Payment">
                    <i class="fas fa-check-circle mr-1"></i> Verify
                  </button>
                  <button class="btn-edit reject-btn" data-booking-id="{{ $booking->booking_id }}" title="Reject Payment">
                    <i class="fas fa-times-circle mr-1"></i> Reject
                  </button>
                </td>
              </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  @else
  <div class="mt-8 futuristic-card">
    <div class="px-6 py-5 border-b border-gray-700">
      <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(16,185,129,0.3)]">
          <i class="fas fa-check-circle text-white"></i>
        </div>
        No Pending Payments
      </h2>
    </div>
    <div class="p-8 text-center">
      <div class="mx-auto w-24 h-24 bg-green-500/10 rounded-full flex items-center justify-center mb-4 border border-green-500/30">
        <i class="fas fa-check text-green-500 text-4xl"></i>
      </div>
      <h3 class="text-xl font-semibold text-gray-100 mb-2">All caught up!</h3>
      <p class="text-gray-400 max-w-md mx-auto">You don't have any pending GCash payments to verify at the moment. When clients make payments, they'll appear here for your review.</p>
    </div>
  </div>
  @endif
</main>

<!-- Verification Modal -->
<div id="verifyModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 hidden">
  <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-xl font-bold text-gray-100">Verify Payment</h3>
      <button onclick="closeVerifyModal()" class="text-gray-400 hover:text-gray-200 rounded-full p-1 hover:bg-gray-700 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    <p class="text-gray-400 mb-6">Are you sure you want to verify this payment? Please confirm that you have received the payment in your GCash account.</p>
    <div class="flex justify-end space-x-3">
      <button onclick="closeVerifyModal()" class="px-4 py-2 border border-gray-600 rounded-lg text-gray-300 hover:bg-gray-700 font-medium transition-colors">Cancel</button>
      <button id="confirmVerifyBtn" class="px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-500 hover:to-green-600 font-medium transition-all duration-300">Verify Payment</button>
    </div>
  </div>
</div>

<!-- Rejection Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 hidden">
  <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-xl font-bold text-gray-100">Reject Payment</h3>
      <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-200 rounded-full p-1 hover:bg-gray-700 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    <p class="text-gray-400 mb-4">Please provide a reason for rejecting this payment:</p>
    <textarea id="rejectionReason" class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-200 placeholder-gray-500" rows="3" placeholder="Enter rejection reason..."></textarea>
    <div class="flex justify-end space-x-3 mt-4">
      <button onclick="closeRejectModal()" class="px-4 py-2 border border-gray-600 rounded-lg text-gray-300 hover:bg-gray-700 font-medium transition-colors">Cancel</button>
      <button id="confirmRejectBtn" class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-500 hover:to-red-600 font-medium transition-all duration-300">Reject Payment</button>
    </div>
  </div>
</div>

<script>
let currentBookingId = null;

function verifyPayment(bookingId) {
  currentBookingId = bookingId;
  document.getElementById('verifyModal').classList.remove('hidden');
}

function rejectPayment(bookingId) {
  currentBookingId = bookingId;
  document.getElementById('rejectionReason').value = '';
  document.getElementById('rejectModal').classList.remove('hidden');
}

function closeVerifyModal() {
  document.getElementById('verifyModal').classList.add('hidden');
}

function closeRejectModal() {
  document.getElementById('rejectModal').classList.add('hidden');
}

// Add event listeners when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Handle verify button clicks
  document.querySelectorAll('.verify-btn').forEach(button => {
    button.addEventListener('click', function() {
      const bookingId = this.getAttribute('data-booking-id');
      verifyPayment(bookingId);
    });
  });
  
  // Handle reject button clicks
  document.querySelectorAll('.reject-btn').forEach(button => {
    button.addEventListener('click', function() {
      const bookingId = this.getAttribute('data-booking-id');
      rejectPayment(bookingId);
    });
  });
});

document.getElementById('confirmVerifyBtn').addEventListener('click', function() {
  if (!currentBookingId) return;
  
  // Show loading state
  const btn = this;
  const originalText = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Verifying...';
  
  // Make AJAX request to verify payment
  fetch(`/owner/gcash-payments/verify/${currentBookingId}`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
  })
  .then(response => {
    // Check if response is ok
    if (!response.ok) {
      throw new Error(`HTTP error! Status: ${response.status}`);
    }
    return response.json();
  })
  .then(data => {
    if (data.success) {
      alert(data.message);
      location.reload(); // Refresh the page to update the table
    } else {
      alert(data.message || 'Failed to verify payment. Please try again.');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('An error occurred: ' + error.message);
  })
  .finally(() => {
    btn.disabled = false;
    btn.textContent = originalText;
    closeVerifyModal();
  });
});

document.getElementById('confirmRejectBtn').addEventListener('click', function() {
  if (!currentBookingId) return;
  
  const reason = document.getElementById('rejectionReason').value.trim();
  if (!reason) {
    alert('Please provide a reason for rejecting the payment.');
    return;
  }
  
  // Show loading state
  const btn = this;
  const originalText = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Rejecting...';
  
  // Make AJAX request to reject payment
  fetch(`/owner/gcash-payments/reject/${currentBookingId}`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({
      reason: reason
    })
  })
  .then(response => {
    // Check if response is ok
    if (!response.ok) {
      throw new Error(`HTTP error! Status: ${response.status}`);
    }
    return response.json();
  })
  .then(data => {
    if (data.success) {
      alert(data.message);
      location.reload(); // Refresh the page to update the table
    } else {
      alert(data.message || 'Failed to reject payment. Please try again.');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('An error occurred: ' + error.message);
  })
  .finally(() => {
    btn.disabled = false;
    btn.textContent = originalText;
    closeRejectModal();
  });
});

// Close modals when clicking outside
document.getElementById('verifyModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeVerifyModal();
  }
});

document.getElementById('rejectModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeRejectModal();
  }
});
</script>