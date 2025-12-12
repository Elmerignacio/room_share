<x-layout />
<x-Owner.sidebar />

<?php
// Helper functions for status display
function getStatusText($status) {
    $statusTexts = [
        'pending' => 'Pending',
        'reserved' => 'Reserved',
        'confirmed' => 'Confirmed',
        'active' => 'Active',
        'Active Tenant' => 'Active Tenant',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'rejected' => 'Rejected'
    ];
    return $statusTexts[$status] ?? ucfirst($status);
}

function getStatusClass($status) {
    $statusClasses = [
        'pending' => 'bg-yellow-900/50 text-yellow-400',
        'reserved' => 'bg-teal-900/50 text-teal-400',
        'confirmed' => 'bg-green-900/50 text-green-400',
        'active' => 'bg-blue-900/50 text-blue-400',
        'Active Tenant' => 'bg-blue-900/50 text-blue-400',
        'completed' => 'bg-green-900/50 text-green-400',
        'cancelled' => 'bg-red-900/50 text-red-400',
        'rejected' => 'bg-red-900/50 text-red-400'
    ];
    return $statusClasses[$status] ?? 'bg-gray-700 text-gray-300';
}

// Helper function to get payment status text and class
function getPaymentStatusText($status) {
    $statusTexts = [
        'pending' => 'Pending',
        'pending_verification' => 'Pending Verification',
        'paid' => 'Paid',
        'rejected' => 'Rejected'
    ];
    return $statusTexts[$status] ?? ucfirst($status);
}

function getPaymentStatusClass($status) {
    $statusClasses = [
        'pending' => 'bg-yellow-900/50 text-yellow-400',
        'pending_verification' => 'bg-yellow-900/50 text-yellow-500 font-medium',
        'paid' => 'bg-green-900/50 text-green-400',
        'rejected' => 'bg-red-900/50 text-red-400'
    ];
    return $statusClasses[$status] ?? 'bg-gray-700 text-gray-300';
}
?>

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
        backdrop-filter: blur(10px);
        background-color: rgba(0, 0, 0, 0.7);
    }
    
    .modal-container.show {
        display: flex;
    }
    
    .modal-content {
        transform: scale(0.95);
        transition: all 0.3s ease-out;
        max-height: 90vh;
        overflow-y: auto;
        margin: 0;
        width: 100%;
        max-width: 64rem;
        background: rgba(30, 41, 59, 0.8);
        border-radius: 1rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        padding: 1.5rem;
        border: 1px solid rgba(56, 189, 248, 0.2);
        backdrop-filter: blur(12px);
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
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid rgba(56, 189, 248, 0.1);
        backdrop-filter: blur(10px);
    }
    
    .data-card:hover {
        transform: translateY(-2px);
        border-color: rgba(56, 189, 248, 0.3);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
    }
    
    .status-indicator {
        width: 12px;
        height: 12px;
    }
    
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
    
    /* Dashboard-style cards */
    .stat-card {
        background: rgba(30, 41, 59, 0.5);
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(56, 189, 248, 0.1);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: rgba(56, 189, 248, 0.3);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4);
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(90deg, #38bdf8, #0ea5e9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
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
    }
    
    .btn-view:hover {
        background: rgba(59, 130, 246, 0.1);
        border-color: rgba(59, 130, 246, 0.5);
        transform: translateY(-1px);
    }
    
    /* Responsive modal adjustments */
    @media (max-width: 768px) {
        .modal-container {
            padding: 0.5rem;
        }
        
        .modal-content {
            max-height: 95vh;
            padding: 1rem;
        }
    }
    
    /* Additional padding for modal headers and footers */
    .modal-header {
        padding: 1rem 0 0.5rem 0;
    }
    
    .modal-footer {
        padding: 1rem 0 0 0;
    }
    
    /* Add some padding to the modal body */
    .modal-body {
        padding: 1rem 0;
    }
    
    /* Gradient text */
    .gradient-text {
        background: linear-gradient(90deg, #38bdf8, #0ea5e9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Search bar */
    .search-bar {
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        color: #e2e8f0;
        width: 100%;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    
    .search-bar:focus {
        outline: none;
        border-color: #38bdf8;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
    }
    
    .search-bar::placeholder {
        color: #94a3b8;
    }
</style>

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white">
    <x-header />

    <div class="mt-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
            All Rental Contracts
        </h1>
        <p class="text-gray-400 mt-2">View and manage all rental agreements across the platform in one consolidated view</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-cyan-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Contracts</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">
                        {{ isset($rentals) ? count($rentals) : 0 }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-cyan-500/10">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-green-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Active Rentals</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">
                        {{ isset($rentals) ? $rentals->where('status', 'Active Tenant')->count() : 0 }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-green-500/10">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-blue-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Pending Approvals</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-500">
                        {{ isset($rentals) ? $rentals->where('status', 'pending')->count() : 0 }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-blue-500/10">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-yellow-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">This Month</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 to-orange-500">
                        {{ isset($rentals) ? $rentals->where('created_at', '>=', now()->startOfMonth())->count() : 0 }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-yellow-500/10">
                    <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Rentals Table -->
    <div class="mt-8 futuristic-card">
        <div class="px-6 py-5 border-b border-gray-700">
            <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                Rental Contracts
            </h2>
        </div>
        
        <div class="p-6">
            <div class="mb-4">
                <div class="relative">
                    <div class="absolute left-3 top-3 text-cyan-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" placeholder="Search contracts..."
                        class="w-full md:w-80 pl-10 pr-4 py-3 bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300"/>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left divide-y divide-gray-700 futuristic-table">
                    <thead class="bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Tenant</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Owner</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Apartment</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Rent</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Start Date</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">End Date</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-transparent divide-y divide-gray-700">
                        @if(isset($rentals) && count($rentals) > 0)
                            @foreach($rentals as $rental)
                            <tr class="hover:bg-cyan-900/20 transition-all duration-300 cursor-pointer rental-row" data-rental-id="{{ $rental->booking_id }}">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-base font-bold text-gray-200">{{ $rental->client_name }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-base text-gray-300">{{ $rental->client_email }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-base text-gray-300">{{ $rental->client_profile_phone ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-base text-gray-300">{{ $rental->owner_name ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-700 text-white">
                                        {{ $rental->property_name }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-base text-gray-300">
                                        @if($rental->rental_type === 'Daily rentals')
                                            ₱{{ number_format($rental->total_amount / 30, 2) }}
                                        @else
                                            ₱{{ number_format($rental->total_amount, 2) }}
                                        @endif
                                        <span class="text-xs text-gray-500">
                                            /{{ $rental->rental_type === 'Daily rentals' ? 'night' : 'month' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-base text-gray-300">{{ \Carbon\Carbon::parse($rental->move_in_date)->format('n/j/Y') }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    @php
                                        $startDate = \Carbon\Carbon::parse($rental->move_in_date);
                                        if($rental->rental_type === 'Daily rentals') {
                                            $endDate = $startDate->copy()->addDays($rental->duration_months);
                                        } else {
                                            // Fix: Include the move-in date as the first month by adding (duration_months - 1) months
                                            $endDate = $startDate->copy()->addMonths($rental->duration_months - 1);
                                        }
                                    @endphp
                                    <div class="text-base text-gray-300">{{ $endDate->format('n/j/Y') }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    @if($rental->status === 'Active Tenant')
                                        <div class="flex items-center space-x-2">
                                            <span class="px-2 py-1 text-xs rounded-full {{ getStatusClass($rental->status) }}">
                                                {{ getStatusText($rental->status) }}
                                            </span>
                                            <button onclick="event.stopPropagation(); openContractModal('{{ $rental->booking_id }}')" class="text-blue-400 hover:text-blue-300 text-xs font-medium">
                                                View Contract
                                            </button>
                                        </div>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full {{ getStatusClass($rental->status) }}">
                                            {{ getStatusText($rental->status) }}
                                        </span>
                                    @endif
                                </td>                            </tr>
                            @endforeach
                        @else
                            <tr class="border-t">
                                <td colspan="10" class="py-8 px-6 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                        <h3 class="text-lg font-medium text-gray-300">No rental contracts found</h3>
                                        <p class="mt-1 text-sm text-gray-500">There are currently no rental contracts to display.</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Contract Modal -->
<div id="contractModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-green-500 to-teal-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Rental Agreement Contract</h3>
        <button onclick="closeContractModal()" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="contractContent" class="space-y-6">
        <!-- Property Information -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">1</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Property Information</h4>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 font-medium mb-2">Property Name</label>
                <p id="contractPropertyName" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Location</label>
                <p id="contractPropertyLocation" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Contract Terms -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">2</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Contract Terms</h4>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-gray-700 font-medium mb-2">Move-in Date</label>
                <p id="contractMoveInDate" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Contract Duration</label>
                <p id="contractDuration" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Number of Occupants</label>
                <p id="contractOccupants" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Monthly Rent</label>
              <p id="contractMonthlyRent" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Security Deposit</label>
              <p id="contractSecurityDeposit" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Reservation Fee (15%)</label>
              <p id="contractReservationFee" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-lg"></p>
            </div>
          </div>
        </div>
        
        <!-- Terms and Conditions -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">3</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Terms and Conditions</h4>
            </div>
          </div>
          
          <div class="bg-gray-50 p-4 rounded-lg">
            <div class="prose max-w-none">
              <h5 class="font-semibold text-gray-800">General Terms</h5>
              <ul class="list-disc list-inside space-y-2 text-gray-700">
                <li>This agreement is made between the landlord and tenant for the rental of the described property.</li>
                <li>The tenant agrees to occupy the property for residential purposes only.</li>
                <li>The tenant agrees to maintain the property in a clean and tidy condition.</li>
                <li>No alterations or improvements may be made without the landlord's written consent.</li>
                <li>All keys and security devices must be returned upon termination of the lease.</li>
              </ul>
              
              <h5 class="font-semibold text-gray-800 mt-4">Payment Terms</h5>
              <p class="text-gray-700">Rent is due on the 1st day of each month. Late payments will incur a penalty of 5% per month. Security deposit will be refunded within 30 days after move-out, less any deductions. Tenant is responsible for all utilities unless otherwise specified.</p>
              
              <h5 class="font-semibold text-gray-800 mt-4">Termination</h5>
              <p class="text-gray-700">This lease may be terminated by either party with 30 days written notice. Landlord may terminate with immediate notice for non-payment of rent or violation of terms. Tenant may terminate early with 60 days notice and payment of one month's rent as penalty.</p>
            </div>
          </div>
        </div>
        
        <!-- Signature Section (Only visible for Active Tenants) -->
        <div id="signatureSection" class="mb-6 hidden">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">4</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Signatures</h4>
            </div>
          </div>
          
          <div class="bg-gray-50 p-4 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Tenant Signature -->
              <div>
                <h5 class="font-semibold text-gray-800 mb-2">Tenant Signature</h5>
                <div class="border border-gray-300 rounded-lg p-4 h-32 flex items-center justify-center bg-white">
                  <div id="tenantSignatureDisplay" class="text-gray-500 text-center">
                    No signature provided
                  </div>
                </div>
                <p class="text-sm text-gray-600 mt-2">Signed on: <span id="tenantSignatureDate">N/A</span></p>
              </div>
              
              <!-- Landlord Signature -->
              <div>
                <h5 class="font-semibold text-gray-800 mb-2">Landlord Signature</h5>
                <div class="border border-gray-300 rounded-lg p-4 h-32 flex items-center justify-center bg-white">
                  <div id="landlordSignatureDisplay" class="text-gray-500 text-center">
                    No signature provided
                  </div>
                </div>
                <p class="text-sm text-gray-600 mt-2">Signed on: <span id="landlordSignatureDate">N/A</span></p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Success Message (outside payment section) -->
        <div id="contractSuccessMessage" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
          <strong class="font-bold">Success! </strong>
          <span class="block sm:inline">Your contract has been accepted successfully! Please proceed with payment below.</span>
        </div>
        
        <!-- Error Message (outside payment section) -->
        <div id="contractErrorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
          <strong class="font-bold">Error! </strong>
          <span class="block sm:inline" id="contractErrorMessageText">There was an error accepting your contract.</span>
        </div>
        
        <!-- Acceptance and Payment -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">4</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Acceptance and Payment</h4>
            </div>
          </div>
          
          <div class="bg-gray-50 p-4 rounded-lg">
            <div class="space-y-4">
              <div class="flex items-start">
                <input type="checkbox" id="contractAcceptTerms" class="mt-1 mr-3" checked>
                <label for="contractAcceptTerms" class="text-gray-700">I have read and agree to the terms and conditions outlined above. I understand my obligations as a tenant and agree to abide by all rules and regulations.</label>
              </div>
              
              <div id="paymentSection" class="hidden">
                <div class="border-t border-gray-300 pt-4 mt-4">
                  <h5 class="font-semibold text-gray-800 mb-3">Payment Details</h5>
                  
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                      <label class="block text-gray-700 font-medium mb-2">Security Deposit</label>
                      <p id="paymentSecurityDeposit" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold"></p>
                    </div>
                    
                    <div>
                      <label class="block text-gray-700 font-medium mb-2">First Month's Rent</label>
                      <p id="paymentFirstMonthRent" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold"></p>
                    </div>
                  </div>
                  
                  <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Reservation Fee (15%)</label>
                    <p id="paymentReservationFee" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold"></p>
                    <p class="text-sm text-gray-600 mt-1">This fee is required to secure your reservation for future move-in dates.</p>
                  </div>
                  
                  <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Total Amount Due</label>
                    <p id="paymentTotalAmount" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-lg"></p>
                  </div>
                  
                  <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Payment Method</label>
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
                  
                  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <h6 class="font-semibold text-blue-800 mb-2">GCash Payment Instructions</h6>
                    <p class="text-blue-700 text-sm">Please send your payment to the following GCash account:</p>
                    <p id="ownerGcashName" class="text-blue-900 font-bold text-lg mt-1">N/A</p>
                    <p id="ownerGcashNumber" class="text-blue-900 font-bold text-lg mt-1">N/A</p>
                    <div id="gcashQrContainer" class="mt-2 hidden">
                      <img id="ownerGcashQrCode" src="" alt="GCash QR Code" class="w-32 h-32 mx-auto" onload="console.log('QR Code image loaded successfully')" onerror="console.log('QR Code image failed to load');this.onerror=null;this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgZmlsbD0iI2NjYyIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGRvbWluYW50LWJhc2VsaW5lPSJtaWRkbGUiIGZpbGw9IiM2NjYiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=';document.getElementById('gcashQrContainer').classList.add('hidden');document.getElementById('noQrCodeMessage').classList.remove('hidden');" />
                    </div>
                    <p id="noQrCodeMessage" class="text-blue-700 text-sm mt-2">No QR code available</p>
                    <p class="text-blue-700 text-sm mt-2">After payment, please upload your receipt below.</p>
                  </div>
                  
                  <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">GCash Reference Number</label>
                    <input type="text" id="gcashReferenceNumber" name="gcash_reference_number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter your GCash reference number">
                    <p class="text-sm text-gray-500 mt-1">Enter the reference number from your GCash transaction</p>
                  </div>
                  
                  <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Upload Payment Receipt</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 w-full text-center cursor-pointer hover:border-green-400 transition duration-300">
                      <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                      <p class="text-gray-600">Drag & drop your receipt here or <span class="text-green-500">browse files</span></p>
                      <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                      <input id="paymentReceipt" name="payment_receipt" type="file" class="hidden" accept="image/*,application/pdf">
                    </div>
                  </div>
                  
                  <!-- Payment success and error messages will be shown here -->
                  <div id="paymentSuccessMessage" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Success! </strong>
                    <span class="block sm:inline">Your payment has been processed successfully!</span>
                  </div>
                  
                  <div id="paymentErrorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Error! </strong>
                    <span class="block sm:inline" id="paymentErrorMessageText">There was an error processing your payment.</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 pt-4">
          <button type="button" onclick="closeContractModal()" class="px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
            Cancel
          </button>
          <button id="exportPdfBtn" type="button" onclick="exportContractAsPdf()" class="hidden px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-medium rounded-lg hover:from-red-600 hover:to-red-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
            Export as PDF
          </button>
          <button id="acceptContractBtn" type="button" onclick="acceptContract()" class="px-6 py-3 bg-gradient-to-r from-green-500 to-teal-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-teal-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
            Accept Contract
          </button>
          <button id="payNowBtn" type="button" onclick="submitPayment()" class="hidden px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-medium rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
            Pay Now
          </button>
          <button id="saveLandlordSignatureBtn" type="button" onclick="saveLandlordSignatureToServer()" class="hidden px-6 py-3 bg-gradient-to-r from-green-500 to-teal-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-teal-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
            Save Landlord Signature
          </button>
        </div>
      </div>    </div>
  </div>
</div><!-- View Rental Details Modal -->
<div id="view-rental-modal" class="modal-container">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">Rental Contract Details</h3>
            <button id="close-view-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>
        <div id="rental-details-content" class="mb-6 modal-body">
            <!-- Rental details will be loaded here -->
        </div>
        <div class="flex justify-end pt-4 border-t border-gray-700 modal-footer">
            <button id="close-view-details" class="px-6 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-600 transition duration-200">
                Close
            </button>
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
                    const rentalId = this.getAttribute('data-rental-id');
                    showRentalDetailsModal(rentalId);
                });
            });
            
            // Make entire row clickable
            const rentalRows = document.querySelectorAll('.rental-row');
            
            rentalRows.forEach(row => {
                row.addEventListener('click', function(e) {
                    // Prevent triggering when clicking on interactive elements inside the row
                    if (e.target.tagName === 'BUTTON' || e.target.tagName === 'A') {
                        return;
                    }
                    
                    const rentalId = this.getAttribute('data-rental-id');
                    showRentalDetailsModal(rentalId);
                });
            });
            
            // Function to show rental details modal
            function showRentalDetailsModal(rentalId) {
                // Show loading state
                document.getElementById('rental-details-content').innerHTML = '<p class="text-center py-4 text-gray-400">Loading rental details...</p>';
                const viewModal = document.getElementById('view-rental-modal');
                viewModal.classList.add('show');
                
                // Fetch rental details and display in modal
                fetch(`/owner/applications/details/${rentalId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            if (!data.application) {
                                document.getElementById('rental-details-content').innerHTML = '<p class="text-red-500 text-center py-4">No rental data received.</p>';
                                return;
                            }
                            
                            document.getElementById('rental-details-content').innerHTML = `
<div class="bg-gray-800/50 rounded-xl shadow-sm border border-gray-700 overflow-hidden">
    <div class="bg-gradient-to-r from-blue-900/30 to-indigo-900/30 px-6 py-4 border-b border-gray-700">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-200">Rental Contract Details</h3>
                <p class="text-sm text-gray-400 mt-1">Reference ID: ${rentalId}</p>
            </div>
            <div class="mt-3 md:mt-0">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${getStatusClass(data.application.status)}">
                    ${getStatusText(data.application.status)}
                </span>
            </div>
        </div>
    </div>
    
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Client Information -->
            <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-gray-700">Tenant Information</h4>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-blue-900/30 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Full Name</p>
                            <p class="font-medium text-gray-200">${data.application.client_name || 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-purple-900/30 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Email Address</p>
                            <p class="font-medium text-gray-200">${data.application.client_email || 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-green-500/20 p-2 rounded-lg border border-green-500/30">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Phone Number</p>
                            <p class="font-medium text-gray-200">${data.application.client_profile_phone || 'N/A'}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Property Information -->
            <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-gray-700">Property Information</h4>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-yellow-900/30 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Apartment</p>
                            <p class="font-medium text-gray-200">${data.application.property_name || 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-red-900/30 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Location</p>
                            <p class="font-medium text-gray-200">${data.application.property_location || 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-indigo-900/30 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Move-in Date</p>
                            <p class="font-medium text-gray-200">${data.application.move_in_date ? new Date(data.application.move_in_date).toLocaleDateString() : 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-pink-900/30 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Duration</p>
                            <p class="font-medium text-gray-200">${getDurationText(data.application.contract_duration, data.application.rental_type)}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Rental Summary -->
            <div class="lg:col-span-2 bg-gradient-to-br from-blue-900/20 to-indigo-900/20 rounded-lg p-5 border border-blue-800/30">
                <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-blue-800/30">Rental Summary</h4>
              
                
                <!-- Per-unit price display -->
                <div class="mt-4 p-4 bg-gray-800/30 rounded-lg border border-gray-700">
                    <p class="text-sm text-gray-400">Rate</p>
                    <p class="text-lg font-bold text-gray-200">
                        ₱${getRentalRate(data.application.total_amount, data.application.rental_type)}
                        <span class="text-sm text-gray-400">/${getRentalUnit(data.application.rental_type)}</span>
                    </p>
                </div>
                
                <!-- Additional Information -->
                <div class="mt-5 pt-5 border-t border-blue-800/30">
                    <h5 class="font-medium text-gray-200 mb-3">Additional Information</h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <p class="text-sm text-gray-400">Number of Guests</p>
                            <p class="font-medium text-gray-200">${data.application.number_of_occupants || 'N/A'}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
`;
                        } else {
                            document.getElementById('rental-details-content').innerHTML = `<p class="text-red-500 text-center py-4">Error loading rental details: ${data.message || 'Unknown error'}</p>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching rental details:', error);
                        document.getElementById('rental-details-content').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the rental details: ${error.message || 'Unknown error'}</p>`;
                    });
            }
            
            // Close modal handlers
            document.getElementById('close-view-modal').addEventListener('click', function() {
                document.getElementById('view-rental-modal').classList.remove('show');
            });
            
            document.getElementById('close-view-details').addEventListener('click', function() {
                document.getElementById('view-rental-modal').classList.remove('show');
            });
            
            // Close modals when clicking outside
            document.getElementById('view-rental-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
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
                    'Active Tenant': 'Active Tenant',
                    'completed': 'Completed',
                    'cancelled': 'Cancelled',
                    'rejected': 'Rejected'
                };
                return statusTexts[status] || (status && status.charAt(0) ? status.charAt(0).toUpperCase() + status.slice(1) : 'N/A');
            }
            
            function getStatusClass(status) {
                const statusClasses = {
                    'pending': 'bg-yellow-900/50 text-yellow-400',
                    'reserved': 'bg-teal-900/50 text-teal-400',
                    'confirmed': 'bg-green-900/50 text-green-400',
                    'active': 'bg-blue-900/50 text-blue-400',
                    'Active Tenant': 'bg-blue-900/50 text-blue-400',
                    'completed': 'bg-green-900/50 text-green-400',
                    'cancelled': 'bg-red-900/50 text-red-400',
                    'rejected': 'bg-red-900/50 text-red-400'
                };
                return statusClasses[status] || 'bg-gray-700 text-gray-300';
            }
            
            // Helper function to get payment status text and class
            function getPaymentStatusText(status) {
                const statusTexts = {
                    'pending': 'Pending',
                    'pending_verification': 'Pending Verification',
                    'paid': 'Paid',
                    'rejected': 'Rejected'
                };
                return statusTexts[status] || (status && status.charAt(0) ? status.charAt(0).toUpperCase() + status.slice(1) : 'N/A');
            }
            
            function getPaymentStatusClass(status) {
                const statusClasses = {
                    'pending': 'bg-yellow-900/50 text-yellow-400',
                    'pending_verification': 'bg-yellow-900/50 text-yellow-500 font-medium',
                    'paid': 'bg-green-900/50 text-green-400',
                    'rejected': 'bg-red-900/50 text-red-400'
                };
                return statusClasses[status] || 'bg-gray-700 text-gray-300';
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
            
            // Helper function to get rental unit based on rental type
            function getRentalUnit(rentalType) {
                if (rentalType === 'Daily rentals') {
                    return 'night';
                } else {
                    return 'month';
                }
            }
            
            // Helper function to get rental rate based on rental type
            function getRentalRate(totalAmount, rentalType) {
                if (!totalAmount) return '0.00';
                
                if (rentalType === 'Daily rentals') {
                    return (parseFloat(totalAmount) / 30).toFixed(2);
                } else {
                    return parseFloat(totalAmount).toFixed(2);
                }
            }
        }, 100); // End of setTimeout
    }
</script>

<script>
    // Function to open the contract modal
    function openContractModal(applicationId) {
        // Reset form and hide messages
        document.getElementById('paymentSection').classList.add('hidden');
        document.getElementById('contractSuccessMessage').classList.add('hidden');
        document.getElementById('contractErrorMessage').classList.add('hidden');
        document.getElementById('acceptContractBtn').classList.remove('hidden');
        document.getElementById('payNowBtn').classList.add('hidden');
        document.getElementById('exportPdfBtn').classList.add('hidden');
        
        // Fetch application details
        fetch(`/owner/applications/details/${applicationId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Debug: Log the application data to see what we're receiving
                    console.log('Application data:', data.application);
                    
                    // Populate contract with application data
                    document.getElementById('contractPropertyName').textContent = data.application.property_name || 'N/A';
                    document.getElementById('contractPropertyLocation').textContent = data.application.property_location || 'N/A';
                    document.getElementById('contractMoveInDate').textContent = data.application.move_in_date ? new Date(data.application.move_in_date).toLocaleDateString() : 'N/A';
                    document.getElementById('contractDuration').textContent = data.application.contract_duration ? data.application.contract_duration + ' months' : 'N/A';
                    document.getElementById('contractOccupants').textContent = data.application.number_of_occupants || 'N/A';
                    
                    // Use actual property data for rent and deposit instead of placeholders
                    // Assuming the monthly rent comes from the property data
                    const monthlyRentValue = data.application.total_amount ? parseFloat(data.application.total_amount) : 0;
                    const monthlyRent = monthlyRentValue ? '₱' + monthlyRentValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
                    
                    // Security deposit should be equal to 1 month's rent (same as apartment price)
                    const securityDeposit = monthlyRentValue ? '₱' + monthlyRentValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
                    
                    // Reservation fee is 15% of monthly rent
                    const reservationFeeValue = monthlyRentValue * 0.15;
                    const reservationFee = monthlyRentValue ? '₱' + reservationFeeValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
                    
                    // Total amount is security deposit + first month's rent + reservation fee
                    const totalAmountValue = monthlyRentValue * 2 + reservationFeeValue;
                    const totalAmount = monthlyRentValue ? '₱' + totalAmountValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
                    
                    document.getElementById('contractMonthlyRent').textContent = monthlyRent;
                    document.getElementById('contractSecurityDeposit').textContent = securityDeposit;
                    document.getElementById('contractReservationFee').textContent = reservationFee;
                    document.getElementById('paymentSecurityDeposit').textContent = securityDeposit;
                    document.getElementById('paymentFirstMonthRent').textContent = monthlyRent;
                    document.getElementById('paymentReservationFee').textContent = reservationFee;
                    document.getElementById('paymentTotalAmount').textContent = totalAmount;
                    
                    // Store application ID for later use
                    document.getElementById('contractModal').setAttribute('data-application-id', applicationId);
                    
                    // Check application status and show appropriate buttons
                    if (data.application.status === 'Active Tenant') {
                        // For Active Tenants, hide acceptance and payment buttons, show PDF export
                        document.getElementById('acceptContractBtn').classList.add('hidden');
                        document.getElementById('exportPdfBtn').classList.remove('hidden');
                        
                        // Show signature section for Active Tenants
                        const signatureSection = document.getElementById('signatureSection');
                        if (signatureSection) {
                            signatureSection.classList.remove('hidden');
                            
                            // Display tenant signature if available
                            const tenantSignatureDisplay = document.getElementById('tenantSignatureDisplay');
                            const tenantSignatureDate = document.getElementById('tenantSignatureDate');
                            
                            if (data.application.tenant_signature) {
                                if (data.application.signature_type === 'draw') {
                                    // Display drawn signature as image from storage path
                                    tenantSignatureDisplay.innerHTML = `<img src="/storage/${data.application.tenant_signature}" alt="Tenant Signature" class="max-h-24">`;
                                } else {
                                    // Display typed signature
                                    tenantSignatureDisplay.textContent = data.application.tenant_signature;
                                }
                                // Set signature date to current date
                                tenantSignatureDate.textContent = new Date().toLocaleDateString();
                            } else {
                                tenantSignatureDisplay.textContent = 'No signature provided';
                                tenantSignatureDate.textContent = 'N/A';
                            }
                            
                            // Display landlord signature if available
                            const landlordSignatureDisplay = document.getElementById('landlordSignatureDisplay');
                            const landlordSignatureDate = document.getElementById('landlordSignatureDate');
                            
                            if (data.application.landlord_signature) {
                                // Display drawn signature as image
                                landlordSignatureDisplay.innerHTML = `<img src="${data.application.landlord_signature}" alt="Landlord Signature" class="max-h-24">`;
                                // Set signature date to current date
                                landlordSignatureDate.textContent = new Date().toLocaleDateString();
                            } else {
                                landlordSignatureDisplay.textContent = 'No signature provided';
                                landlordSignatureDate.textContent = 'N/A';
                            }
                        }                    } else if (data.application.status === 'Contract Accepted') {
                        // For Contract Accepted, hide accept button and show payment section
                        document.getElementById('acceptContractBtn').classList.add('hidden');
                        document.getElementById('payNowBtn').classList.remove('hidden');
                        document.getElementById('paymentSection').classList.remove('hidden');
                        
                        // Hide signature section for non-Active Tenants
                        const signatureSection = document.getElementById('signatureSection');
                        if (signatureSection) {
                            signatureSection.classList.add('hidden');
                        }
                    } else {
                        // Hide signature section for other statuses
                        const signatureSection = document.getElementById('signatureSection');
                        if (signatureSection) {
                            signatureSection.classList.add('hidden');
                        }
                    }
                    
                    // Show the modal
                    document.getElementById('contractModal').classList.remove('hidden');
                } else {
                    alert('Error loading contract details: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while loading the contract details.');
            });
    }    
    // Function to close the contract modal
    function closeContractModal() {
        document.getElementById('contractModal').classList.add('hidden');
    }
    
    // Function to accept the contract
    function acceptContract() {
        const acceptTerms = document.getElementById('contractAcceptTerms');
        if (!acceptTerms.checked) {
            alert('Please agree to the terms and conditions before accepting the contract.');
            return;
        }
        
        const applicationId = document.getElementById('contractModal').getAttribute('data-application-id');
        
        // Show loading state
        const acceptButton = document.getElementById('acceptContractBtn');
        const originalText = acceptButton.innerHTML;
        acceptButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Accepting...';
        acceptButton.disabled = true;
        
        // Send AJAX request to accept contract
        // Note: Contract acceptance is a client function, not owner function
        alert('Contract acceptance is handled by the client. As an owner, you can view contract details but cannot accept contracts.');
        
        // Reset button
        acceptButton.innerHTML = originalText;
        acceptButton.disabled = false;
    }
    
    // Function to submit payment
    function submitPayment() {
        const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;
        const paymentReceipt = document.getElementById('paymentReceipt').files[0];
        const gcashReferenceNumber = document.getElementById('gcashReferenceNumber').value;
        const applicationId = document.getElementById('contractModal').getAttribute('data-application-id');
        
        if (!paymentReceipt) {
            alert('Please upload your payment receipt.');
            return;
        }
        
        // Show loading state
        const payButton = document.getElementById('payNowBtn');
        const originalText = payButton.innerHTML;
        payButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...';
        payButton.disabled = true;
        
        // Payment processing is a client function, not owner function
        alert('Payment processing is handled by the client. As an owner, you can view contract details but cannot process payments.');
        
        // Reset button
        payButton.innerHTML = originalText;
        payButton.disabled = false;
    }
    
    // Function to export contract as PDF
    function exportContractAsPdf() {
        const applicationId = document.getElementById('contractModal').getAttribute('data-application-id');
        
        // Show loading state
        const exportButton = document.getElementById('exportPdfBtn');
        const originalText = exportButton.innerHTML;
        exportButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Exporting...';
        exportButton.disabled = tr  ue;
        
        // Send AJAX request to generate PDF
        fetch(`/owner/applications/export-contract-pdf/${applicationId}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            // Check if the response is successful
            if (response.ok) {
                // Check if the response is a PDF (content-type)
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/pdf')) {
                    // Handle PDF download
                    return response.blob().then(blob => {
                        // Create a temporary download link
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = `rental-contract-${applicationId}.pdf`;
                        document.body.appendChild(a);
                        a.click();
                        
                        // Clean up
                        window.URL.revokeObjectURL(url);
                        document.body.removeChild(a);
                        
                        // Reset button
                        exportButton.innerHTML = originalText;
                        exportButton.disabled = false;
                    });
                } else {
                    // If not a PDF, it might be a JSON error response
                    return response.json().then(data => {
                        throw new Error(data.message || 'An error occurred while exporting the contract as PDF.');
                    });
                }
            } else {
                // Handle HTTP errors
                return response.json().then(data => {
                    throw new Error(data.message || `HTTP error! Status: ${response.status}`);
                }).catch(e => {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error exporting contract as PDF: ' + error.message);
            
            // Reset button
            exportButton.innerHTML = originalText;
            exportButton.disabled = false;
        });
    }
    
    // Function to save landlord signature to server
    function saveLandlordSignatureToServer() {
        // Get application ID
        const applicationId = document.getElementById('contractModal').getAttribute('data-application-id');
        
        // Show loading state
        const saveButton = document.getElementById('saveLandlordSignatureBtn');
        const originalText = saveButton.innerHTML;
        saveButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Saving...';
        saveButton.disabled = true;
        
        // Send AJAX request to save signature
        fetch(`/owner/applications/save-landlord-signature/${applicationId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                signature: '', // Empty signature as we're not implementing the drawing functionality
                signature_type: 'typed'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                document.getElementById('contractSuccessMessage').classList.remove('hidden');
                document.getElementById('contractErrorMessage').classList.add('hidden');
                document.getElementById('contractSuccessMessage').innerHTML = '<strong class="font-bold">Success! </strong><span class="block sm:inline">' + data.message + '</span>';
                
                // Update the landlord signature display
                const landlordSignatureDisplay = document.getElementById('landlordSignatureDisplay');
                landlordSignatureDisplay.textContent = 'Landlord Signature Saved';
                
                // Update signature date
                const landlordSignatureDate = document.getElementById('landlordSignatureDate');
                landlordSignatureDate.textContent = new Date().toLocaleDateString();
                
                // Hide the save button
                document.getElementById('saveLandlordSignatureBtn').classList.add('hidden');
                
                // Reload the page after a short delay to show updated status
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                // Show error message
                document.getElementById('contractErrorMessage').classList.remove('hidden');
                document.getElementById('contractSuccessMessage').classList.add('hidden');
                document.getElementById('contractErrorMessageText').textContent = data.message;
                
                // Reset button
                saveButton.innerHTML = originalText;
                saveButton.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('contractErrorMessage').classList.remove('hidden');
            document.getElementById('contractSuccessMessage').classList.add('hidden');
            document.getElementById('contractErrorMessageText').textContent = 'An error occurred while saving the signature.';
            
            // Reset button
            saveButton.innerHTML = originalText;
            saveButton.disabled = false;
        });
    }
    
    // Close contract modal when clicking outside
    document.getElementById('contractModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeContractModal();
        }
    });
    
</script>
</main>
    
</script>
</main>