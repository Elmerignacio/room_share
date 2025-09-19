<x-layout />
<x-Owner.sidebar />

<main class="flex-1 p-6 overflow-y-auto">
  <x-header :user-data="$userData" />

  <div class="mt-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">GCash Payment Management</h1>
        <p class="text-gray-600 mt-1">Review and verify payments from clients</p>
      </div>
    </div>
  </div>

  <!-- Pending GCash Payments Section -->
  @if(isset($bookings) && count($bookings) > 0)
  <div class="mt-8 bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-yellow-50 to-amber-50">
      <h2 class="text-2xl font-bold text-gray-800 flex items-center">
        <i class="fas fa-clock text-yellow-600 mr-3"></i>
        Pending GCash Payments
      </h2>
    </div>
    
    <div class="p-6">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead class="text-gray-600 text-sm bg-gray-50">
            <tr>
              <th class="py-3 px-4 font-semibold">Client</th>
              <th class="py-3 px-4 font-semibold">Property</th>
              <th class="py-3 px-4 font-semibold">Amount</th>
              <th class="py-3 px-4 font-semibold">Reference #</th>
              <th class="py-3 px-4 font-semibold">Date</th>
              <th class="py-3 px-4 font-semibold">Status</th>
              <th class="py-3 px-4 font-semibold text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="text-gray-800 text-sm md:text-base">
            @foreach($bookings as $booking)
              @if($booking->payment_method === 'gcash' && $booking->payment_status === 'pending_verification')
              <tr class="border-t hover:bg-gray-50 transition-colors">
                <td class="py-4 px-4">
                  <div class="font-semibold">{{ $booking->client_name }}</div>
                  <div class="text-gray-500 text-xs">{{ $booking->client_email }}</div>
                </td>
                <td class="px-4">
                  <div class="font-medium">{{ $booking->property_name }}</div>
                  <div class="text-gray-500 text-xs">Booking #{{ $booking->booking_id }}</div>
                </td>
                <td class="px-4 font-semibold">₱{{ number_format($booking->deposit_amount, 2) }}</td>
                <td class="px-4">
                  @if($booking->payment_reference)
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium">{{ $booking->payment_reference }}</span>
                  @else
                    <span class="text-gray-400 text-xs">Not provided</span>
                  @endif
                </td>
                <td class="px-4 text-gray-600">{{ \Carbon\Carbon::parse($booking->payment_date)->format('M d, Y') }}</td>
                <td class="px-4">
                  <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 font-medium">Pending Verification</span>
                </td>
                <td class="px-4 text-right space-x-2">
                  <div class="flex justify-end space-x-2">
                    <button class="bg-green-100 hover:bg-green-200 text-green-700 rounded-lg px-3 py-2 font-medium transition-colors flex items-center" onclick="verifyPayment({{ $booking->id }})" title="Verify Payment">
                      <i class="fas fa-check-circle mr-1"></i> Verify
                    </button>
                    <button class="bg-red-100 hover:bg-red-200 text-red-700 rounded-lg px-3 py-2 font-medium transition-colors flex items-center" onclick="rejectPayment({{ $booking->id }})" title="Reject Payment">
                      <i class="fas fa-times-circle mr-1"></i> Reject
                    </button>
                  </div>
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
  <div class="mt-8 bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
      <h2 class="text-2xl font-bold text-gray-800 flex items-center">
        <i class="fas fa-check-circle text-green-600 mr-3"></i>
        No Pending Payments
      </h2>
    </div>
    <div class="p-8 text-center">
      <div class="mx-auto w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-4">
        <i class="fas fa-check text-green-600 text-4xl"></i>
      </div>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">All caught up!</h3>
      <p class="text-gray-600 max-w-md mx-auto">You don't have any pending GCash payments to verify at the moment. When clients make payments, they'll appear here for your review.</p>
    </div>
  </div>
  @endif
</main>

<!-- Verification Modal -->
<div id="verifyModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-xl font-bold text-gray-800">Verify Payment</h3>
      <button onclick="closeVerifyModal()" class="text-gray-500 hover:text-gray-700 rounded-full p-1 hover:bg-gray-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    <p class="text-gray-600 mb-6">Are you sure you want to verify this payment? Please confirm that you have received the payment in your GCash account.</p>
    <div class="flex justify-end space-x-3">
      <button onclick="closeVerifyModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">Cancel</button>
      <button id="confirmVerifyBtn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-colors">Verify Payment</button>
    </div>
  </div>
</div>

<!-- Rejection Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-xl font-bold text-gray-800">Reject Payment</h3>
      <button onclick="closeRejectModal()" class="text-gray-500 hover:text-gray-700 rounded-full p-1 hover:bg-gray-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    <p class="text-gray-600 mb-4">Please provide a reason for rejecting this payment:</p>
    <textarea id="rejectionReason" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="3" placeholder="Enter rejection reason..."></textarea>
    <div class="flex justify-end space-x-3 mt-4">
      <button onclick="closeRejectModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">Cancel</button>
      <button id="confirmRejectBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-colors">Reject Payment</button>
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
  .then(response => response.json())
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
    alert('An error occurred. Please try again.');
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
  .then(response => response.json())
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
    alert('An error occurred. Please try again.');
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