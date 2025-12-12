<x-layout />
<x-admin.sidebar />

<script>
// Function to show GCash confirmation modal - defined globally
function showGcashConfirmationModal() {
    console.log('showGcashConfirmationModal called');
    const modal = document.getElementById('gcash-confirmation-modal');
    if (modal) {
        console.log('Modal found, showing it');
        modal.classList.add('show');
    } else {
        console.log('Modal not found');
    }
}
</script>

<?php
// Helper functions for status display
function getStatusText($status) {
    $statusTexts = [
        'pending' => 'Pending for Admin Review',
        'approved' => 'Approved',
        'returned' => 'Returned - Incomplete Requirements'
    ];
    return $statusTexts[$status] ?? ucfirst($status);
}

function getStatusClass($status) {
    $statusClasses = [
        'pending' => 'bg-yellow-900/50 text-yellow-400',
        'approved' => 'bg-green-900/50 text-green-400',
        'returned' => 'bg-orange-900/50 text-orange-400'
    ];
    return $statusClasses[$status] ?? 'bg-gray-700 text-gray-300';
}

// Helper function to get payment status text and class
function getPaymentStatusText($status) {
    $statusTexts = [
        'pending' => 'Pending',
        'pending_verification' => 'Pending Verification',
        'paid' => 'Paid',
        'rejected' => 'Rejected',
        'expired' => 'Expired'
    ];
    return $statusTexts[$status] ?? ucfirst($status);
}

function getPaymentStatusClass($status) {
    $statusClasses = [
        'pending' => 'bg-yellow-900/50 text-yellow-400',
        'pending_verification' => 'bg-yellow-900/50 text-yellow-500 font-medium',
        'paid' => 'bg-green-900/50 text-green-400',
        'rejected' => 'bg-red-900/50 text-red-400',
        'expired' => 'bg-red-900/50 text-red-400'   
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
        table-layout: fixed;
        width: 100%;
    }
    
    .futuristic-table thead {
        background: rgba(30, 41, 59, 0.8);
    }
    
    .futuristic-table th {
        padding: 0.5rem;
        text-align: left;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 0.75rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .futuristic-table td {
        padding: 0.5rem;
        color: #e2e8f0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    /* Allow email column to wrap */
    .email-column {
        white-space: normal;
        word-wrap: break-word;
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
    
    .btn-edit {
        background: rgba(30, 41, 59, 0.8);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: 0.5rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .btn-edit:hover {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.5);
        transform: translateY(-1px);
    }
    
    /* Dashboard-style status badges */
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .status-pending {
        background: rgba(251, 191, 36, 0.2);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.3);
    }
    
    .status-reserved {
        background: rgba(20, 184, 166, 0.2);
        color: #14b8a6;
        border: 1px solid rgba(20, 184, 166, 0.3);
    }
    
    .status-confirmed {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .status-active {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .status-completed {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .status-cancelled {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .status-rejected {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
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
    <x-header :user-data="$userData" />

    <div class="mt-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
            GCash Payment Management
        </h1>
        <p class="text-gray-400 mt-2">Review and verify GCash payments from tenants</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-cyan-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total GCash Payments</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">
                        {{ (isset($applications) ? count($applications) : 0) + (isset($bookings) ? count($bookings) : 0) }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-cyan-500/10">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-green-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Pending Verification</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">
                        {{ (isset($applications) ? $applications->where('status', 'Pending payment')->count() : 0) + (isset($bookings) ? $bookings->where('payment_status', 'pending_verification')->count() : 0) }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-green-500/10">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        {{ (isset($applications) ? $applications->where('created_at', '>=', now()->startOfMonth())->count() : 0) + (isset($bookings) ? $bookings->where('created_at', '>=', now()->startOfMonth())->count() : 0) }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-yellow-500/10">
                    <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-cyan-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Commission</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">
                        @php
                            $totalCommission = 0;
                            if (isset($applications)) {
                                foreach ($applications as $application) {
                                    $rentalType = $application->rental_type ?? '';
                                    $monthlyRent = ($rentalType === 'Daily rentals') ? ($application->property_price / 30) : $application->property_price;
                                    $securityDeposit = $application->security_deposit ?? 0;
                                    $reservationFee = $application->reservation_fee ?? 0;
                                    $totalAmount = $monthlyRent + $securityDeposit + $reservationFee;
                                    $totalCommission += $totalAmount * 0.20;
                                }
                            }
                            if (isset($bookings)) {
                                foreach ($bookings as $booking) {
                                    $rentalType = $booking->rental_type ?? '';
                                    $monthlyRent = ($rentalType === 'Daily rentals') ? ($booking->property_price / 30) : $booking->property_price;
                                    $securityDeposit = $booking->security_deposit ?? 0;
                                    $reservationFee = $booking->reservation_fee ?? 0;
                                    $totalAmount = $monthlyRent + $securityDeposit + $reservationFee;
                                    $totalCommission += $totalAmount * 0.20;
                                }
                            }
                        @endphp
                        ₱{{ number_format($totalCommission, 2) }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-cyan-500/10">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- GCash Payments Table -->
    <div class="mt-8 futuristic-card">
        <div class="px-6 py-5 border-b border-gray-700">
            <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                Pending GCash Payments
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
                    <input type="text" placeholder="Search payments..."
                        class="w-full md:w-80 pl-10 pr-4 py-3 bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300"/>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left divide-y divide-gray-700 futuristic-table">
                    <thead class="bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Client</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Property</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Commission</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Reference #</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Payment Status</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @if(isset($applications) && count($applications) > 0)
                            @foreach($applications as $application)
                            @php
                                $rentalType = $application->rental_type ?? '';
                                $monthlyRent = ($rentalType === 'Daily rentals') ? ($application->property_price / 30) : $application->property_price;
                                // Use actual values from the database instead of calculated defaults
                                $securityDeposit = $application->security_deposit ?? 0;
                                $reservationFee = $application->reservation_fee ?? 0;
                                $totalAmount = $monthlyRent + $securityDeposit + $reservationFee;
                            @endphp
                            <tr class="hover:bg-gray-800/50 transition-colors duration-150 clickable-row" data-application-id="{{ $application->application_id }}" data-type="application" data-monthly-rent="{{ $monthlyRent }}" data-security-deposit="{{ $securityDeposit }}" data-reservation-fee="{{ $reservationFee }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base font-bold text-gray-200">{{ $application->client_name }}</div>
                                    <div class="text-sm text-gray-400">{{ $application->client_email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base font-medium text-gray-200">{{ $application->property_name }}</div>
                                    <div class="text-sm text-gray-400">Application #{{ $application->application_id }}</div>
                                    @if(isset($application->rental_type))
                                        <div class="text-xs text-gray-500 mt-1">{{ $application->rental_type }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base font-bold text-gray-200">₱{{ number_format($totalAmount, 2) }}</div>
                                    <div class="text-xs text-gray-400 mt-1">
                                        (Total: Rent + SD + RF)
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base font-bold text-cyan-400">₱{{ number_format($totalAmount * 0.20, 2) }}</div>
                                    <div class="text-xs text-gray-400 mt-1">
                                        (20% of Total)
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($application->gcash_reference_number)
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-500/20 text-blue-300 border border-blue-500/30">
                                            {{ $application->gcash_reference_number }}
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-700 text-gray-400">
                                            Not provided
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base text-gray-300">{{ $application->created_at ? date('M d, Y', strtotime($application->created_at)) : 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if(isset($application->payment_status))
                                        @if($application->payment_status === 'pending payment')
                                            <span class="px-3 py-1 text-xs rounded-full bg-yellow-500/20 text-yellow-400 font-medium border border-yellow-500/30">
                                                Pending Payment
                                            </span>
                                        @elseif($application->payment_status === 'paid')
                                            <span class="px-3 py-1 text-xs rounded-full bg-green-500/20 text-green-400 font-medium border border-green-500/30">
                                                Paid
                                            </span>
                                        @elseif($application->payment_status === 'rejected')
                                            <span class="px-3 py-1 text-xs rounded-full bg-red-500/20 text-red-400 font-medium border border-red-500/30">
                                                Rejected
                                            </span>
                                        @elseif($application->payment_status === 'landlord confirmation')
                                            <span class="px-3 py-1 text-xs rounded-full bg-purple-500/20 text-purple-400 font-medium border border-purple-500/30">
                                                Landlord Confirmation
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs rounded-full bg-gray-500/20 text-gray-400 font-medium border border-gray-500/30">
                                                {{ ucfirst(str_replace('_', ' ', $application->payment_status)) }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="px-3 py-1 text-xs rounded-full bg-gray-700 text-gray-400">
                                            N/A
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium">
                                    @if($application->payment_status === 'landlord confirmation')
                                        <button class="btn-view approve-btn opacity-50 cursor-not-allowed" data-application-id="{{ $application->application_id }}" data-type="application" disabled>
                                            <i class="fas fa-check-circle mr-1"></i> Approve
                                        </button>
                                        <button class="btn-edit reject-btn ml-2 opacity-50 cursor-not-allowed" data-application-id="{{ $application->application_id }}" data-type="application" disabled>
                                            <i class="fas fa-times-circle mr-1"></i> Reject
                                        </button>
                                    @else
                                        <button class="btn-view approve-btn" data-application-id="{{ $application->application_id }}" data-type="application">
                                            <i class="fas fa-check-circle mr-1"></i> Approve
                                        </button>
                                        <button class="btn-edit reject-btn ml-2" data-application-id="{{ $application->application_id }}" data-type="application">
                                            <i class="fas fa-times-circle mr-1"></i> Reject
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @endif
                        
                        @if(isset($bookings) && count($bookings) > 0)
                            @foreach($bookings as $booking)
                            @php
                                $rentalType = $booking->rental_type ?? '';
                                $monthlyRent = ($rentalType === 'Daily rentals') ? ($booking->property_price / 30) : $booking->property_price;
                                // Use actual values from the database instead of calculated defaults
                                $securityDeposit = $booking->security_deposit ?? 0;
                                $reservationFee = $booking->reservation_fee ?? 0;
                                $totalAmount = $monthlyRent + $securityDeposit + $reservationFee;
                            @endphp
                            <tr class="hover:bg-gray-800/50 transition-colors duration-150 clickable-row" data-booking-id="{{ $booking->booking_id }}" data-type="booking" data-monthly-rent="{{ $monthlyRent }}" data-security-deposit="{{ $securityDeposit }}" data-reservation-fee="{{ $reservationFee }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base font-bold text-gray-200">{{ $booking->client_name }}</div>
                                    <div class="text-sm text-gray-400">{{ $booking->client_email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base font-medium text-gray-200">{{ $booking->property_name }}</div>
                                    <div class="text-sm text-gray-400">Booking #{{ $booking->booking_id }}</div>
                                    @if(isset($booking->rental_type))
                                        <div class="text-xs text-gray-500 mt-1">{{ $booking->rental_type }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base font-bold text-gray-200">₱{{ number_format($totalAmount, 2) }}</div>
                                    <div class="text-xs text-gray-400 mt-1">
                                        (Total: Rent + SD + RF)
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base font-bold text-cyan-400">₱{{ number_format($totalAmount * 0.20, 2) }}</div>
                                    <div class="text-xs text-gray-400 mt-1">
                                        (20% of Total)
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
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
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-base text-gray-300">{{ $booking->created_at ? date('M d, Y', strtotime($booking->created_at)) : 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-900/50 text-green-400 font-medium border border-green-500/30">
                                        Booking
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if(isset($booking->payment_status))
                                        @if($booking->payment_status === 'pending_verification')
                                            <span class="px-3 py-1 text-xs rounded-full bg-yellow-500/20 text-yellow-400 font-medium border border-yellow-500/30">
                                                Pending Verification
                                            </span>
                                        @elseif($booking->payment_status === 'paid')
                                            <span class="px-3 py-1 text-xs rounded-full bg-green-500/20 text-green-400 font-medium border border-green-500/30">
                                                Paid
                                            </span>
                                        @elseif($booking->payment_status === 'rejected')
                                            <span class="px-3 py-1 text-xs rounded-full bg-red-500/20 text-red-400 font-medium border border-red-500/30">
                                                Rejected
                                            </span>
                                        @elseif($booking->payment_status === 'landlord confirmation')
                                            <span class="px-3 py-1 text-xs rounded-full bg-purple-500/20 text-purple-400 font-medium border border-purple-500/30">
                                                Landlord Confirmation
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs rounded-full bg-gray-500/20 text-gray-400 font-medium border border-gray-500/30">
                                                {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="px-3 py-1 text-xs rounded-full bg-gray-700 text-gray-400">
                                            N/A
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium">
                                    @if(isset($booking->payment_status) && $booking->payment_status === 'landlord confirmation')
                                        <button class="btn-view approve-btn opacity-50 cursor-not-allowed" data-booking-id="{{ $booking->booking_id }}" data-type="booking" disabled>
                                            <i class="fas fa-check-circle mr-1"></i> Approve
                                        </button>
                                        <button class="btn-edit reject-btn ml-2 opacity-50 cursor-not-allowed" data-booking-id="{{ $booking->booking_id }}" data-type="booking" disabled>
                                            <i class="fas fa-times-circle mr-1"></i> Reject
                                        </button>
                                    @else
                                        <button class="btn-view approve-btn" data-booking-id="{{ $booking->booking_id }}" data-type="booking">
                                            <i class="fas fa-check-circle mr-1"></i> Approve
                                        </button>
                                        <button class="btn-edit reject-btn ml-2" data-booking-id="{{ $booking->booking_id }}" data-type="booking">
                                            <i class="fas fa-times-circle mr-1"></i> Reject
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @endif
                        
                        @if((!isset($applications) || count($applications) == 0) && (!isset($bookings) || count($bookings) == 0))
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center justify-center py-12">
                                    <div class="bg-gray-800/50 p-4 rounded-full mb-4">
                                        <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-medium text-gray-300 mb-2">No pending payments</h3>
                                    <p class="text-gray-500 max-w-md">There are currently no payments awaiting verification.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Payment History Section -->
    <div class="mt-8 futuristic-card">
        <div class="px-6 py-5 border-b border-gray-700">
            <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(16,185,129,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                Payment History
            </h2>
        </div>
        
        <div class="p-6">
            @if(isset($paymentHistory) && count($paymentHistory) > 0)
                <!-- Flatten all payments into a single aarray -->
                @php
                    $allPayments = [];
                    foreach($paymentHistory as $monthData) {
                        foreach($monthData['payments'] as $payment) {
                            if($payment->payment_status === 'paid') {
                                $allPayments[] = $payment;
                            }
                        }
                    }
                @endphp
                
                @if(count($allPayments) > 0)
                    <div class="bg-gray-800/30 rounded-lg border border-gray-700 overflow-hidden">
                        <table class="w-full text-left divide-y divide-gray-700">
                            <thead class="bg-gray-800/50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Client</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Property</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Amount</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Admin Commission</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Month</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Payment Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($allPayments as $payment)
                                <tr class="hover:bg-gray-800/50 transition-colors duration-150">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-300">{{ $payment->client_name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-300">{{ $payment->property_name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-200">₱{{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-cyan-400">₱{{ number_format($payment->amount * 0.20, 2) }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-400">{{ date('M d, Y', strtotime($payment->payment_date)) }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-400">{{ date('F Y', strtotime($payment->payment_date)) }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-900/50 text-green-400 font-medium">
                                            Paid
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="bg-gray-800/50 p-4 rounded-full mb-4 w-16 h-16 flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-300 mb-2">No payment history</h3>
                        <p class="text-gray-500">There are no verified payments yet.</p>
                    </div>
                @endif
            @else
                <div class="text-center py-12">
                    <div class="bg-gray-800/50 p-4 rounded-full mb-4 w-16 h-16 flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-300 mb-2">No payment history</h3>
                    <p class="text-gray-500">There are no verified payments yet.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Active Rentals Payment Timeline Section -->
  
</main>

<!-- Payment Details Modal -->
<div id="payment-details-modal" class="modal-container">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">Payment Details</h3>
            <button id="close-payment-details-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>
        <div id="payment-details-content" class="mb-6 modal-body">
            <!-- Payment details will be loaded here -->
        </div>
        <div class="flex justify-end pt-4 border-t border-gray-700 modal-footer">
            <button id="close-payment-details" class="px-6 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-600 transition duration-200">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Approval Confirmation Modal -->
<div id="approval-modal" class="modal-container">
    <div class="modal-content">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">Gcash Payment</h3>
            <button id="close-approval-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>

        <!-- Body -->
        <div class="mb-6 modal-body">
            <div class="bg-gradient-to-br from-green-900/30 to-emerald-900/30 p-6 rounded-xl border border-green-800/50">
                <div class="flex items-start">
                    
 
                    <!-- Content -->
                    <div class="ml-4 w-full">
                        <h4 class="font-semibold text-lg text-gray-200">GCash Payment Information</h4>
                        <p class="mt-2 text-gray-300">Transfer the payment to the GCash account below and enter the reference number with the receipt.</p>

                        <!-- GCash Details -->
                        <div class="bg-gray-800/50 rounded-lg p-5 border border-gray-700 mt-6">
                            <h5 class="font-medium text-gray-200 mb-4 pb-2 border-b border-gray-700">GCash Account Details</h5>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-400">Account Name</p>
                                    <p id="landlord-gcash-name" class="font-medium text-gray-200">Loading...</p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-400">Account Number</p>
                                    <p id="landlord-gcash-number" class="font-medium text-gray-200">Loading...</p>
                                </div>

                                <div class="md:col-span-2">
                                    <p class="text-sm text-gray-400">GCash QR Code</p>
                                    <div class="mt-2 bg-gray-700 border border-gray-600 rounded-lg p-4 inline-block">
                                        <img id="landlord-gcash-qr" src="" alt="GCash QR Code" class="w-40 h-40 object-cover hidden">
                                        <p id="landlord-gcash-qr-placeholder" class="text-gray-500">No QR code available</p>
                                        <p class="text-xs text-gray-500 mt-1">Scan to pay</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Details -->
                        <div class="bg-gray-800/50 rounded-lg p-5 border border-gray-700 mt-6">
                            <h5 class="font-medium text-gray-200 mb-4 pb-2 border-b border-gray-700">Payment Breakdown</h5>

                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-400">Payment ID:</span>
                                    <span id="approval-payment-id" class="font-medium text-gray-200"></span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-400">Apartment Price (Monthly Rent):</span>
                                    <span id="approval-apartment-price" class="font-medium text-gray-200">₱0.00</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-400">Security Deposit:</span>
                                    <span id="approval-security-deposit" class="font-medium text-gray-200">₱0.00</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-400">Reservation Fee (15%):</span>
                                    <span id="approval-reservation-fee" class="font-medium text-gray-200">₱0.00</span>
                                </div>

                                <div class="flex justify-between pt-3 border-t border-gray-700">
                                    <span class="text-base font-medium text-gray-300">Total Amount:</span>
                                    <span id="approval-payment-amount" class="text-lg font-bold text-gray-200">₱0.00</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-base font-medium text-gray-300">Admin Commission (20%):</span>
                                    <span id="approval-commission-amount" class="text-lg font-bold text-cyan-400">₱0.00</span>
                                </div>

                                <div class="flex justify-between pt-3 border-t border-gray-700">
                                    <span class="text-base font-medium text-gray-300">To Remit:</span>
                                    <span id="approval-to-remit-amount" class="text-lg font-bold text-green-400">₱0.00</span>
                                </div>
                            </div>
                        </div>

                        <!-- Input: Reference Number -->
                        <div class="mt-6">
                            <label class="text-sm text-gray-300">GCash Reference Number</label>
                            <input 
                                type="text" 
                                id="gcash-reference-number"
                                class="mt-2 w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter 13-digit GCash Reference Number"
                            >
                        </div>

                        <!-- Upload Receipt -->
                        <div class="mt-4">
                            <label class="text-sm text-gray-300">Upload Proof of Payment</label>
                            <input 
                                type="file" 
                                id="gcash-receipt"
                                accept="image/*"
                                class="mt-2 w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-gray-200 focus:outline-none file:bg-gray-600 file:text-gray-200 file:border-none file:px-4 file:py-2 file:rounded-lg"
                            >
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-700 modal-footer">
            <button id="cancel-approval" class="px-5 py-2.5 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition duration-200">
                Cancel
            </button>
            <button id="process-gcash" onclick="processGcashPayment()" class="px-5 py-2.5 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-500 hover:to-emerald-500 transition duration-200 shadow-md">
                Process GCash Payment
            </button>
        </div>

    </div>
</div>



<script>
    // Global variables to store current payment being processed
    let currentPaymentId = null;
    let currentPaymentType = null;
    let currentPaymentAmount = null;
    
    // Function to show enlarged GCash QR code image
    function showEnlargedImage(imageSrc) {
        const modal = document.getElementById('enlargedImageModal');
        const enlargedImage = document.getElementById('enlargedImage');
        enlargedImage.src = imageSrc;
        modal.classList.remove('hidden');
    }

    // Function to close the enlarged image modal
    function closeEnlargedImageModal() {
        const modal = document.getElementById('enlargedImageModal');
        modal.classList.add('hidden');
    }
    
    // Close enlarged image modal when clicking outside
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('enlargedImageModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeEnlargedImageModal();
                }
            });
        }
    });
    
    // Helper function to format image paths similar to backend logic
    function formatImagePath(path) {
        if (!path) {
            return '';
        }
        
        // If it's already a full URL, return as is
        if (path.startsWith('http://') || path.startsWith('https://')) {
            return path;
        }
        
        // If it already starts with '/', return as is (it's already formatted correctly)
        if (path.startsWith('/')) {
            return path;
        }
        
        // If it starts with 'images/', it's in the public/images directory
        if (path.startsWith('images/')) {
            return '/' + path;
        }
        
        // If it starts with 'storage/app/public/images/', format it correctly
        if (path.startsWith('storage/app/public/images/')) {
            return '/storage/' + path.substring(19); // Remove 'storage/app/public/' prefix
        }
        
        // If it starts with 'storage/images/', format it correctly
        if (path.startsWith('storage/images/')) {
            return '/storage/' + path.substring(8); // Remove 'storage/' prefix
        }
        
        // Handle uploads directory paths
        if (path.startsWith('uploads/')) {
            return '/' + path;
        }
        
        // For other paths that might be stored incorrectly, try to fix them
        if (path.includes('profile_pictures/') || 
            path.includes('valid_ids/') || 
            path.includes('selfies/') || 
            path.includes('proof_of_billing/') || 
            path.includes('land_titles/') || 
            path.includes('lease_authority/') || 
            path.includes('business_permits/') ||
            path.includes('income_documents/') ||
            path.includes('tenant_ids/') ||
            path.includes('payment_receipts/') ||
            path.includes('storage/application/payment_receipt/')) {
            // Check if it already starts with 'images/' to avoid duplication
            if (path.startsWith('images/')) {
                return '/' + path;
            } else if (path.includes('storage/application/payment_receipt/')) {
                // For payment receipts in the new location, return as-is
                return '/' + path;
            } else {
                // Assume it's in the images directory
                return '/images/' + path;
            }
        }
        
        // For other paths, assume they're in the images directory
        return '/images/' + path;
    }

    // Helper function to generate application status badge
    function getApplicationStatusBadge(status) {
        if (!status) {
            return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-500/20 text-gray-400 border border-gray-500/30">N/A</span>';
        }
        
        switch(status.toLowerCase()) {
            case 'pending payment':
                return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">Pending Payment</span>';
            case 'paid':
                return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-500/20 text-green-300 border border-green-500/30">Paid</span>';
            case 'rejected':
                return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-500/20 text-red-300 border border-red-500/30">Rejected</span>';
            case 'landlord confirmation':
                return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-500/20 text-purple-400 border border-purple-500/30">Landlord Confirmation</span>';
            default:
                return `<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-500/20 text-gray-400 border border-gray-500/30">${status}</span>`;
        }
    }

    // Helper function to generate booking status badge
    function getBookingStatusBadge(status) {
        if (!status) {
            return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-500/20 text-gray-400 border border-gray-500/30">N/A</span>';
        }
        
        switch(status.toLowerCase()) {
            case 'pending_verification':
                return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">Pending Verification</span>';
            case 'paid':
                return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-500/20 text-green-300 border border-green-500/30">Paid</span>';
            case 'rejected':
                return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-500/20 text-red-300 border border-red-500/30">Rejected</span>';
            case 'landlord confirmation':
                return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-500/20 text-purple-400 border border-purple-500/30">Landlord Confirmation</span>';
            default:
                return `<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-500/20 text-gray-400 border border-gray-500/30">${status.replace('_', ' ')}</span>`;
        }
    }

    // Ensure DOM is fully loaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializePaymentModals);
    } else {
        // DOM is already loaded
        initializePaymentModals();
    }
    
    function initializePaymentModals() {
        console.log('Initializing payment modals');
        // Small delay to ensure DOM is fully ready
        setTimeout(function() {
            console.log('DOM should be ready now');
            // Ensure modals are hidden on page load
            const modals = document.querySelectorAll('.modal-container');
            console.log('Found modals:', modals.length);
            if (modals.length > 0) {
                modals.forEach(modal => {
                    modal.classList.remove('show');
                });
            }
            
            // Check if process-gcash button exists
            const gcashProcessBtn = document.getElementById('process-gcash');
            console.log('Process GCash button found:', gcashProcessBtn);
            
            // Add event listeners for clickable rows
            document.querySelectorAll('.clickable-row').forEach(row => {
                row.addEventListener('click', function() {
                    const applicationId = this.getAttribute('data-application-id');
                    const bookingId = this.getAttribute('data-booking-id');
                    const type = this.getAttribute('data-type');
                    
                    if (type === 'application' && applicationId) {
                        viewApplicationDetails(applicationId);
                    } else if (type === 'booking' && bookingId) {
                        viewBookingDetails(bookingId);
                    }
                });
            });
            
            // Add event listeners for approve buttons
            document.querySelectorAll('.approve-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    // Prevent row click event from firing
                    e.stopPropagation();
                    
                    // Check if button is disabled (landlord confirmation status)
                    if (this.hasAttribute('disabled')) {
                        return;
                    }
                    
                    const applicationId = this.getAttribute('data-application-id');
                    const bookingId = this.getAttribute('data-booking-id');
                    const type = this.getAttribute('data-type');
                    
                    // Pass null values so the modal function will fetch actual data from server
                    const formattedTotalAmount = null;
                    const monthlyRent = null;
                    
                    if (type === 'application' && applicationId) {
                        showApprovalModal(applicationId, type, formattedTotalAmount, monthlyRent);
                    } else if (type === 'booking' && bookingId) {
                        showApprovalModal(bookingId, type, formattedTotalAmount, monthlyRent);
                    }
                });
            });
            
            // Add event listeners for reject buttons
            document.querySelectorAll('.reject-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    // Prevent row click event from firing
                    e.stopPropagation();
                    
                    // Check if button is disabled (landlord confirmation status)
                    if (this.hasAttribute('disabled')) {
                        return;
                    }
                    
                    const applicationId = this.getAttribute('data-application-id');
                    const bookingId = this.getAttribute('data-booking-id');
                    const type = this.getAttribute('data-type');
                    
                    // Pass null values so the modal function will fetch actual data from server
                    const formattedTotalAmount = null;
                    const monthlyRent = null;
                    
                    if (type === 'application' && applicationId) {
                        showRejectModal(applicationId, type, formattedTotalAmount, monthlyRent);
                    } else if (type === 'booking' && bookingId) {
                        showRejectModal(bookingId, type, formattedTotalAmount, monthlyRent);
                    }
                });
            });
            
            // Add event listeners for closing modals
            document.getElementById('close-payment-details-modal').addEventListener('click', function() {
                document.getElementById('payment-details-modal').classList.remove('show');
            });
            
            document.getElementById('close-payment-details').addEventListener('click', function() {
                document.getElementById('payment-details-modal').classList.remove('show');
            });
            
            document.getElementById('close-approval-modal').addEventListener('click', function() {
                document.getElementById('approval-modal').classList.remove('show');
            });
            
            document.getElementById('cancel-approval').addEventListener('click', function() {
                document.getElementById('approval-modal').classList.remove('show');
            });
            
            // Close modals when clicking outside
            document.getElementById('payment-details-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            document.getElementById('approval-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            // Handle direct approval
            document.getElementById('direct-approve').addEventListener('click', function() {
                if (currentPaymentId && currentPaymentType) {
                    approvePayment(currentPaymentId, currentPaymentType);
                }
            });
            
            // Handle GCash payment processing
            // Remove the previous event listener approach since we're using onclick attribute
            console.log('Using onclick attribute approach for Process GCash Payment button');
            
            // Add event listeners for reject modal
            document.getElementById('close-reject-modal').addEventListener('click', function() {
                document.getElementById('reject-modal').classList.remove('show');
            });
            
            document.getElementById('cancel-reject').addEventListener('click', function() {
                document.getElementById('reject-modal').classList.remove('show');
            });
            
            document.getElementById('reject-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            // Handle reject confirmation
            document.getElementById('confirm-reject').addEventListener('click', function() {
                if (currentPaymentId && currentPaymentType) {
                    rejectPayment(currentPaymentId, currentPaymentType);
                }
            });
        }, 100);
    }
    
    
    
    // Function to reject payment
    function rejectPayment(paymentId, type) {
        // Show loading state on button
        const rejectBtn = document.getElementById('confirm-reject');
        const originalText = rejectBtn.innerHTML;
        rejectBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Rejecting...';
        rejectBtn.disabled = true;
        
        // Determine the endpoint based on type
        const endpoint = type === 'application' 
            ? `/admin/applications/reject-payment/${paymentId}`
            : `/admin/bookings/reject-payment/${paymentId}`;
        
        // Send AJAX request to reject payment
        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            // First check if response is ok, if not throw an error with status text
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || `HTTP error! Status: ${response.status}`);
                }).catch(e => {
                    // If parsing JSON fails, throw a generic error
                    if (e instanceof SyntaxError) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    throw e;
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Close modal
                document.getElementById('reject-modal').classList.remove('show');
                
                // Show success message
                alert(data.message);
                
                // Reload the page to update the table
                location.reload();
            } else {
                alert('Error rejecting payment: ' + (data.message || 'Unknown error occurred'));
            }
        })
        .catch(error => {
            console.error('Error rejecting payment:', error);
            alert('An error occurred while rejecting the payment: ' + error.message);
        })
        .finally(() => {
            // Reset button state
            rejectBtn.innerHTML = originalText;
            rejectBtn.disabled = false;
        });
    }
    
    // Function to view application details
    function viewApplicationDetails(applicationId) {
        // Show loading state
        document.getElementById('payment-details-content').innerHTML = '<p class="text-center py-4 text-gray-400">Loading payment details...</p>';
        const modal = document.getElementById('payment-details-modal');
        modal.classList.add('show');
        
        // Fetch application details
        fetch(`/admin/applications/details/${applicationId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.booking) {
                    const application = data.booking;
                    
                    // Use actual values from the applications table
                    // For applications, the backend returns total_amount instead of property_price and deposit_amount instead of security_deposit
                    let monthlyRent = parseFloat(application.total_amount || application.property_price || 0);
                    let securityDeposit = parseFloat(application.deposit_amount || application.security_deposit || 0);
                    let reservationFee = parseFloat(application.reservation_fee || 0);
                    
                    const content = `
                        <div class="bg-gray-800/50 rounded-xl shadow-sm border border-gray-700 overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-900/30 to-indigo-900/30 px-6 py-4 border-b border-gray-700">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-200">GCash Payment Details</h3>
                                        <p class="text-sm text-gray-400 mt-1">Application ID: ${applicationId}</p>
                                    </div>
                                    <div class="mt-3 md:mt-0">
                                        ${getApplicationStatusBadge(application.payment_status)}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                    <!-- Client Information -->
                                    <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                                        <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-gray-700">Client Information</h4>
                                        <div class="space-y-4">
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0 bg-blue-900/30 p-2 rounded-lg">
                                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                </div>
                                                <div class="ml-4">
                                                    <p class="text-sm text-gray-400">Full Name</p>
                                                    <p class="font-medium text-gray-200">${application.client_name || 'N/A'}</p>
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
                                                    <p class="font-medium text-gray-200">${application.client_email || 'N/A'}</p>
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
                                                    <p class="font-medium text-gray-200">${application.property_name || 'N/A'}</p>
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
                                                    <p class="font-medium text-gray-200">${application.property_location || 'N/A'}</p>
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0 bg-green-900/30 p-2 rounded-lg">
                                                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </div>
                                                <div class="ml-4">
                                                    <p class="text-sm text-gray-400">Rental Type</p>
                                                    <p class="font-medium text-gray-200">${application.rental_type || 'N/A'}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Payment Details -->
                                    <div class="lg:col-span-2 bg-gradient-to-br from-blue-900/20 to-indigo-900/20 rounded-lg p-5 border border-blue-800/30">
                                        <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-blue-800/30">Payment Details</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <!-- Payment Information -->
                                            <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                                                <h5 class="font-medium text-gray-200 mb-4 pb-2 border-b border-gray-700">Payment Information</h5>
                                                <div class="space-y-4">
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Payment ID:</span>
                                                        <span class="font-medium text-gray-200">${application.payment_id || 'N/A'}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Application ID:</span>
                                                        <span class="font-medium text-gray-200">${application.application_id || applicationId}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Monthly Rent:</span>
                                                        <span class="font-medium text-gray-200">₱${parseFloat(application.total_amount || application.property_price || 0).toFixed(2)}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Security Deposit:</span>
                                                        <span class="font-medium text-gray-200">₱${parseFloat(application.deposit_amount || application.security_deposit || 0).toFixed(2)}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Reservation Fee:</span>
                                                        <span class="font-medium text-gray-200">₱${parseFloat(application.reservation_fee || 0).toFixed(2)}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Payment Status:</span>
                                                        <span class="font-medium text-gray-200">${getApplicationStatusBadge(application.payment_status)}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Reference Number:</span>
                                                        <span class="font-medium text-gray-200">${application.gcash_reference_number || 'N/A'}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Payment Date:</span>
                                                        <span class="font-medium text-gray-200">${application.created_at ? new Date(application.created_at).toLocaleDateString() : 'N/A'}</span>
                                                    </div>
                                                    <div class="flex justify-between mt-3 pt-3 border-t border-gray-700">
                                                        <span class="text-base font-medium text-gray-300">Admin Commission (20%):</span>
                                                        <span class="text-lg font-bold text-cyan-400">₱${((parseFloat(application.total_amount || application.property_price || 0) + parseFloat(application.deposit_amount || application.security_deposit || 0) + parseFloat(application.reservation_fee || 0)) * 0.20).toFixed(2)}</span>
                                                    </div>
                                                    <div class="flex justify-between mt-2">
                                                        <span class="text-base font-medium text-gray-300">To Remit:</span>
                                                        <span class="text-lg font-bold text-green-400">₱${((parseFloat(application.total_amount || application.property_price || 0) + parseFloat(application.deposit_amount || application.security_deposit || 0) + parseFloat(application.reservation_fee || 0)) * 0.80).toFixed(2)}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Payment Receipt -->
                                            <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                                                <h5 class="font-medium text-gray-200 mb-4 pb-2 border-b border-gray-700">Payment Receipt</h5>
                                                ${application.payment_receipt_path ? `
                                                    <div class="bg-gray-800/20 p-4 rounded-lg border border-gray-700">
                                                        <p class="text-sm text-gray-400 mb-2">Receipt Path:</p>
                                                        <p class="text-gray-200 break-all mb-4">${application.payment_receipt_path}</p>
                                                        <a href="${formatImagePath(application.payment_receipt_path)}" target="_blank" class="text-cyan-400 hover:text-cyan-300 font-medium flex items-center">
                                                            <i class="fas fa-file-image mr-2"></i> View Receipt
                                                        </a>
                                                    </div>
                                                ` : `
                                                    <p class="text-gray-400 text-sm">No payment receipt uploaded</p>
                                                `}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('payment-details-content').innerHTML = content;
                } else {
                    document.getElementById('payment-details-content').innerHTML = `<p class="text-red-500 text-center py-4">Error loading payment details: ${data.message || 'Unknown error'}</p>`;
                }
            })
            .catch(error => {
                console.error('Error fetching application details:', error);
                document.getElementById('payment-details-content').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the payment details: ${error.message || 'Unknown error'}</p>`;
            });
    }
    
    // Function to view booking details
    function viewBookingDetails(bookingId) {
        // Show loading state
        document.getElementById('payment-details-content').innerHTML = '<p class="text-center py-4 text-gray-400">Loading payment details...</p>';
        const modal = document.getElementById('payment-details-modal');
        modal.classList.add('show');
        
        // Fetch booking details
        fetch(`/admin/bookings/details/${bookingId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.booking) {
                    const booking = data.booking;
                    
                    // Use actual values from the bookings table
                    let monthlyRent = parseFloat(booking.property_price || 0);
                    let securityDeposit = parseFloat(booking.security_deposit || 0);
                    let reservationFee = parseFloat(booking.reservation_fee || 0);
                    
                    const content = `
                        <div class="bg-gray-800/50 rounded-xl shadow-sm border border-gray-700 overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-900/30 to-indigo-900/30 px-6 py-4 border-b border-gray-700">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-200">GCash Payment Details</h3>
                                        <p class="text-sm text-gray-400 mt-1">Booking ID: ${bookingId}</p>
                                    </div>
                                    <div class="mt-3 md:mt-0">
                                        ${getBookingStatusBadge(booking.payment_status)}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                    <!-- Client Information -->
                                    <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                                        <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-gray-700">Client Information</h4>
                                        <div class="space-y-4">
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0 bg-blue-900/30 p-2 rounded-lg">
                                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                </div>
                                                <div class="ml-4">
                                                    <p class="text-sm text-gray-400">Full Name</p>
                                                    <p class="font-medium text-gray-200">${booking.client_name || 'N/A'}</p>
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
                                                    <p class="font-medium text-gray-200">${booking.client_email || 'N/A'}</p>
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
                                                    <p class="font-medium text-gray-200">${booking.property_name || 'N/A'}</p>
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
                                                    <p class="font-medium text-gray-200">${booking.property_location || 'N/A'}</p>
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0 bg-green-900/30 p-2 rounded-lg">
                                                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </div>
                                                <div class="ml-4">
                                                    <p class="text-sm text-gray-400">Rental Type</p>
                                                    <p class="font-medium text-gray-200">${booking.rental_type || 'N/A'}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Payment Details -->
                                    <div class="lg:col-span-2 bg-gradient-to-br from-blue-900/20 to-indigo-900/20 rounded-lg p-5 border border-blue-800/30">
                                        <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-blue-800/30">Payment Details</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <!-- Payment Information -->
                                            <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                                                <h5 class="font-medium text-gray-200 mb-4 pb-2 border-b border-gray-700">Payment Information</h5>
                                                <div class="space-y-4">
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Payment ID:</span>
                                                        <span class="font-medium text-gray-200">${booking.payment_id || 'N/A'}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Booking ID:</span>
                                                        <span class="font-medium text-gray-200">${booking.booking_id || bookingId}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Monthly Rent:</span>
                                                        <span class="font-medium text-gray-200">₱${parseFloat(booking.property_price || 0).toFixed(2)}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Security Deposit:</span>
                                                        <span class="font-medium text-gray-200">₱${parseFloat(booking.security_deposit || 0).toFixed(2)}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Reservation Fee:</span>
                                                        <span class="font-medium text-gray-200">₱${parseFloat(booking.reservation_fee || 0).toFixed(2)}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Payment Status:</span>
                                                        <span class="font-medium text-gray-200">${getBookingStatusBadge(booking.payment_status)}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Reference Number:</span>
                                                        <span class="font-medium text-gray-200">${booking.payment_reference || booking.gcash_reference_number || 'N/A'}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-400">Payment Date:</span>
                                                        <span class="font-medium text-gray-200">${booking.created_at ? new Date(booking.created_at).toLocaleDateString() : 'N/A'}</span>
                                                    </div>
                                                    <div class="flex justify-between mt-3 pt-3 border-t border-gray-700">
                                                        <span class="text-base font-medium text-gray-300">Admin Commission (20%):</span>
                                                        <span class="text-lg font-bold text-cyan-400">₱${((parseFloat(booking.property_price || 0) + parseFloat(booking.security_deposit || 0) + parseFloat(booking.reservation_fee || 0)) * 0.20).toFixed(2)}</span>
                                                    </div>
                                                    <div class="flex justify-between mt-2">
                                                        <span class="text-base font-medium text-gray-300">To Remit:</span>
                                                        <span class="text-lg font-bold text-green-400">₱${((parseFloat(booking.property_price || 0) + parseFloat(booking.security_deposit || 0) + parseFloat(booking.reservation_fee || 0)) * 0.80).toFixed(2)}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Payment Receipt -->
                                            <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                                                <h5 class="font-medium text-gray-200 mb-4 pb-2 border-b border-gray-700">Payment Receipt</h5>
                                                ${booking.payment_receipt_path || booking.payment_receipt ? `
                                                    <div class="bg-gray-800/20 p-4 rounded-lg border border-gray-700">
                                                        <p class="text-sm text-gray-400 mb-2">Receipt Path:</p>
                                                        <p class="text-gray-200 break-all mb-4">${booking.payment_receipt_path || booking.payment_receipt}</p>
                                                        <a href="${formatImagePath(booking.payment_receipt_path || booking.payment_receipt)}" target="_blank" class="text-cyan-400 hover:text-cyan-300 font-medium flex items-center">
                                                            <i class="fas fa-file-image mr-2"></i> View Receipt
                                                        </a>
                                                    </div>
                                                ` : `
                                                    <p class="text-gray-400 text-sm">No payment receipt uploaded</p>
                                                `}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('payment-details-content').innerHTML = content;
                } else {
                    document.getElementById('payment-details-content').innerHTML = `<p class="text-red-500 text-center py-4">Error loading payment details: ${data.message || 'Unknown error'}</p>`;
                }
            })
            .catch(error => {
                console.error('Error fetching booking details:', error);
                document.getElementById('payment-details-content').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the payment details: ${error.message || 'Unknown error'}</p>`;
            });
    }
    
    // Function to show approval modal
    function showApprovalModal(paymentId, type, amount, apartmentPrice) {
        currentPaymentId = paymentId;
        currentPaymentType = type;
        currentPaymentAmount = amount;
        
        // Fetch the actual payment details to get the real security deposit and reservation fee
        const endpoint = type === 'application' 
            ? `/admin/applications/details/${paymentId}`
            : `/admin/bookings/details/${paymentId}`;
            
        fetch(endpoint)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.booking) {
                    const paymentData = data.booking;
                    
                    // Use actual values from the payments table if available
                    // For applications, the backend returns total_amount instead of property_price and deposit_amount instead of security_deposit
                    let monthlyRent = parseFloat(paymentData.total_amount || paymentData.property_price || apartmentPrice || 0);
                    let securityDeposit = parseFloat(paymentData.deposit_amount || paymentData.security_deposit || 0);
                    let reservationFee = parseFloat(paymentData.reservation_fee || 0);
                    
                    // Calculate total amount (monthly rent + security deposit + reservation fee)
                    const totalAmount = monthlyRent + securityDeposit + reservationFee;
                    
                    // Calculate commission (20% of total amount)
                    const commissionAmount = totalAmount * 0.20;
                    
                    // Calculate amount to remit (total amount - commission)
                    const toRemitAmount = totalAmount - commissionAmount;
                    
                    // Format the total amount
                    const formattedTotalAmount = '₱' + totalAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    const formattedCommissionAmount = '₱' + commissionAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    const formattedToRemitAmount = '₱' + toRemitAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    
                    // Update the modal with the breakdown
                    document.getElementById('approval-payment-id').textContent = `${type === 'application' ? 'Application' : 'Booking'} #${paymentId}`;
                    document.getElementById('approval-apartment-price').textContent = '₱' + monthlyRent.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    document.getElementById('approval-security-deposit').textContent = '₱' + securityDeposit.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    document.getElementById('approval-reservation-fee').textContent = '₱' + reservationFee.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    document.getElementById('approval-payment-amount').textContent = formattedTotalAmount;
                    document.getElementById('approval-commission-amount').textContent = formattedCommissionAmount;
                    document.getElementById('approval-to-remit-amount').textContent = formattedToRemitAmount;
                    
                    // Fetch landlord GCash details
                    fetch(`/admin/get-landlord-gcash-details/${paymentId}/${type}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById('landlord-gcash-name').textContent = data.gcash_name || 'Not provided';
                                document.getElementById('landlord-gcash-number').textContent = data.gcash_number || 'Not provided';
                                
                                if (data.gcash_qr_code) {
                                    const qrCodeImage = document.getElementById('landlord-gcash-qr');
                                    qrCodeImage.src = data.gcash_qr_code;
                                    qrCodeImage.classList.remove('hidden');
                                    qrCodeImage.classList.add('cursor-pointer');
                                    // Add click event to show enlarged image
                                    qrCodeImage.onclick = function() {
                                        showEnlargedImage(this.src);
                                    };
                                    document.getElementById('landlord-gcash-qr-placeholder').classList.remove('show');
                                } else {
                                    const qrCodeImage = document.getElementById('landlord-gcash-qr');
                                    qrCodeImage.classList.remove('show');
                                    qrCodeImage.classList.remove('cursor-pointer');
                                    qrCodeImage.onclick = null;
                                    document.getElementById('landlord-gcash-qr-placeholder').classList.remove('hidden');
                                }
                            } else {
                                console.error('Error fetching landlord GCash details:', data.message);
                                document.getElementById('landlord-gcash-name').textContent = 'Error loading';
                                document.getElementById('landlord-gcash-number').textContent = 'Error loading';
                                document.getElementById('landlord-gcash-qr-placeholder').textContent = 'Error loading QR code';
                                
                                // Remove click event from QR code image
                                const qrCodeImage = document.getElementById('landlord-gcash-qr');
                                qrCodeImage.onclick = null;
                                qrCodeImage.classList.remove('cursor-pointer');
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching landlord GCash details:', error);
                            document.getElementById('landlord-gcash-name').textContent = 'Error loading';
                            document.getElementById('landlord-gcash-number').textContent = 'Error loading';
                            document.getElementById('landlord-gcash-qr-placeholder').textContent = 'Error loading QR code';
                            
                            // Remove click event from QR code image
                            const qrCodeImage = document.getElementById('landlord-gcash-qr');
                            qrCodeImage.onclick = null;
                            qrCodeImage.classList.remove('cursor-pointer');
                        });
                    
                    // Show the approval modal instead of admin GCash payment modal
                    document.getElementById('approval-modal').classList.add('show');
                } else {
                    alert('Error loading payment details: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error fetching payment details:', error);
                alert('An error occurred while loading the payment details: ' + error.message);
            });
    }
    

    
    // Function to show reject modal
    function showRejectModal(paymentId, type, amount, apartmentPrice) {
        currentPaymentId = paymentId;
        currentPaymentType = type;
        currentPaymentAmount = amount;
        
        // Fetch the actual payment details to get the real security deposit and reservation fee
        const endpoint = type === 'application' 
            ? `/admin/applications/details/${paymentId}`
            : `/admin/bookings/details/${paymentId}`;
            
        fetch(endpoint)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.booking) {
                    const paymentData = data.booking;
                    
                    // Use actual values from the payments table if available
                    // For applications, the backend returns total_amount instead of property_price and deposit_amount instead of security_deposit
                    let monthlyRent = parseFloat(paymentData.total_amount || paymentData.property_price || apartmentPrice || 0);
                    let securityDeposit = parseFloat(paymentData.deposit_amount || paymentData.security_deposit || 0);
                    let reservationFee = parseFloat(paymentData.reservation_fee || 0);
                    
                    // Calculate total amount (monthly rent + security deposit + reservation fee)
                    const totalAmount = monthlyRent + securityDeposit + reservationFee;
                    
                    // Calculate commission (20% of total amount)
                    const commissionAmount = totalAmount * 0.20;
                    
                    // Calculate amount to remit (total amount - commission)
                    const toRemitAmount = totalAmount - commissionAmount;
                    
                    // Format the total amount
                    const formattedTotalAmount = '₱' + totalAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    const formattedCommissionAmount = '₱' + commissionAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    const formattedToRemitAmount = '₱' + toRemitAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    
                    // Update the modal with the breakdown
                    document.getElementById('reject-payment-id').textContent = `${type === 'application' ? 'Application' : 'Booking'} #${paymentId}`;
                    document.getElementById('reject-apartment-price').textContent = '₱' + monthlyRent.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    document.getElementById('reject-security-deposit').textContent = '₱' + securityDeposit.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    document.getElementById('reject-reservation-fee').textContent = '₱' + reservationFee.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    document.getElementById('reject-payment-amount').textContent = formattedTotalAmount;
                    document.getElementById('reject-commission-amount').textContent = formattedCommissionAmount;
                    document.getElementById('reject-to-remit-amount').textContent = formattedToRemitAmount;
                    
                    // Show the modal
                    document.getElementById('reject-modal').classList.add('show');
                } else {
                    alert('Error loading payment details: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error fetching payment details:', error);
                alert('An error occurred while loading the payment details: ' + error.message);
            });
    }
    
    // Function to reject payment
    function rejectPayment(paymentId, type) {
        // Show loading state on button
        const rejectBtn = document.getElementById('confirm-reject');
        const originalText = rejectBtn.innerHTML;
        rejectBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Rejecting...';
        rejectBtn.disabled = true;
        
        // Determine the endpoint based on type
        const endpoint = type === 'application' 
            ? `/admin/applications/reject-payment/${paymentId}`
            : `/admin/bookings/reject-payment/${paymentId}`;
        
        // Send AJAX request to reject payment
        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            // First check if response is ok, if not throw an error with status text
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || `HTTP error! Status: ${response.status}`);
                }).catch(e => {
                    // If parsing JSON fails, throw a generic error
                    if (e instanceof SyntaxError) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    throw e;
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Close modal
                document.getElementById('reject-modal').classList.remove('show');
                
                // Show success message
                alert(data.message);
                
                // Reload the page to update the table
                location.reload();
            } else {
                alert('Error rejecting payment: ' + (data.message || 'Unknown error occurred'));
            }
        })
        .catch(error => {
            console.error('Error rejecting payment:', error);
            alert('An error occurred while rejecting the payment: ' + error.message);
        })
        .finally(() => {
            // Reset button state
            rejectBtn.innerHTML = originalText;
            rejectBtn.disabled = false;
        });
    }





</script>

<!-- Reject Confirmation Modal -->
<div id="reject-modal" class="modal-container">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">Reject Payment</h3>
            <button id="close-reject-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>
        <div class="mb-6 modal-body">
            <div class="bg-gradient-to-br from-red-900/30 to-orange-900/30 p-6 rounded-xl border border-red-800/50">
                <div class="flex items-start">
     
                    <div class="ml-4">
                        <h4 class="font-semibold text-lg text-gray-200">Confirm Payment Rejection</h4>
                        <p class="mt-2 text-gray-300">Are you sure you want to reject this GCash payment? This action cannot be undone.</p>
                        <div class="mt-4 p-4 bg-gray-800/50 rounded-lg border border-gray-700">
                            <p class="text-sm text-gray-400">Payment ID:</p>
                            <p id="reject-payment-id" class="mt-1 text-gray-200 font-medium"></p>
                            <div class="mt-3 pt-3 border-t border-gray-700">
                                <div class="flex justify-between mb-2">
                                    <span class="text-sm text-gray-400">Apartment Price (Monthly Rent):</span>
                                    <span id="reject-apartment-price" class="text-gray-200 font-medium">₱0.00</span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-sm text-gray-400">Security Deposit:</span>
                                    <span id="reject-security-deposit" class="text-gray-200 font-medium">₱0.00</span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-sm text-gray-400">Reservation Fee (15%):</span>
                                    <span id="reject-reservation-fee" class="text-gray-200 font-medium">₱0.00</span>
                                </div>
                                <div class="flex justify-between mt-3 pt-3 border-t border-gray-700">
                                    <span class="text-base font-medium text-gray-300">Total Amount:</span>
                                    <span id="reject-payment-amount" class="text-lg font-bold text-gray-200">₱0.00</span>
                                </div>
                                <div class="flex justify-between mt-2">
                                    <span class="text-base font-medium text-gray-300">Admin Commission (20%):</span>
                                    <span id="reject-commission-amount" class="text-lg font-bold text-cyan-400">₱0.00</span>
                                </div>

                                <div class="flex justify-between mt-3 pt-3 border-t border-gray-700">
                                    <span class="text-base font-medium text-gray-300">To Remit:</span>
                                    <span id="reject-to-remit-amount" class="text-lg font-bold text-green-400">₱0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-700 modal-footer">
            <button id="cancel-reject" class="px-5 py-2.5 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition duration-200">
                Cancel
            </button>
            <button id="confirm-reject" class="px-5 py-2.5 bg-gradient-to-r from-red-600 to-orange-600 text-white rounded-lg hover:from-red-500 hover:to-orange-500 transition duration-200 shadow-md">
                Reject Payment
            </button>
        </div>
    </div>
</div>

<script>
    // Add event listeners for reject modal
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('close-reject-modal').addEventListener('click', function() {
            document.getElementById('reject-modal').classList.remove('show');
        });
        
        document.getElementById('cancel-reject').addEventListener('click', function() {
            document.getElementById('reject-modal').classList.remove('show');
        });
        
        document.getElementById('reject-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('show');
            }
        });
        
        // Handle reject confirmation
        document.getElementById('confirm-reject').addEventListener('click', function() {
            if (currentPaymentId && currentPaymentType) {
                rejectPayment(currentPaymentId, currentPaymentType);
            }
        });
        

    });
</script>

    <!-- Simple GCash Confirmation Modal -->
    <div id="gcash-confirmation-modal" class="modal-container">
        <div class="modal-content max-w-md mx-auto bg-gray-900 rounded-xl p-6 border border-gray-700">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-200">Confirm Payment</h3>
                <button id="close-gcash-confirmation-modal" class="text-gray-500 hover:text-gray-300 text-2xl">&times;</button>
            </div>
            <p class="text-gray-300 mb-6">Are you sure you want to continue with the GCash payment?</p>
            <div class="flex justify-end gap-4">
                <button id="cancel-gcash" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-200 rounded-lg">Cancel</button>
                <button id="confirm-gcash" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg">Yes</button>
            </div>
        </div>
    </div>

    <script>
    // Add event listeners for GCash confirmation modal
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing GCash confirmation modal');
        // Add event listeners for GCash confirmation modal
        const closeBtn = document.getElementById('close-gcash-confirmation-modal');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                document.getElementById('gcash-confirmation-modal').classList.remove('show');
            });
        }
        
        const cancelBtn = document.getElementById('cancel-gcash');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function() {
                document.getElementById('gcash-confirmation-modal').classList.remove('show');
            });
        }
        
        const modal = document.getElementById('gcash-confirmation-modal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        }
        
        // Handle GCash confirmation
        const confirmBtn = document.getElementById('confirm-gcash');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function() {
                // Here you would add the logic for confirming the GCash payment
                // For now, we'll just close the modal
                document.getElementById('gcash-confirmation-modal').classList.remove('show');
                
                // You might want to add additional logic here, such as:
                // - Showing a success message
                // - Redirecting to another page
                // - Making an AJAX call to process the payment
                alert('GCash payment confirmed!');
            });
        }
    });
    
    // Function to approve payment
    function approvePayment(paymentId, type) {
        // Show loading state on button
        const approveBtn = document.getElementById('confirm-approval');
        const originalText = approveBtn.innerHTML;
        approveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Approving...';
        approveBtn.disabled = true;
        
        // Determine the endpoint based on type
        const endpoint = type === 'application' 
            ? `/admin/applications/approve-payment/${paymentId}`
            : `/admin/bookings/approve-payment/${paymentId}`;
        
        // Send AJAX request to approve payment
        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            // First check if response is ok, if not throw an error with status text
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || `HTTP error! Status: ${response.status}`);
                }).catch(e => {
                    // If parsing JSON fails, throw a generic error
                    if (e instanceof SyntaxError) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    throw e;
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Close modal
                document.getElementById('approval-modal').classList.remove('show');
                
                // Show success message
                alert(data.message);
                
                // Reload the page to update the table
                location.reload();
            } else {
                alert('Error approving payment: ' + (data.message || 'Unknown error occurred'));
            }
        })
        .catch(error => {
            console.error('Error approving payment:', error);
            alert('An error occurred while approving the payment: ' + error.message);
        })
        .finally(() => {
            // Reset button state
            approveBtn.innerHTML = originalText;
            approveBtn.disabled = false;
        });
    }
    
    // Function to process GCash payment and store data in admin_remittance table
    // This function does NOT modify the payment_receipt_path data
    function processGcashPayment() {
        // Get form data
        const referenceNumber = document.getElementById('gcash-reference-number').value.trim();
        const receiptFile = document.getElementById('gcash-receipt').files[0];
        
        // Validate form data
        if (!referenceNumber) {
            alert('Please enter the GCash reference number.');
            return;
        }
        
     
        if (!receiptFile) {
            alert('Please upload a proof of payment receipt.');
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'application/pdf'];
        if (!allowedTypes.includes(receiptFile.type)) {
            alert('Please upload a valid receipt file (JPG, JPEG, PNG, GIF, or PDF).');
            return;
        }
        
        // Validate file size (5MB max)
        if (receiptFile.size > 5 * 1024 * 1024) {
            alert('Receipt file size must be less than 5MB.');
            return;
        }
        
        // Show loading state on button
        const processBtn = document.getElementById('process-gcash');
        const originalText = processBtn.innerHTML;
        processBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
        processBtn.disabled = true;
        
        // Create FormData object
        const formData = new FormData();
        formData.append('reference_number', referenceNumber);
        formData.append('receipt', receiptFile);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        // Send AJAX request to handle remittance
        // Note: This endpoint ONLY handles remittance data and does NOT update payment_receipt_path
        const endpoint = `/admin/remittance/${currentPaymentType}/${currentPaymentId}`;
        
        fetch(endpoint, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            // First check if response is ok, if not throw an error with status text
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || `HTTP error! Status: ${response.status}`);
                }).catch(e => {
                    // If parsing JSON fails, throw a generic error
                    if (e instanceof SyntaxError) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    throw e;
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Close modal
                document.getElementById('approval-modal').classList.remove('show');
                
                // Show success message
                alert(data.message);
                
                // Reload the page to update the table
                location.reload();
            } else {
                alert('Error processing payment: ' + (data.message || 'Unknown error occurred'));
            }
        })
        .catch(error => {
            console.error('Error processing GCash payment:', error);
            alert('An error occurred while processing the GCash payment: ' + error.message);
        })
        .finally(() => {
            // Reset button state
            processBtn.innerHTML = originalText;
            processBtn.disabled = false;
        });
    }    </script>
        


    <!-- Enlarged Image Modal -->
    <div id="enlargedImageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-[10000] hidden">
        <div class="relative">
            <button onclick="closeEnlargedImageModal()" class="absolute top-4 right-4 text-white bg-black bg-opacity-50 rounded-full p-2 hover:bg-opacity-75">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <img id="enlargedImage" src="" alt="Enlarged Image" class="max-w-screen-md max-h-screen-md">
        </div>
    </div>

</body>
</html>
    
