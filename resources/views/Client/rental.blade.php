<x-layout />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<main class="flex-1 flex flex-col">
  <x-Client.header :user="$user"/>

  <div class="p-6 flex-grow flex flex-col">
     <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">My Active Rentals</h1>
        <p class="text-gray-600">View your active rental contracts, contract end dates, and payment due dates</p>
    </div>

   <div class="border-b border-gray-200 mb-8">
      <x-Client.navigation :pending-applications-count="$pendingApplicationsCount ?? 0" />
    </div>


    <!-- Container -->
    <div class="bg-white rounded-lg shadow-md p-6 flex-grow">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Active Rentals</h2>
        <a href="{{ route('client.findingapartment') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
          Book New Apartment
        </a>
      </div>

      @if($rentals->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Move-in Date</th>
                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contract End</th>
                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Next Due Date</th>
                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Monthly Rate</th>
                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Outstanding Balance</th>
                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($rentals as $rental)
                        <tr class="hover:bg-gray-50 cursor-pointer rental-row" data-rental-id="{{ $rental->booking_id }}">
                            <td class="py-3 px-4">
                                <div class="font-medium text-gray-900">{{ $rental->property_name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $rental->property_location ?? 'N/A' }}</div>
                            </td>
                            <td class="py-3 px-4">{{ $rental->formatted_move_in_date ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $rental->duration_months ?? 'N/A' }} {{ ($rental->duration_months ?? 0) == 1 ? 'Month' : 'Months' }}</td>
                            <td class="py-3 px-4">{{ $rental->formatted_contract_end_date ?? 'N/A' }}</td>
                            <td class="py-3 px-4">
                                @if($rental->next_due_date)
                                    {{ \Carbon\Carbon::parse($rental->next_due_date)->format('M d, Y') }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="py-3 px-4">₱{{ number_format($rental->total_amount ?? 0, 2) }}</td>
                            <td class="py-3 px-4">₱{{ number_format($rental->outstanding_balance ?? 0, 2) }}</td>
                            <td class="py-3 px-4">
                                <button class="pay-rent-btn bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50" data-rental-id="{{ $rental->booking_id }}">
                                  Pay Rent
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Payment Details Section -->
        <div class="mt-10">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Payment Details</h2>
            
            @foreach($rentals as $index => $rental)
            <div class="mt-6">
                <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl shadow p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Payment Timeline for {{ $rental->property_name ?? 'N/A' }}</h3>
                            <p class="text-gray-600 mt-1">Your rental payment schedule</p>
                        </div>
                        <div class="bg-blue-50 px-3 py-2 rounded-full">
                            <span class="text-sm font-semibold text-blue-600">{{ $rental->duration_months ?? 'N/A' }} {{ ($rental->duration_months ?? 0) == 1 ? 'Month' : 'Months' }}</span>
                        </div>
                    </div>

                    <!-- Dynamic TIMELINE based on rental duration -->
                    <div class="flex justify-between items-center relative">
                        <!-- Line with gradient -->
                        <div class="absolute top-1/2 left-0 right-0 h-0.5 bg-gradient-to-r from-green-400 via-green-500 to-gray-300 -translate-y-1/2 rounded-full"></div>

                        <!-- Month Items dynamically generated -->
                        @php
                            // Calculate the start date (move_in_date) and generate timeline based on duration
                            $moveInDate = $rental->move_in_date ? new \DateTime($rental->move_in_date) : new \DateTime();
                            $durationMonths = $rental->duration_months ?? 12; // Default to 12 months if not set
                            $currentDate = new \DateTime();
                            
                            // Generate timeline items
                            $timelineItems = [];
                            for ($i = 0; $i < $durationMonths; $i++) {
                                $monthDate = clone $moveInDate;
                                $monthDate->modify("+{$i} month");
                                
                                // Determine status based on payment history and due dates
                                $isPaid = false;
                                $isOverdue = false;
                                
                                // Get the due date for this month (typically the same day as move-in date)
                                $dueDate = clone $monthDate;
                                
                                // Check if this month should be paid based on the rental status and dates
                                $isCurrent = $monthDate->format('Y-m') === $currentDate->format('Y-m');
                                $isUpcoming = $monthDate > $currentDate;
                                $isPast = $monthDate < $currentDate;
                                
                                // Calculate the actual due date for this month (same day as move-in date)
                                $actualDueDate = clone $monthDate;
                                $moveInDay = (new \DateTime($rental->move_in_date))->format('d');
                                $actualDueDate->setDate($monthDate->format('Y'), $monthDate->format('m'), min($moveInDay, $actualDueDate->format('t')));
                                
                                // Reset time to start of day for accurate comparison
                                $actualDueDate->setTime(0, 0, 0);
                                $currentDateOnly = clone $currentDate;
                                $currentDateOnly->setTime(0, 0, 0);
                                
                                // Check if current date equals the due date
                                $isCurrentDueDate = $actualDueDate->format('Y-m-d') === $currentDateOnly->format('Y-m-d');
                                
                                // Check if due date is in the future
                                $isDueDateFuture = $actualDueDate > $currentDateOnly;
                                
                                // Check if this month is overdue (only if past the due date, not on the due date)
                                $isActuallyOverdue = $actualDueDate < $currentDateOnly && !$isUpcoming;
                                
                                // Check if there's a payment record for this specific month in the payment history
                                $monthYear = $monthDate->format('Y-m');
                                $isMonthPaid = false;
                                
                                // Check payment history for this month
                                if (isset($rental->payment_history) && is_array($rental->payment_history)) {
                                    foreach ($rental->payment_history as $payment) {
                                        $paymentDate = new \DateTime($payment->payment_date);
                                        if ($paymentDate->format('Y-m') === $monthYear) {
                                            $isMonthPaid = true;
                                            break;
                                        }
                                    }
                                }
                                
                                // Mark as paid if payment found in history
                                if ($isMonthPaid) {
                                    $isPaid = true;
                                } else {
                                    // Determine payment status for this specific month:
                                    // 1. If due date is in the future, it's upcoming (not current yet)
                                    if ($isDueDateFuture) {
                                        // Due date hasn't arrived yet - keep as upcoming
                                        $isUpcoming = true;
                                        $isCurrent = false;
                                        $isOverdue = false;
                                        $isPaid = false;
                                    }
                                    // 2. Check if current date equals the due date (should show as Current, not Overdue)
                                    elseif ($isCurrentDueDate) {
                                        // Already checked payment history above - if no payment found, show as current
                                        $isCurrent = true;
                                        $isOverdue = false;
                                    }
                                    // 3. For past months, mark as overdue if no payment found
                                    elseif ($isPast) {
                                        // STRICTLY base on payment history only
                                        // No payment record found - mark as overdue
                                        $isOverdue = true;
                                    }
                                    // 4. For current month (but not on the exact due date)
                                    elseif ($isCurrent && !$isCurrentDueDate && !$isDueDateFuture) {
                                        // This is the current month but not the exact due date
                                        // Mark as current
                                        $isCurrent = true;
                                        $isOverdue = false;
                                    }
                                    // 5. For upcoming months, they are not yet due
                                    // No action needed, they remain as upcoming
                                }
                                
                                $timelineItems[] = [
                                    'date' => $monthDate,
                                    'isPaid' => $isPaid,
                                    'isOverdue' => $isOverdue,
                                    'isCurrent' => $isCurrent,
                                    'isUpcoming' => $isUpcoming,
                                    'label' => 'Month ' . ($i + 1),
                                    'monthName' => $monthDate->format('F'), // Added to get full month name
                                    'year' => $monthDate->format('Y') // Added to get year
                                ];
                            }
                            
                            // For contracts with 10 or more months, show all items
                            // For shorter contracts, limit to 6 items for display
                            // Fix: Always show all items regardless of duration to ensure complete timeline display
                            $displayItems = $timelineItems;
                        @endphp

                        @foreach($displayItems as $itemIndex => $item)
                            <div class="flex flex-col items-center relative z-10 flex-1">
                                <div class="flex flex-col items-center justify-center w-10 h-10 rounded-full 
                                    @if($item['isPaid'])
                                        bg-gradient-to-br from-green-500 to-green-600 shadow
                                    @elseif($item['isOverdue'])
                                        bg-gradient-to-br from-red-500 to-red-600 shadow
                                    @elseif($item['isCurrent'])
                                        bg-gradient-to-br from-blue-500 to-blue-600 shadow animate-pulse
                                    @else
                                        bg-gradient-to-br from-gray-200 to-gray-300 shadow
                                    @endif
                                    mb-2 transform transition-transform hover:scale-105">
                                    @if($item['isPaid'])
                                        <!-- Show checkmark for paid months -->
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @elseif($item['isOverdue'])
                                        <!-- Show exclamation mark for overdue months -->
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    @elseif($item['isCurrent'])
                                        <span class="text-white font-bold text-xs">●</span>
                                    @else
                                        <span class="text-gray-500 font-bold text-xs">{{ $itemIndex + 1 }}</span>
                                    @endif
                                </div>
                                <div class="text-center">
                                    <div class="text-xs 
                                        @if($item['isPaid'])
                                            font-semibold text-gray-700
                                        @elseif($item['isOverdue'])
                                            font-semibold text-red-700
                                        @elseif($item['isCurrent'])
                                            font-bold text-blue-600
                                        @else
                                            font-semibold text-gray-500
                                        @endif">
                                        {{ $item['date']->format('M d') }}
                                    </div>
                                    <div class="text-xs mt-1
                                        @if($item['isPaid'])
                                            text-gray-500
                                        @elseif($item['isOverdue'])
                                            font-semibold text-red-500
                                        @elseif($item['isCurrent'])
                                            font-semibold text-blue-500
                                        @else
                                            text-gray-400
                                        @endif">
                                        @if($item['isOverdue'])
                                            <span class="font-bold text-red-600">Overdue</span>
                                        @elseif($item['isCurrent'])
                                            Current
                                        @elseif($item['isPaid'])
                                            Paid
                                        @else
                                            {{ $item['label'] }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Status Legend -->
                    <div class="flex justify-center mt-6 space-x-4">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                            <span class="text-sm text-gray-600">Paid</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-blue-500 mr-2"></div>
                            <span class="text-sm text-gray-600">Current</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-gray-300 mr-2"></div>
                            <span class="text-sm text-gray-600">Upcoming</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-red-500 mr-2"></div>
                            <span class="text-sm text-gray-600">Overdue</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-1">No active rentals</h3>
            <p class="text-gray-500 mb-4">You don't have any active rental contracts at the moment.</p>
            <a href="{{ route('client.findingapartment') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
                Find Apartments
            </a>
        </div>
    @endif
    </div>
  </div>

<!-- Rental Details Modal -->
<div id="rental-details-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Rental Details</h3>
        <button id="close-modal" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="modal-content" class="space-y-6">
        <!-- Rental details will be loaded here -->
      </div>
    </div>
  </div>
</div>

<!-- Pay Rent Modal -->
<div id="pay-rent-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Pay Rent</h3>
        <button id="close-pay-modal" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="pay-modal-content" class="space-y-6">
        <!-- Payment details will be loaded here -->
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('rental-details-modal');
  const payModal = document.getElementById('pay-rent-modal');
  const closeModalBtn = document.getElementById('close-modal');
  const closePayModalBtn = document.getElementById('close-pay-modal');
  const closeViewDetailsBtn = document.getElementById('close-modal');
  const closePayDetailsBtn = document.getElementById('close-pay-modal');
  const modalContent = document.getElementById('modal-content');
  const payModalContent = document.getElementById('pay-modal-content');
  
  // Close modal when clicking the close button
  closeModalBtn.addEventListener('click', function() {
    modal.classList.add('hidden');
  });
  
  closePayModalBtn.addEventListener('click', function() {
    payModal.classList.add('hidden');
  });
  
  closeViewDetailsBtn.addEventListener('click', function() {
    modal.classList.add('hidden');
  });
  
  // Close modal when clicking outside the modal content
  window.addEventListener('click', function(event) {
    if (event.target === modal) {
      modal.classList.add('hidden');
    }
    if (event.target === payModal) {
      payModal.classList.add('hidden');
    }
  });
  
  // Make table rows clickable to show rental details
  document.querySelectorAll('tbody tr[data-rental-id]').forEach(row => {
    row.addEventListener('click', function(e) {
      // Prevent triggering when clicking on the Pay Rent button
      if (e.target.classList.contains('pay-rent-btn') || e.target.closest('.pay-rent-btn')) {
        return;
      }
      
      const rentalId = this.getAttribute('data-rental-id');
      
      // Show loading state
      modalContent.innerHTML = '<div class="text-center py-8"><div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-blue-500"></div></div>';
      modal.classList.remove('hidden');
      
      // Fetch rental details - using application details endpoint
      fetch(`/client/applications/details/${rentalId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Check if contract duration exists
            const contractDuration = data.application.contract_duration || data.application.duration_months || data.application.number_of_occupants || 'N/A';
            
            // Format move-in date
            let formattedMoveInDate = 'N/A';
            if (data.application.move_in_date) {
              const moveInDate = new Date(data.application.move_in_date);
              if (!isNaN(moveInDate.getTime())) {
                formattedMoveInDate = moveInDate.toLocaleDateString('en-US', { 
                  month: 'short', 
                  day: 'numeric', 
                  year: 'numeric' 
                });
              }
            }
            
            // Format contract end date
            let formattedContractEndDate = 'N/A';
            if (data.application.move_in_date && contractDuration) {
              const endDate = new Date(data.application.move_in_date);
              // Fix: Include the move-in date as the first month by adding (contractDuration - 1) months
              endDate.setMonth(endDate.getMonth() + parseInt(contractDuration) - 1);
              if (!isNaN(endDate.getTime())) {
                formattedContractEndDate = endDate.toLocaleDateString('en-US', { 
                  month: 'short', 
                  day: 'numeric', 
                  year: 'numeric' 
                });
              }
            }
            
            // Format financial details with proper null checks
            const propertyPrice = data.application.property_price || data.application.total_amount || 0;
            const depositAmount = 0; // deposit_amount field not available in database
            
            modalContent.innerHTML = `
              <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-3">Property Information</h4>
                    <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                      <p><span class="font-medium">Property:</span> ${data.application.property_name || 'N/A'}</p>
                      <p><span class="font-medium">Location:</span> ${data.application.property_location || 'N/A'}</p>
                      <p><span class="font-medium">Rental Type:</span> <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">${data.application.rental_type || data.application.property_type || 'N/A'}</span></p>
                    </div>
                  </div>
                  
                  <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-3">Application Details</h4>
                    <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                      <p><span class="font-medium">Application ID:</span> ${data.application.application_id || data.application.booking_id || 'N/A'}</p>
                      <p><span class="font-medium">Move-in Date:</span> ${formattedMoveInDate}</p>
                      <p><span class="font-medium">Contract End Date:</span> ${formattedContractEndDate}</p>
                      <p><span class="font-medium">Occupants:</span> ${data.application.number_of_occupants || 'N/A'} persons</p>
                      <p><span class="font-medium">Contract Duration:</span> ${contractDuration} months</p>
                      <p><span class="font-medium">Status:</span> <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active Tenant</span></p>
                    </div>
                  </div>
                </div>
                
                <div>
                  <h4 class="text-lg font-semibold text-gray-900 mb-3">Financial Details</h4>
                  <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                    <p><span class="font-medium">Monthly Rate:</span> ₱${parseFloat(propertyPrice).toFixed(2)}</p>
                  </div>
                </div>
                
                ${data.application.message_to_landlord ? `
                <div>
                  <h4 class="text-lg font-semibold text-gray-900 mb-3">Message to Landlord</h4>
                  <div class="bg-gray-50 rounded-lg p-4">
                    <p>${data.application.message_to_landlord}</p>
                  </div>
                </div>
                ` : ''}
                
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                  <button id="extend-rental-btn" data-application-id="${data.application.application_id}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                    Extend Rental
                  </button>
                </div>
              </div>
            `;
            
            // Add event listener for extend rental button
            if (document.getElementById('extend-rental-btn')) {
              document.getElementById('extend-rental-btn').addEventListener('click', function() {
                const applicationId = this.getAttribute('data-application-id');
                const months = prompt('Enter number of months to extend (1-12):');
                
                if (months && !isNaN(months) && months >= 1 && months <= 12) {
                  // Show loading state
                  const extendBtn = this;
                  const originalText = extendBtn.innerHTML;
                  extendBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...';
                  extendBtn.disabled = true;
                  
                  // Send extension request
                  fetch('/client/continue-renting', {
                    method: 'POST',
                    headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                      application_id: applicationId,
                      extension_months: parseInt(months)
                    })
                  })
                  .then(response => response.json())
                  .then(result => {
                    if (result.success) {
                      alert('Rental extended successfully for ' + months + ' months! Your new contract duration is ' + result.data.new_contract_duration + ' months.');
                      // Close modal and refresh page
                      modal.classList.add('hidden');
                      location.reload();
                    } else {
                      alert('Error: ' + result.message);
                    }
                  })
                  .catch(error => {
                    console.error('Error:', error);
                    alert('There was an error processing your request. Please try again.');
                  })
                  .finally(() => {
                    // Reset button state
                    extendBtn.innerHTML = originalText;
                    extendBtn.disabled = false;
                  });
                } else if (months !== null) {
                  alert('Please enter a valid number between 1 and 12.');
                }
              });
            }
          } else {
            modalContent.innerHTML = '<div class="text-center py-8 text-red-500">Error loading rental details.</div>';
          }
        })
        .catch(error => {
          console.error('Error:', error);
          modalContent.innerHTML = '<div class="text-center py-8 text-red-500">Error loading rental details.</div>';
        });
    });
  });
  
  // Pay rent functionality
  document.querySelectorAll('.pay-rent-btn').forEach(button => {
    button.addEventListener('click', function() {
      const rentalId = this.getAttribute('data-rental-id');
      
      // Show loading state
      payModalContent.innerHTML = '<div class="text-center py-8"><div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-blue-500"></div></div>';
      payModal.classList.remove('hidden');
      
      // Fetch rental details for payment
      fetch(`/client/applications/details/${rentalId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Debug: Log the application data to see what's being returned
            console.log('Application data:', data.application);
            
            // Use actual property data for rent and deposit instead of placeholders
            // Assuming the monthly rent comes from the property data
            const monthlyRentValue = data.application.property_price ? parseFloat(data.application.property_price) : 0;
            const monthlyRent = monthlyRentValue ? '₱' + monthlyRentValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
            
            // Security deposit should be equal to 1 month's rent (same as apartment price)
            const securityDeposit = monthlyRentValue ? '₱' + monthlyRentValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
            
            // Reservation fee is 15% of monthly rent
            const reservationFeeValue = monthlyRentValue * 0.15;
            const reservationFee = monthlyRentValue ? '₱' + reservationFeeValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
            
            // Total amount is security deposit + first month's rent + reservation fee
            const totalAmountValue = monthlyRentValue * 2 + reservationFeeValue;
            const totalAmount = monthlyRentValue ? '₱' + totalAmountValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
            
            // Format move-in date
            let formattedMoveInDate = 'N/A';
            if (data.application.move_in_date) {
              const moveInDate = new Date(data.application.move_in_date);
              if (!isNaN(moveInDate.getTime())) {
                formattedMoveInDate = moveInDate.toLocaleDateString('en-US', { 
                  month: 'short', 
                  day: 'numeric', 
                  year: 'numeric' 
                });
              }
            }
            
            // Get GCash details with proper fallbacks
            const gcashName = data.application.admin_gcash_name || 'N/A';
            const gcashNumber = data.application.admin_gcash_number || 'N/A';
            
            // Ensure the QR code URL is properly formatted
            let gcashQrCode = '';
            let showQrCode = false;
            
            if (data.application.gcash_qr_code) {
                // Construct the full path for the admin QR code
                gcashQrCode = '/storage/admin_qr_code/' + data.application.gcash_qr_code;
                showQrCode = true;
            }
            
            // Debug: Log the QR code status
            console.log('Show QR Code:', showQrCode);
            console.log('QR Code URL:', gcashQrCode);
            
            payModalContent.innerHTML = `
              <div class="space-y-6">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                  <h4 class="text-lg font-semibold text-blue-800 mb-2">Payment Information</h4>
                  <div class="space-y-2 text-sm">
                    <p><span class="font-medium">Move-in Date:</span> ${formattedMoveInDate}</p>
                    <p><span class="font-medium">Amount Due:</span> ${monthlyRent}</p>
                  </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                  <h4 class="text-lg font-semibold text-gray-800 mb-3">Payment Method</h4>
                  <div class="space-y-3">
                    <div class="flex space-x-4">
                      <label class="inline-flex items-center">
                        <input type="radio" name="paymentMethod" value="gcash" class="form-radio text-green-600" checked />
                        <span class="ml-2">GCash</span>
                      </label>
                      <label class="inline-flex items-center">
                        <input type="radio" name="paymentMethod" value="bank_transfer" class="form-radio text-green-600" />
                        <span class="ml-2">Bank Transfer</span>
                      </label>
                    </div>
                  </div>
                </div>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                  <h6 class="font-semibold text-blue-800 mb-2">GCash Payment Instructions</h6>
                  <p class="text-blue-700 text-sm">Please send your payment to the following GCash account:</p>
                  <p id="ownerGcashName" class="text-blue-900 font-bold text-lg mt-1">${gcashName}</p>
                  <p id="ownerGcashNumber" class="text-blue-900 font-bold text-lg mt-1">${gcashNumber}</p>
                  <div id="gcashQrContainer" class="mt-2 ${showQrCode ? '' : 'hidden'}">
                    <img id="ownerGcashQrCode" src="${gcashQrCode || ''}" alt="GCash QR Code" class="w-32 h-32 mx-auto cursor-pointer" onload="console.log('QR Code image loaded successfully')" onerror="console.log('QR Code image failed to load');this.onerror=null;this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgZmlsbD0iI2NjYyIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGRvbWluYW50LWJhc2VsaW5lPSJtaWRkbGUiIGZpbGw9IiM2NjYiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=';document.getElementById('gcashQrContainer').classList.add('hidden');document.getElementById('noQrCodeMessage').classList.remove('hidden');" onclick="showEnlargedImage(this.src)" />
                  </div>
                  <p id="noQrCodeMessage" class="text-blue-700 text-sm mt-2 ${showQrCode ? 'hidden' : ''}">No QR code available</p>
                  <p class="text-blue-700 text-sm mt-2">After payment, please upload your receipt below.</p>
                </div>
                
                <div class="mb-4">
                  <label class="block text-gray-700 font-medium mb-2">GCash Reference Number</label>
                  <input type="text" id="gcashReferenceNumber" name="gcash_reference_number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter your GCash reference number">
                  <p class="text-sm text-gray-500 mt-1">Enter the reference number from your GCash transaction</p>
                </div>
                
                <div class="mb-4">
                  <label class="block text-gray-700 font-medium mb-2">Upload Payment Receipt</label>
                  <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 w-full text-center cursor-pointer hover:border-green-400 transition duration-300" id="paymentReceiptDropzone">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                    <p class="text-gray-600">Drag & drop your receipt here or <span class="text-green-500">browse files</span></p>
                    <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                    <input id="paymentReceipt" name="payment_receipt" type="file" class="hidden" accept="image/*,application/pdf">
                  </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                  <button id="proceed-to-payment-btn" data-application-id="${data.application.application_id}" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200">
                    Pay Now
                  </button>
                </div>
              </div>
            `;
            
            // Add file input click handler for payment receipt
            const paymentReceiptInput = document.getElementById('paymentReceipt');
            if (paymentReceiptInput) {
              const container = paymentReceiptInput.closest('.border-dashed');
              if (container) {
                container.addEventListener('click', () => {
                  paymentReceiptInput.click();
                });
                
                // Add drag and drop functionality
                container.addEventListener('dragover', (e) => {
                  e.preventDefault();
                  container.classList.add('border-green-500', 'bg-green-50');
                });
                
                container.addEventListener('dragleave', () => {
                  container.classList.remove('border-green-500', 'bg-green-50');
                });
                
                container.addEventListener('drop', (e) => {
                  e.preventDefault();
                  container.classList.remove('border-green-500', 'bg-green-50');
                  
                  if (e.dataTransfer.files.length) {
                    paymentReceiptInput.files = e.dataTransfer.files;
                    // Trigger change event to update UI
                    const event = new Event('change', { bubbles: true });
                    paymentReceiptInput.dispatchEvent(event);
                  }
                });
                
                // Update UI when file is selected
                paymentReceiptInput.addEventListener('change', function() {
                  if (this.files.length > 0) {
                    const fileName = this.files[0].name;
                    const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2); // in MB
                    
                    // Update the container UI to show file info
                    const icon = container.querySelector('i');
                    const textElements = container.querySelectorAll('p');
                    
                    if (icon && textElements.length >= 2) {
                      icon.className = 'fas fa-file-alt text-3xl text-green-500 mb-2';
                      textElements[0].innerHTML = `<span class="font-medium">Selected:</span> ${fileName}`;
                      textElements[1].textContent = `Size: ${fileSize} MB`;
                    }
                  }
                });
              }
            }
            
            // Add event listener for proceed to payment button
            document.getElementById('proceed-to-payment-btn').addEventListener('click', function() {
              const applicationId = this.getAttribute('data-application-id');
              const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;
              const paymentReceipt = document.getElementById('paymentReceipt').files[0];
              const gcashReferenceNumber = document.getElementById('gcashReferenceNumber').value;
              
              if (!paymentReceipt) {
                alert('Please upload your payment receipt.');
                return;
              }
              
              // Remove any existing error messages
              const existingErrorMessage = document.getElementById('paymentErrorMessage');
              if (existingErrorMessage) {
                existingErrorMessage.remove();
              }
              
              // Show loading state
              const payButton = this;
              const originalText = payButton.innerHTML;
              payButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...';
              payButton.disabled = true;
              
              // Prepare form data
              const formData = new FormData();
              formData.append('payment_receipt', paymentReceipt);
              formData.append('gcash_reference_number', gcashReferenceNumber);
              
              // Send AJAX request to process payment
              fetch(`/client/applications/process-payment/${applicationId}`, {
                method: 'POST',
                headers: {
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
              })
              .then(response => response.json())
              .then(data => {
                if (data.success) {
                  // Show success message
                  payModalContent.innerHTML = `
                    <div class="space-y-6">
                      <div class="text-center">
                        <div class="mx-auto bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mb-4">
                          <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                          </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Payment Successful!</h3>
                        <p class="text-gray-600">Your payment has been processed successfully!</p>
                      </div>
                      
                      <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h4 class="font-medium text-green-800 mb-2">Payment Details</h4>
                        <div class="space-y-1 text-sm">
                          <p><span class="text-gray-600">Application ID:</span> ${applicationId}</p>
                          <p><span class="text-gray-600">Amount:</span> ${monthlyRent}</p>
                          <p><span class="text-gray-600">GCash Number:</span> ${gcashNumber}</p>
                          <p><span class="text-gray-600">Reference Number:</span> ${gcashReferenceNumber || 'N/A'}</p>
                          <p><span class="text-gray-600">Status:</span> <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending Admin Verification</span></p>
                        </div>
                      </div>
                      
                      <div class="flex justify-end space-x-3 pt-4">
                        <button id="close-success-modal" type="button" onclick="document.getElementById('pay-rent-modal').classList.add('hidden');" class="px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
                          Close
                        </button>
                      </div>
                    </div>
                  `;
                  
                  // Reload the page after a short delay to show updated status
                  setTimeout(() => {
                    location.reload();
                  }, 2000);
                } else {
                  // Show error message
                  const errorMessage = document.createElement('div');
                  errorMessage.className = 'hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4';
                  errorMessage.id = 'paymentErrorMessage';
                  errorMessage.innerHTML = '<strong class="font-bold">Error! </strong><span class="block sm:inline" id="paymentErrorMessageText">Error processing payment: ' + data.message + '</span>';
                  
                  // Insert error message before the payment button
                  const paymentButton = document.getElementById('proceed-to-payment-btn');
                  paymentButton.parentNode.insertBefore(errorMessage, paymentButton);
                  
                  // Show the error message
                  errorMessage.classList.remove('hidden');
                  
                  // Scroll to error message
                  errorMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                  
                  // Reset button
                  payButton.innerHTML = originalText;
                  payButton.disabled = false;
                }
              })
              .catch(error => {
                console.error('Error:', error);
                
                // Create error message element
                const errorMessage = document.createElement('div');
                errorMessage.className = 'hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4';
                errorMessage.id = 'paymentErrorMessage';
                errorMessage.innerHTML = '<strong class="font-bold">Error! </strong><span class="block sm:inline" id="paymentErrorMessageText">An error occurred while processing your payment.</span>';
                
                // Insert error message before the payment button
                const paymentButton = document.getElementById('proceed-to-payment-btn');
                paymentButton.parentNode.insertBefore(errorMessage, paymentButton);
                
                // Show the error message
                errorMessage.classList.remove('hidden');
                
                // Scroll to error message
                errorMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                
                // Reset button
                payButton.innerHTML = originalText;
                payButton.disabled = false;
              });
            });
          } else {
            payModalContent.innerHTML = '<div class="text-center py-8 text-red-500">Error loading payment details.</div>';
          }
        })
        .catch(error => {
          console.error('Error:', error);
          payModalContent.innerHTML = '<div class="text-center py-8 text-red-500">Error loading payment details.</div>';
        });
    });
  });
});

// Function to show enlarged GCash QR code image
function showEnlargedImage(imageSrc) {
  // Create modal elements if they don't exist
  let modal = document.getElementById('enlargedImageModal');
  let enlargedImage = document.getElementById('enlargedImage');
  
  if (!modal) {
    // Create modal container
    modal = document.createElement('div');
    modal.id = 'enlargedImageModal';
    modal.className = 'fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden';
    
    // Create modal content
    const modalContent = document.createElement('div');
    modalContent.className = 'relative';
    
    // Create close button
    const closeButton = document.createElement('button');
    closeButton.className = 'absolute top-4 right-4 text-white bg-black bg-opacity-50 rounded-full p-2 hover:bg-opacity-75';
    closeButton.innerHTML = `
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
      </svg>
    `;
    closeButton.onclick = function() {
      modal.classList.add('hidden');
    };
    
    // Create image element
    enlargedImage = document.createElement('img');
    enlargedImage.id = 'enlargedImage';
    enlargedImage.alt = 'Enlarged Image';
    enlargedImage.className = 'max-w-screen-md max-h-screen-md';
    
    // Assemble modal
    modalContent.appendChild(closeButton);
    modalContent.appendChild(enlargedImage);
    modal.appendChild(modalContent);
    document.body.appendChild(modal);
    
    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
      if (e.target === this) {
        modal.classList.add('hidden');
      }
    });
  }
  
  // Set image source and show modal
  document.getElementById('enlargedImage').src = imageSrc;
  document.getElementById('enlargedImageModal').classList.remove('hidden');
}
</script>

