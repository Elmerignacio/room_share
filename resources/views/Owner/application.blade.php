<x-layout />
<x-owner.sidebar />

<?php
// Helper functions for status display
function getStatusText($status) {
    $statusTexts = [
        'pending' => 'Pending for Admin Review',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'For Landlord Review' => 'For Landlord Review',
        'Awaiting Landlord Final Approval' => 'Awaiting Landlord Final Approval',
        'Active Tenant' => 'Active Tenant',
        'Pending Payment' => 'Pending Payment',
        'Payment Verified' => 'Payment Verified'
    ];
    return $statusTexts[$status] ?? ucfirst($status);
}

function getStatusClass($status) {
    $statusClasses = [
        'pending' => 'bg-yellow-900/50 text-yellow-400',
        'approved' => 'bg-green-900/50 text-green-400',
        'rejected' => 'bg-red-900/50 text-red-400',
        'For Landlord Review' => 'bg-blue-900/50 text-blue-400',
        'Awaiting Landlord Final Approval' => 'bg-yellow-900/50 text-yellow-400',
        'Active Tenant' => 'bg-green-900/50 text-green-400',
        'Pending Payment' => 'bg-orange-900/50 text-orange-400',
        'Payment Verified' => 'bg-cyan-900/50 text-cyan-400'
    ];
    return $statusClasses[$status] ?? 'bg-gray-900/50 text-gray-400';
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
        white-space: normal;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    /* Allow email column to wrap */
    .email-column {
        white-space: normal;
        word-wrap: break-word;
    }
    
    /* Specific column widths for better control */
    .futuristic-table td:nth-child(1),
    .futuristic-table th:nth-child(1) {
        width: 12%;
    }
    
    .futuristic-table td:nth-child(2),
    .futuristic-table th:nth-child(2) {
        width: 15%;
    }
    
    .futuristic-table td:nth-child(3),
    .futuristic-table th:nth-child(3) {
        width: 15%;
    }
    
    .futuristic-table td:nth-child(4),
    .futuristic-table th:nth-child(4) {
        width: 12%;
    }
    
    .futuristic-table td:nth-child(5),
    .futuristic-table th:nth-child(5) {
        width: 10%;
    }
    
    .futuristic-table td:nth-child(6),
    .futuristic-table th:nth-child(6) {
        width: 10%;
    }
    
    .futuristic-table td:nth-child(7),
    .futuristic-table th:nth-child(7) {
        width: 15%;
    }
    
    .futuristic-table td:nth-child(8),
    .futuristic-table th:nth-child(8) {
        width: 11%;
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
    
    .btn-edit:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .btn-edit:disabled:hover {
        background: rgba(30, 41, 59, 0.8);
        border-color: rgba(16, 185, 129, 0.3);
        transform: none;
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
            Application Management
        </h1>
        <p class="text-gray-400 mt-2">Manage all applications across the platform</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-cyan-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Applications</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">
                        {{ isset($applications) ? count($applications) : 0 }}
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
                    <h3 class="text-gray-400 text-sm">Approved Applications</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">
                        {{ isset($applications) ? $applications->where('status', 'approved')->count() : 0 }}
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
                    <h3 class="text-gray-400 text-sm">Pending Applications</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-500">
                        {{ isset($applications) ? $applications->where('status', 'pending')->count() : 0 }}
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
                        {{ isset($applications) ? $applications->where('created_at', '>=', now()->startOfMonth())->count() : 0 }}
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

    <!-- Applications Table -->
    <div class="mt-8 futuristic-card">
        <div class="px-6 py-5 border-b border-gray-700">
            <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                All Applications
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
                    <input type="text" placeholder="Search applications..."
                        class="w-full md:w-80 pl-10 pr-4 py-3 bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300"/>
                </div>
            </div>
            
            <div class="overflow-x-hidden">
                <table class="w-full text-left divide-y divide-gray-700 futuristic-table">
                    <thead class="bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Application ID</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Client Name</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Property</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Move-in Date</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Occupants</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Duration</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($applications as $application)
                        <tr class="hover:bg-gray-800/50 transition-colors duration-150 cursor-pointer" onclick="viewApplication('{{ $application->application_id }}')" data-application-id="{{ $application->application_id }}">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">
                                {{ $application->application_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $application->client_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $application->property_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $application->move_in_date }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $application->number_of_occupants }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $application->contract_duration ?? 'N/A' }} months
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $application->status === 'approved' ? 'bg-green-900/30 text-green-400 border border-green-800/50' : ($application->status === 'rejected' ? 'bg-red-900/30 text-red-400 border border-red-800/50' : ($application->status === 'For Landlord Review' ? 'bg-blue-900/30 text-blue-400 border border-blue-800/50' : ($application->status === 'Awaiting Landlord Final Approval' ? 'bg-yellow-900/30 text-yellow-400 border border-yellow-800/50' : ($application->status === 'Pending Payment' ? 'bg-orange-900/30 text-orange-400 border border-orange-800/50' : ($application->status === 'Payment Verified' ? 'bg-cyan-900/30 text-cyan-400 border border-cyan-800/50' : 'bg-gray-900/30 text-gray-400 border border-gray-800/50'))))) }}">
                                    {{ $application->status == 'pending' ? 'Pending for Admin Review' : ucfirst($application->status) }}
                                </span>
                                @if($application->status === 'rejected' && !empty($application->rejection_reason))
                                    <div class="text-xs text-gray-400 mt-1">
                                        {{ $application->rejection_reason }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium">
                             @if($application->status !== 'Awaiting Landlord Final Approval')
                                <button 
                                    class="btn-edit edit-btn {{ ($application->status === 'Pending Payment' || $application->status === 'Payment Verified') ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    data-application-id="{{ $application->application_id }}"
                                    data-status="{{ $application->status }}"
                                    {{ ($application->status === 'Pending Payment' || $application->status === 'Payment Verified' || $application->status === 'Active Tenant') ? 'disabled' : '' }}>
                                    
                                    <i class="fas fa-edit"></i> Update Status
                                </button>
                                @endif
                                @if($application->status === 'Awaiting Landlord Final Approval')
                                <button 
                                    class="btn-view view-contract-btn"
                                    data-application-id="{{ $application->application_id }}">
                                    <i class="fas fa-eye"></i> View Contract
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- View Application Details Modal -->
<div id="view-application-modal" class="modal-container">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">Application Details</h3>
            <button id="close-view-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>
        <div id="application-details-content" class="mb-6 modal-body">
            <!-- Application details will be loaded here -->
        </div>
        <div class="flex justify-end pt-4 border-t border-gray-700 modal-footer">
            <button id="close-view-details" class="px-6 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-600 transition duration-200">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Edit Application Status Modal -->
<div id="edit-status-modal" class="modal-container">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">Edit Application Status</h3>
            <button id="close-edit-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-6 modal-body">
            <div class="bg-gradient-to-br from-blue-900/30 to-indigo-900/30 p-6 rounded-xl shadow-sm border border-gray-700">
                <h4 class="font-semibold text-xl text-gray-200 mb-4 pb-2 border-b border-gray-700">Application Information</h4>
                <div id="edit-application-details" class="space-y-4">
                    <!-- Application details will be loaded here -->
                </div>
            </div>
            <div class="bg-gradient-to-br from-gray-800/50 to-gray-800/30 p-6 rounded-xl shadow-sm border border-gray-700">
                <h4 class="font-semibold text-xl text-gray-200 mb-4 pb-2 border-b border-gray-700">Update Status</h4>
                <form id="edit-status-form">
                    <input type="hidden" id="application-id" name="application_id">
                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-medium mb-2" for="status">
                            Select New Status
                        </label>
                        <select id="status" name="status" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white shadow-sm">
                            <option value="For Landlord Review">For Landlord Review</option>    
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="Active Tenant">Active Tenant</option>
                        </select>
                        <div id="status-warning" class="mt-2 text-yellow-400 text-sm hidden">
                            Note: When status is "Awaiting Landlord Final Approval", only "Active Tenant" or "Rejected" can be selected.
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4">

                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 transition duration-200 shadow-md">
                            Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Contract Modal -->
<div id="contractModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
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
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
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
            <div class="space-y-4">
              <div>
                <h5 class="font-semibold text-gray-800 mb-2">General Terms</h5>
                <p class="text-gray-700">This agreement is made between the landlord and tenant for the rental of the described property. The tenant agrees to occupy the property for residential purposes only and agrees to maintain the property in a clean and tidy condition. No alterations or improvements may be made without the landlord's written consent. All keys and security devices must be returned upon termination of the lease.</p>
              </div>
              
              <div>
                <h5 class="font-semibold text-gray-800 mb-2">Payment Terms</h5>
                <p class="text-gray-700">Rent is due on the 1st day of each month. Late payments will incur a penalty of 5% per month. Security deposit will be refunded within 30 days after move-out, less any deductions. Tenant is responsible for all utilities unless otherwise specified.</p>
              </div>
              
              <div>
                <h5 class="font-semibold text-gray-800 mb-2">Termination</h5>
                <p class="text-gray-700">This lease may be terminated by either party with 30 days written notice. Landlord may terminate with immediate notice for non-payment of rent or violation of terms. Tenant may terminate early with 60 days notice and payment of one month's rent as penalty.</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Signatures -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">4</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Signatures</h4>
            </div>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tenant Signature -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h5 class="font-semibold text-gray-800 mb-3">Tenant Signature</h5>
              <div class="border border-gray-300 rounded-lg p-3 min-h-[100px] flex items-center justify-center">
                <div id="tenantSignatureDisplay" class="text-gray-500 text-center">
                  No signature provided
                </div>
              </div>
              <p class="text-sm text-gray-600 mt-2">Signed on: <span id="tenantSignatureDate">N/A</span></p>
            </div>
            
            <!-- Landlord Signature -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h5 class="font-semibold text-gray-800 mb-3">Landlord Signature</h5>
              <div class="border border-gray-300 rounded-lg p-3 min-h-[100px] flex items-center justify-center">
                <div id="landlordSignatureDisplay" class="text-gray-500 text-center">
                  No signature provided
                </div>
              </div>
              
              <!-- Signature Options -->
              <div class="mt-4">
                <label class="block text-gray-700 font-medium mb-2">Signature Options</label>
                
                <!-- Tab buttons -->
                <div class="flex border-b border-gray-200 mb-4">
                  <button type="button" class="signature-tab px-4 py-2 font-medium text-sm focus:outline-none active" data-tab="draw">
                    Draw Signature
                  </button> 
                </div>
                
                <!-- Draw Signature Section -->
                <div id="drawSignatureSection" class="signature-section">
                  <div class="border border-gray-300 rounded-lg p-2 bg-white">
                    <canvas id="landlordSignaturePad" class="w-full h-32 cursor-crosshair" style="touch-action: none;"></canvas>
                  </div>
                  <div class="flex space-x-2 mt-2">
                    <button type="button" id="clearLandlordSignature" class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm">
                      Clear Signature
                    </button>
                  </div>
                </div>
              </div>
              
              <button type="button" onclick="saveLandlordSignature()" id="saveLandlordSignatureCanvasBtn" class="mt-3 w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">Save Signature</button>
              <p class="text-sm text-gray-600 mt-2">Signed on: <span id="landlordSignatureDate">N/A</span></p>
            </div>
          </div>
        </div>        
        <!-- Success Message -->
        <div id="contractSuccessMessage" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
          <strong class="font-bold">Success! </strong>
          <span class="block sm:inline">Your contract has been signed successfully!</span>
        </div>
        
        <!-- Error Message -->
        <div id="contractErrorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
          <strong class="font-bold">Error! </strong>
          <span class="block sm:inline" id="contractErrorMessageText">There was an error signing your contract.</span>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 pt-4">
          <button type="button" onclick="closeContractModal()" class="px-6 py-3 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600 transition duration-300">
            Close
          </button>
          <button id="saveLandlordSignatureBtn" type="button" onclick="saveLandlordSignatureToServer()" class="px-6 py-3 bg-gradient-to-r from-green-500 to-teal-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-teal-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl hidden">
            Save Landlord Signature
          </button>
        </div>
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
            
            // Add global function to view application
            window.viewApplication = function(applicationId) {
                // Show loading state
                document.getElementById('application-details-content').innerHTML = '<p class="text-center py-4 text-gray-400">Loading application details...</p>';
                const viewModal = document.getElementById('view-application-modal');
                viewModal.classList.add('show');
                
                // Fetch application details and display in modal
                fetch(`/owner/applications/details/${applicationId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            if (!data.application) {
                                document.getElementById('application-details-content').innerHTML = '<p class="text-red-500 text-center py-4">No application data received.</p>';
                                return;
                            }
                            
                            document.getElementById('application-details-content').innerHTML = `
<div class="bg-gray-800/50 rounded-xl shadow-sm border border-gray-700 overflow-hidden">
    <div class="bg-gradient-to-r from-blue-900/30 to-indigo-900/30 px-6 py-4 border-b border-gray-700">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-200">Application Details</h3>
                <p class="text-sm text-gray-400 mt-1">Application ID: ${applicationId}</p>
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
                            <p class="text-sm text-gray-400">Number of Occupants</p>
                            <p class="font-medium text-gray-200">${data.application.number_of_occupants || 'N/A'}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Application Documents -->
            <div class="lg:col-span-2 bg-gradient-to-br from-blue-900/20 to-indigo-900/20 rounded-lg p-5 border border-blue-800/30">
                <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-blue-800/30">Application Documents</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Valid ID Document -->
                    <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                        <h5 class="font-medium text-gray-200 mb-3">Valid ID</h5>
                        ${data.application.valid_id_path ? `
                        <div class="mt-3">
                            <img src="${data.application.valid_id_path.startsWith('http') ? data.application.valid_id_path : (data.application.valid_id_path.startsWith('/storage/') ? data.application.valid_id_path : (data.application.valid_id_path.startsWith('storage/') ? '/' + data.application.valid_id_path : '/storage/' + data.application.valid_id_path))}" alt="Valid ID" class="w-full h-auto rounded-lg border border-gray-600 max-h-60 object-contain" onerror="this.src='https://placehold.co/300x200/1e293b/94a3b8?text=Valid+ID'">
                        </div>
                        ` : `
                        <p class="text-gray-400 text-sm">No valid ID uploaded</p>
                        `}
                    </div>
                    
                    <!-- Income Document -->
                    <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                        <h5 class="font-medium text-gray-200 mb-3">Income Document</h5>
                        ${data.application.income_document_path ? `
                        <div class="mt-3">
                            <img src="${data.application.income_document_path.startsWith('http') ? data.application.income_document_path : (data.application.income_document_path.startsWith('/storage/') ? data.application.income_document_path : (data.application.income_document_path.startsWith('storage/') ? '/' + data.application.income_document_path : '/storage/' + data.application.income_document_path))}" alt="Income Document" class="w-full h-auto rounded-lg border border-gray-600 max-h-60 object-contain" onerror="this.src='https://placehold.co/300x200/1e293b/94a3b8?text=Income+Document'">
                        </div>
                        ` : `
                        <p class="text-gray-400 text-sm">No income document uploaded</p>
                        `}
                    </div>
                    
                    <!-- GCash Payment Receipt (only shown when application status is Awaiting Landlord Final Approval) -->
                    ${data.application.status === 'Awaiting Landlord Final Approval' && data.application.payment_receipt_path ? `
                    <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700 md:col-span-2">
                        <h5 class="font-medium text-gray-200 mb-3">GCash Payment Receipt</h5>
                        <div class="mt-3">
                            <img src="${data.application.payment_receipt_path.startsWith('http') ? data.application.payment_receipt_path : (data.application.payment_receipt_path.startsWith('/storage/') ? data.application.payment_receipt_path : (data.application.payment_receipt_path.startsWith('storage/') ? '/' + data.application.payment_receipt_path : '/storage/' + data.application.payment_receipt_path))}" alt="Payment Receipt" class="w-full h-auto rounded-lg border border-gray-600 max-h-96 object-contain" onerror="this.src='https://placehold.co/400x300/1e293b/94a3b8?text=Payment+Receipt'">
                        </div>
                        ${data.application.gcash_reference_number ? `
                        <div class="mt-3 p-3 bg-gray-800/50 rounded-lg border border-gray-700">
                            <p class="text-sm text-gray-400">GCash Reference Number</p>
                            <p class="font-medium text-gray-200">${data.application.gcash_reference_number}</p>
                        </div>
                        ` : ''}
                    </div>
                    ` : ''}
                </div>
            </div>
            
            <!-- Application Summary -->
            <div class="lg:col-span-2 bg-gradient-to-br from-blue-900/20 to-indigo-900/20 rounded-lg p-5 border border-blue-800/30">
                <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-blue-800/30">Application Summary</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700 shadow-sm">
                        <p class="text-sm text-gray-400">Income Document Type</p>
                        <p class="text-xl font-bold text-gray-200">${data.application.income_document_type || 'N/A'}</p>
                    </div>
                    
                    <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700 shadow-sm">
                        <p class="text-sm text-gray-400">Status</p>
                        <p class="text-xl font-bold ${getStatusClass(data.application.status)}">
                            ${getStatusText(data.application.status)}
                        </p>
                    </div>
                    
                    <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700 shadow-sm">
                        <p class="text-sm text-gray-400">Created At</p>
                        <p class="text-xl font-bold text-gray-200">${data.application.created_at ? new Date(data.application.created_at).toLocaleDateString() : 'N/A'}</p>
                    </div>
                </div>
                
                <!-- Additional Information -->
                <div class="mt-5 pt-5 border-t border-blue-800/30">
                    <h5 class="font-medium text-gray-200 mb-3">Message to Landlord</h5>
                    <div class="bg-gray-800/30 p-4 rounded-lg border border-gray-700">
                        <p class="font-medium text-gray-200">${data.application.message_to_landlord || 'No message provided'}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
`;
                            
                            // Reattach close modal listeners after content is loaded
                            setTimeout(attachCloseModalListeners, 100);
                        } else {
                            document.getElementById('application-details-content').innerHTML = `<p class="text-red-500 text-center py-4">Error loading application details: ${data.message || 'Unknown error'}</p>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching application details:', error);
                        document.getElementById('application-details-content').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the application details: ${error.message || 'Unknown error'}</p>`;
                    });
            };
            
            // View button click handler
            const viewButtons = document.querySelectorAll('.view-btn');
        
            viewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const applicationId = this.getAttribute('data-application-id');
                    viewApplication(applicationId);
                });
            });
            
            // Edit button click handler
            const editButtons = document.querySelectorAll('.edit-btn');
            
            editButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Prevent the row click event from firing
                    e.stopPropagation();
                    
                    // Check if button is disabled
                    if (this.disabled) {
                        return;
                    }

                    const applicationId = this.getAttribute('data-application-id');
                    const row = this.closest('tr');
                    
                    // Show loading state
                    document.getElementById('edit-application-details').innerHTML = '<p class="text-center py-4 text-gray-400">Loading application details...</p>';
                    const editModal = document.getElementById('edit-status-modal');
                    editModal.classList.add('show');
                    
                    // Fetch application details and display in edit modal
                    fetch(`/owner/applications/details/${applicationId}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                if (!data.application) {
                                    document.getElementById('edit-application-details').innerHTML = '<p class="text-red-500 text-center py-4">No application data received.</p>';
                                    return;
                                }
                                
                                document.getElementById('edit-application-details').innerHTML = `
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Application ID</p>
                                                <p class="font-semibold text-gray-200 text-lg">${applicationId}</p>
                                            </div>
                                            <div class="bg-cyan-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Client Name</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.client_name || 'N/A'}</p>
                                            </div>
                                            <div class="bg-blue-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Number of Occupants</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.number_of_occupants || 'N/A'}</p>
                                            </div>
                                            <div class="bg-pink-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Contract Duration</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.contract_duration ? data.application.contract_duration + ' months' : 'N/A'}</p>
                                            </div>
                                            <div class="bg-cyan-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Application Status</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.status}</p>
                                            </div>
                                            <div class="bg-green-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Client Email</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.client_email || 'N/A'}</p>
                                            </div>
                                            <div class="bg-purple-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Phone Number</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.client_profile_phone || 'N/A'}</p>
                                            </div>
                                            <div class="bg-green-500/20 p-3 rounded-full border border-green-500/30">
                                                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Apartment</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.property_name || 'N/A'}</p>
                                            </div>
                                            <div class="bg-yellow-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Location</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.property_location || 'N/A'}</p>
                                            </div>
                                            <div class="bg-red-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Move-in Date</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.move_in_date ? new Date(data.application.move_in_date).toLocaleDateString() : 'N/A'}</p>
                                            </div>
                                            <div class="bg-indigo-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Number of Occupants</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.number_of_occupants || 'N/A'}</p>
                                            </div>
                                            <div class="bg-pink-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Contract Duration</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.contract_duration ? data.application.contract_duration + ' months' : 'N/A'}</p>
                                            </div>
                                            <div class="bg-cyan-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Income Document Type</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.application.income_document_type || 'N/A'}</p>
                                            </div>
                                            <div class="bg-blue-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Current Status</p>
                                                <p class="font-semibold text-gray-200 text-lg">${getStatusText(data.application.status) || data.application.status || 'N/A'}</p>
                                                ${data.application.status === 'rejected' && data.application.rejection_reason ? `
                                                <p class="text-sm text-gray-400 mt-1">${data.application.rejection_reason}</p>
                                                ` : ''}
                                            </div>
                                            <div class="flex items-center justify-center w-10 h-10 rounded-full ${getStatusClass(data.application.status).includes('yellow') ? 'bg-yellow-900/30' : getStatusClass(data.application.status).includes('green') ? 'bg-green-900/30' : getStatusClass(data.application.status).includes('red') ? 'bg-red-900/30' : 'bg-gray-700'}">
                                                <div class="w-4 h-4 rounded-full ${getStatusClass(data.application.status).includes('yellow') ? 'bg-yellow-400' : getStatusClass(data.application.status).includes('green') ? 'bg-green-400' : getStatusClass(data.application.status).includes('red') ? 'bg-red-400' : getStatusClass(data.application.status).includes('gray') ? 'bg-gray-400' : 'bg-gray-400'}"></div>
                                            </div>
                                        </div>
                                        
                                        <!-- GCash Payment Receipt (only shown when application status is Awaiting Landlord Final Approval) -->
                                        ${data.application.status === 'Awaiting Landlord Final Approval' && data.application.payment_receipt_path ? `
                                        <div class="p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <h5 class="font-medium text-gray-200 mb-3">GCash Payment Receipt</h5>
                                            <div class="mt-3">
                                                <img src="${data.application.payment_receipt_path.startsWith('http') ? data.application.payment_receipt_path : (data.application.payment_receipt_path.startsWith('/storage/') ? data.application.payment_receipt_path : (data.application.payment_receipt_path.startsWith('storage/') ? '/' + data.application.payment_receipt_path : '/storage/' + data.application.payment_receipt_path))}" alt="Payment Receipt" class="w-full h-auto rounded-lg border border-gray-600 max-h-60 object-contain" onerror="this.src='https://placehold.co/300x200/1e293b/94a3b8?text=Payment+Receipt'">
                                            </div>
                                            ${data.application.gcash_reference_number ? `
                                            <div class="mt-3 p-3 bg-gray-800/30 rounded-lg border border-gray-700">
                                                <p class="text-sm text-gray-400">GCash Reference Number</p>
                                                <p class="font-medium text-gray-200">${data.application.gcash_reference_number}</p>
                                            </div>
                                            ` : ''}
                                        </div>
                                        ` : ''}
                                `;
                                
                                // Set the application ID in the form
                                document.getElementById('application-id').value = applicationId;
                                
                                // Set the current status in the dropdown
                                const statusSelect = document.getElementById('status');
                                statusSelect.value = data.application.status;
                                
                                // Disable certain options based on current status
                                const warningDiv = document.getElementById('status-warning');
                                if (data.application.status === 'Awaiting Landlord Final Approval') {
                                    // Disable all options except 'Active Tenant' and 'Rejected'
                                    for (let i = 0; i < statusSelect.options.length; i++) {
                                        const option = statusSelect.options[i];
                                        if (option.value !== 'Active Tenant' && option.value !== 'rejected') {
                                            option.disabled = true;
                                            option.style.opacity = '0.5';
                                        }
                                    }
                                    warningDiv.classList.remove('hidden');
                                } else {
                                    // Enable all options
                                    for (let i = 0; i < statusSelect.options.length; i++) {
                                        const option = statusSelect.options[i];
                                        option.disabled = false;
                                        option.style.opacity = '1';
                                    }
                                    warningDiv.classList.add('hidden');
                                }
                                
                                // Reattach close modal listeners after content is loaded
                                setTimeout(attachCloseModalListeners, 100);
                            } else {
                                document.getElementById('edit-application-details').innerHTML = `<p class="text-red-500 text-center py-4">Error loading application details: ${data.message || 'Unknown error'}</p>`;
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching application details:', error);
                            document.getElementById('edit-application-details').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the application details: ${error.message || 'Unknown error'}</p>`;
                        });
                });
            });
            
            // Close modal handlers
            document.getElementById('close-edit-modal').addEventListener('click', function() {
                document.getElementById('edit-status-modal').classList.remove('show');
            });
            
            // Close view modal handlers with improved reliability
            // Handler functions
            function handleCloseViewModal(e) {
                e.preventDefault();
                e.stopPropagation();
                const modal = document.getElementById('view-application-modal');
                if (modal) {
                    modal.classList.remove('show');
                }
            }
            
            function handleModalOutsideClick(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            }
            
            // Function to attach close modal listeners
            function attachCloseModalListeners() {
                // Close button in modal header
                const closeViewModalButton = document.getElementById('close-view-modal');
                if (closeViewModalButton) {
                    closeViewModalButton.removeEventListener('click', handleCloseViewModal); // Remove existing listener to avoid duplicates
                    closeViewModalButton.addEventListener('click', handleCloseViewModal);
                }
                
                // Close button in modal footer
                const closeViewDetailsButton = document.getElementById('close-view-details');
                if (closeViewDetailsButton) {
                    closeViewDetailsButton.removeEventListener('click', handleCloseViewModal); // Remove existing listener to avoid duplicates
                    closeViewDetailsButton.addEventListener('click', handleCloseViewModal);
                }
                
                // Click outside to close
                const viewApplicationModal = document.getElementById('view-application-modal');
                if (viewApplicationModal) {
                    viewApplicationModal.removeEventListener('click', handleModalOutsideClick); // Remove existing listener to avoid duplicates
                    viewApplicationModal.addEventListener('click', handleModalOutsideClick);
                }
            }
            
            // Attach the listeners after a short delay to ensure DOM is ready
            setTimeout(attachCloseModalListeners, 200);
            

            
            // Form submission handler
            document.getElementById('edit-status-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const applicationId = document.getElementById('application-id').value;
                const newStatus = document.getElementById('status').value;
                
                // Show loading state on button
                const submitBtn = this.querySelector('button[type="submit"]');
                let originalText = 'Update Status';
                if (submitBtn) {
                    originalText = submitBtn.textContent;
                    submitBtn.textContent = 'Updating...';
                    submitBtn.disabled = true;
                }
                
                // Send AJAX request to update status
                fetch(`/owner/applications/update/${applicationId}`, {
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
                        const row = document.querySelector(`tr[data-application-id="${applicationId}"]`);
                        if (row) {
                            const statusBadge = row.querySelector('td:nth-child(6) span');
                            if (statusBadge) {
                                statusBadge.textContent = getStatusText(newStatus);
                                statusBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' + getStatusClass(newStatus);
                            }
                            
                            // If status is approved, show a message that the property is now unavailable
                            if (newStatus === 'approved') {
                                alert('Application approved successfully! The property is now marked as unavailable.');
                            }
                            
                            // If status is approved or rejected, remove the row from the table
                            if (newStatus === 'approved' || newStatus === 'rejected') {
                                row.remove();
                            }
                        }
                        
                        // Hide modal
                        document.getElementById('edit-status-modal').classList.remove('show');
                        
                        // Show success message
                        if (newStatus !== 'approved') {
                            alert('Status updated successfully!');
                        }
                    } else {
                        alert('Error updating status: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating the status: ' + error.message);
                })
                .finally(() => {
                    // Reset button state
                    if (submitBtn) {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }
                });
            });
            
            // Status dropdown change handler
            document.getElementById('status').addEventListener('change', function() {
                // Additional logic can be added here if needed when status changes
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
                var statusTexts = {
                    'pending': 'Pending for Admin Review',
                    'reserved': 'Reserved',
                    'confirmed': 'Confirmed',
                    'active': 'Active',
                    'completed': 'Completed',
                    'cancelled': 'Cancelled',
                    'rejected': 'Rejected',
                    'For Landlord Review': 'For Landlord Review',
                    'Awaiting Landlord Final Approval': 'Awaiting Landlord Final Approval',
                    'Active Tenant': 'Active Tenant',
                    'Pending Payment': 'Pending Payment',
                    'Payment Verified': 'Payment Verified'
                };
                return statusTexts[status] || status.charAt(0).toUpperCase() + status.slice(1);
            }
            
            function getStatusClass(status) {
                var statusClasses = {
                    'pending': 'bg-yellow-900/50 text-yellow-400',
                    'reserved': 'bg-teal-900/50 text-teal-400',
                    'confirmed': 'bg-green-900/50 text-green-400',
                    'active': 'bg-blue-900/50 text-blue-400',
                    'completed': 'bg-green-900/50 text-green-400',
                    'cancelled': 'bg-red-900/50 text-red-400',
                    'rejected': 'bg-red-900/50 text-red-400',
                    'For Landlord Review': 'bg-blue-900/50 text-blue-400',
                    'Awaiting Landlord Final Approval': 'bg-yellow-900/50 text-yellow-400',
                    'Active Tenant': 'bg-green-900/50 text-green-400',
                    'Pending Payment': 'bg-orange-900/50 text-orange-400',
                    'Payment Verified': 'bg-cyan-900/50 text-cyan-400'
                };
                return statusClasses[status] || 'bg-gray-900/50 text-gray-400';
            }
            

            
            // Helper function to get duration text based on rental type
            // Helper function to get duration text based on rental type
            function getDurationText(duration, rentalType) {
                if (!duration) return 'N/A';
                
                if (rentalType === 'Daily rentals') {
                    return duration + ' Night' + (duration > 1 ? 's' : '');
                } else {
                    return duration + ' Month' + (duration > 1 ? 's' : '');
                }
            }
            
            // Function to open the contract modal
            function openContractModal(applicationId) {
                // Reset form and hide messages
                document.getElementById('contractSuccessMessage').classList.add('hidden');
                document.getElementById('contractErrorMessage').classList.add('hidden');
                
                // Store application ID in the contract modal
                document.getElementById('contractModal').setAttribute('data-application-id', applicationId);
                
                // Fetch application details
                fetch(`/owner/applications/details/${applicationId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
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
                            
                            document.getElementById('contractMonthlyRent').textContent = monthlyRent;
                            document.getElementById('contractSecurityDeposit').textContent = securityDeposit;
                            document.getElementById('contractReservationFee').textContent = reservationFee;
                            
                            // Display tenant signature if available
                            const tenantSignatureDisplay = document.getElementById('tenantSignatureDisplay');
                            const tenantSignatureDate = document.getElementById('tenantSignatureDate');
                            
                            if (data.application.tenant_signature) {
                                if (data.application.signature_type === 'draw') {
                                    // Display drawn signature as image
                                    tenantSignatureDisplay.innerHTML = `<img src="/storage/${data.application.tenant_signature}" alt="Tenant Signature" class="max-h-24">`;
                                } else {
                                    // Display typed signature
                                    tenantSignatureDisplay.textContent = data.application.tenant_signature;
                                }
                                // Set signature date to current date or use a stored date if available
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
                                // Set signature date to current date since we don't store it in database
                                landlordSignatureDate.textContent = new Date().toLocaleDateString();
                                
                                // Hide the draw signature section
                                document.getElementById('drawSignatureSection').classList.add('hidden');
                                document.getElementById('saveLandlordSignatureCanvasBtn').classList.add('hidden');
                                document.getElementById('saveLandlordSignatureBtn').classList.add('hidden');
                            } else {
                                // No signature provided
                                landlordSignatureDisplay.textContent = 'No signature provided';
                                landlordSignatureDate.textContent = 'N/A';
                                
                                // Show the draw signature section
                                document.getElementById('drawSignatureSection').classList.remove('hidden');
                                document.getElementById('saveLandlordSignatureCanvasBtn').classList.remove('hidden');
                            }
                            
                            // Show the modal
                            document.getElementById('contractModal').classList.remove('hidden');
                            
                            // Initialize the landlord signature pad
                            setTimeout(() => {
                                initLandlordSignaturePad();
                            }, 100);
                        } else {
                            alert('Error loading contract details: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while loading the contract details.');
                    });
            }    
            
            // Function to initialize landlord signature pad
            function initLandlordSignaturePad() {
                const canvas = document.getElementById('landlordSignaturePad');
                if (!canvas) return;
                
                // Ensure canvas has dimensions
                if (canvas.offsetWidth === 0 || canvas.offsetHeight === 0) {
                    canvas.width = 400; // Default width
                    canvas.height = 128; // Default height
                } else {
                    canvas.width = canvas.offsetWidth;
                    canvas.height = canvas.offsetHeight;
                }
                
                const ctx = canvas.getContext('2d');
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.lineWidth = 2;
                ctx.strokeStyle = '#000000'; // Black color for signature
                
                // Clear canvas
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                let isDrawing = false;
                let lastX = 0;
                let lastY = 0;
                
                // Improved coordinate calculation function
                const getCanvasCoordinates = (canvas, clientX, clientY) => {
                    const rect = canvas.getBoundingClientRect();
                    const scaleX = canvas.width / rect.width;
                    const scaleY = canvas.height / rect.height;
                    
                    return {
                        x: (clientX - rect.left) * scaleX,
                        y: (clientY - rect.top) * scaleY
                    };
                };
                
                // Mouse events
                const startDrawing = (x, y) => {
                    isDrawing = true;
                    lastX = x;
                    lastY = y;
                };
                
                const draw = (x, y) => {
                    if (!isDrawing) return;
                    
                    ctx.beginPath();
                    ctx.moveTo(lastX, lastY);
                    ctx.lineTo(x, y);
                    ctx.stroke();
                    
                    lastX = x;
                    lastY = y;
                };
                
                const stopDrawing = () => {
                    isDrawing = false;
                };
                
                // Mouse events
                canvas.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    const coords = getCanvasCoordinates(canvas, e.clientX, e.clientY);
                    startDrawing(coords.x, coords.y);
                });
                
                canvas.addEventListener('mousemove', (e) => {
                    e.preventDefault();
                    const coords = getCanvasCoordinates(canvas, e.clientX, e.clientY);
                    draw(coords.x, coords.y);
                });
                
                canvas.addEventListener('mouseup', (e) => {
                    e.preventDefault();
                    stopDrawing();
                });
                
                canvas.addEventListener('mouseout', (e) => {
                    e.preventDefault();
                    stopDrawing();
                });
                
                // Touch events for mobile devices
                canvas.addEventListener('touchstart', (e) => {
                    e.preventDefault();
                    const touch = e.touches[0];
                    const coords = getCanvasCoordinates(canvas, touch.clientX, touch.clientY);
                    startDrawing(coords.x, coords.y);
                });
                
                canvas.addEventListener('touchmove', (e) => {
                    e.preventDefault();
                    const touch = e.touches[0];
                    const coords = getCanvasCoordinates(canvas, touch.clientX, touch.clientY);
                    draw(coords.x, coords.y);
                });
                
                canvas.addEventListener('touchend', (e) => {
                    e.preventDefault();
                    stopDrawing();
                });
                
                // Clear signature button
                document.getElementById('clearLandlordSignature').addEventListener('click', () => {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                });
                
                // Store reference to signature pad for later use
                window.landlordSignaturePad = {
                    canvas: canvas,
                    ctx: ctx,
                    clear: () => ctx.clearRect(0, 0, canvas.width, canvas.height),
                    isEmpty: () => {
                        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                        const data = imageData.data;
                        for (let i = 3; i < data.length; i += 4) {
                            if (data[i] > 0) return false; // Check alpha channel
                        }
                        return true;
                    },
                    toDataURL: () => canvas.toDataURL()
                };
            }

            // Function to close the contract modal
            function closeContractModal() {
                document.getElementById('contractModal').classList.add('hidden');
            }            
            // Close contract modal when clicking outside
            document.getElementById('contractModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeContractModal();
                }
            });
            
            // Add event listener for view-contract-btn buttons
            const viewContractButtons = document.querySelectorAll('.view-contract-btn');
            viewContractButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const applicationId = this.getAttribute('data-application-id');
                    openContractModal(applicationId);
                });
            });
        }, 100); // End of setTimeout
    }
    
    // Function to save landlord signature to server
    function saveLandlordSignatureToServer() {
        // Check if signature pad is initialized
        if (!window.landlordSignaturePad) {
            alert('Signature pad not initialized.');
            return;
        }
        
        // Check if signature pad is empty
        if (window.landlordSignaturePad.isEmpty()) {
            alert('Please draw your signature before saving.');
            return;
        }
        
        // Get the signature data
        const signatureData = window.landlordSignaturePad.toDataURL();
        
        // Get application ID
        const applicationId = document.getElementById('contractModal').getAttribute('data-application-id');
        
        // Show loading state
        const saveButton = document.getElementById('saveLandlordSignatureCanvasBtn');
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
                signature: signatureData,
                signature_type: 'draw'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                document.getElementById('contractSuccessMessage').classList.remove('hidden');
                document.getElementById('contractErrorMessage').classList.add('hidden');
                
                // Update success message to indicate status change
                const successMessage = document.getElementById('contractSuccessMessageText');
                if (successMessage) {
                    successMessage.textContent = 'Landlord signature saved successfully. Application status updated to Active Tenant.';
                }
                
                // Update the landlord signature display
                const landlordSignatureDisplay = document.getElementById('landlordSignatureDisplay');
                landlordSignatureDisplay.innerHTML = `<img src="${data.signature_path}" alt="Landlord Signature" class="max-h-24">`;
                
                // Update signature date
                const landlordSignatureDate = document.getElementById('landlordSignatureDate');
                landlordSignatureDate.textContent = new Date().toLocaleDateString();
                
                // Hide the signature drawing interface
                document.getElementById('drawSignatureSection').classList.add('hidden');
                document.getElementById('saveLandlordSignatureCanvasBtn').classList.add('hidden');
                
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
    
    // Function to save landlord signature (wrapper function for the button)
    function saveLandlordSignature() {
        saveLandlordSignatureToServer();
    }
</script>