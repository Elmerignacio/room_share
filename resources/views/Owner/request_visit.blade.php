<x-layout />
<x-Owner.sidebar />

<!-- Add CSRF token for AJAX requests -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<?php
// Helper functions for status display
function getStatusText($status) {
    $statusTexts = [
        'pending' => 'Pending',
        'for landlord review' => 'For Landlord Review',
        'approved' => 'Approved',
        'completed' => 'Completed',
        'rejected' => 'Rejected'
    ];
    return $statusTexts[$status] ?? ucfirst($status);
}

function getStatusClass($status) {
    $statusClasses = [
        'pending' => 'bg-yellow-900/50 text-yellow-400',
        'for landlord review' => 'bg-green-900/50 text-green-400',
        'approved' => 'bg-blue-900/50 text-blue-400',
        'completed' => 'bg-indigo-900/50 text-indigo-400',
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
    
    .status-approved {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .status-rejected {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .status-completed {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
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
    <x-header :user-data="[]" />

    <div class="mt-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
            All Visit Requests
        </h1>
        <p class="text-gray-400 mt-2">Manage all visit requests including rejected ones</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-cyan-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Visit Requests</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">
                        {{ isset($visitRequests) ? count($visitRequests) : 0 }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-cyan-500/10">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-green-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Requiring Action</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">
                        {{ isset($visitRequests) ? $visitRequests->whereIn('status', ['for landlord review', 'approved', 'completed'])->count() : 0 }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-green-500/10">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-yellow-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">This Month</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 to-orange-500">
                        {{ isset($visitRequests) ? $visitRequests->where('created_at', '>=', now()->startOfMonth())->count() : 0 }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-yellow-500/10">
                    <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-red-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Rejected Requests</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-red-400 to-red-600">
                        {{ isset($visitRequests) ? $visitRequests->where('status', 'rejected')->count() : 0 }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-red-500/10">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Visit Requests Table -->
    <div class="mt-8 futuristic-card">
        <div class="px-6 py-5 border-b border-gray-700">
            <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                All Visit Requests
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
                    <input type="text" placeholder="Search visit requests..."
                        class="w-full md:w-80 pl-10 pr-4 py-3 bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300"/>
                </div>
            </div>
            
            <div class="overflow-x-hidden">
                <table class="w-full text-left divide-y divide-gray-700 futuristic-table">
                    <thead class="bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Request ID</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Client Name</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Property</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Preferred Date</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Purpose</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @if(isset($visitRequests) && count($visitRequests) > 0)
                            @foreach($visitRequests as $request)
                            <tr class="hover:bg-gray-800/50 transition-colors duration-150 cursor-pointer" onclick="viewVisitRequest('{{ $request->visit_request_id }}')" data-request-id="{{ $request->visit_request_id }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">
                                    {{ $request->visit_request_id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    {{ $request->client_name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    {{ $request->property_name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    {{ \Carbon\Carbon::parse($request->preferred_date)->format('M j, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    {{ $request->purpose_of_visit }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ getStatusClass($request->status) }}">
                                        {{ getStatusText($request->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium">
                                    <button class="btn-edit edit-btn" data-request-id="{{ $request->visit_request_id }}" data-status="{{ $request->status }}">
                                        <i class="fas fa-edit"></i> Update Status
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-400">
                                    No visit requests found.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- View Visit Request Details Modal -->
<div id="view-request-modal" class="modal-container">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">Visit Request Details</h3>
            <button id="close-view-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>
        <div id="request-details-content" class="mb-6 modal-body">
            <!-- Request details will be loaded here -->
        </div>
        <div class="flex justify-end pt-4 border-t border-gray-700 modal-footer">
            <button id="close-view-details" class="px-6 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-600 transition duration-200">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Edit Visit Request Status Modal -->
<div id="edit-status-modal" class="modal-container">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">Edit Visit Request Status</h3>
            <button id="close-edit-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-6 modal-body">
            <div class="bg-gradient-to-br from-blue-900/30 to-indigo-900/30 p-6 rounded-xl shadow-sm border border-gray-700">
                <h4 class="font-semibold text-xl text-gray-200 mb-4 pb-2 border-b border-gray-700">Request Information</h4>
                <div id="edit-request-details" class="space-y-4">
                    <!-- Request details will be loaded here -->
                </div>
            </div>
            <div class="bg-gradient-to-br from-gray-800/50 to-gray-800/30 p-6 rounded-xl shadow-sm border border-gray-700">
                <h4 class="font-semibold text-xl text-gray-200 mb-4 pb-2 border-b border-gray-700">Update Status</h4>
                <form id="edit-status-form">
                    <input type="hidden" id="request-id" name="request_id">
                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-medium mb-2" for="status">
                            Select New Status
                        </label>
                        <select id="status" name="status" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white shadow-sm">
                            <option value="for landlord review">For Landlord Review</option>
                            <option value="approved">Approved</option>
                            <option value="completed">Completed</option>
                            <option value="rejected">Rejected</option>
                        </select>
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
            
            // Add global function to view visit request
            window.viewVisitRequest = function(requestId) {
                // Show loading state
                document.getElementById('request-details-content').innerHTML = '<p class="text-center py-4 text-gray-400">Loading request details...</p>';
                const viewModal = document.getElementById('view-request-modal');
                viewModal.classList.add('show');
                
                // Fetch visit request details and display in modal
                fetch(`/owner/visit-request/details/${requestId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            if (!data.visitRequest) {
                                document.getElementById('request-details-content').innerHTML = '<p class="text-red-500 text-center py-4">No visit request data received.</p>';
                                return;
                            }
                            
                            document.getElementById('request-details-content').innerHTML = `
<div class="bg-gray-800/50 rounded-xl shadow-sm border border-gray-700 overflow-hidden">
    <div class="bg-gradient-to-r from-blue-900/30 to-indigo-900/30 px-6 py-4 border-b border-gray-700">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-200">Visit Request Details</h3>
                <p class="text-sm text-gray-400 mt-1">Request ID: ${requestId}</p>
            </div>
            <div class="mt-3 md:mt-0">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${getStatusClass(data.visitRequest.status)}">
                    ${getStatusText(data.visitRequest.status)}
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
                            <p class="font-medium text-gray-200">${data.visitRequest.client_name || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.visitRequest.client_email || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.visitRequest.client_profile_phone || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.visitRequest.property_name || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.visitRequest.property_location || 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-indigo-900/30 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Preferred Date</p>
                            <p class="font-medium text-gray-200">${data.visitRequest.preferred_date ? new Date(data.visitRequest.preferred_date).toLocaleDateString() : 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-cyan-900/30 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-400">Preferred Time</p>
                            <p class="font-medium text-gray-200">${data.visitRequest.preferred_time || 'N/A'}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Visit Details -->
            <div class="lg:col-span-2 bg-gradient-to-br from-blue-900/20 to-indigo-900/20 rounded-lg p-5 border border-blue-800/30">
                <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-blue-800/30">Visit Details</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-pink-900/30 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002-2h2a2 2 0 002 2"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-400">Purpose of Visit</p>
                                <p class="font-medium text-gray-200">${data.visitRequest.purpose_of_visit || 'N/A'}</p>
                                ${data.visitRequest.other_purpose ? `<p class="text-sm text-gray-300 mt-1">Other: ${data.visitRequest.other_purpose}</p>` : ''}
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-orange-900/30 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-400">Alternative Date</p>
                                <p class="font-medium text-gray-200">${data.visitRequest.alternative_date ? new Date(data.visitRequest.alternative_date).toLocaleDateString() : 'N/A'}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-teal-900/30 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-400">Alternative Time</p>
                                <p class="font-medium text-gray-200">${data.visitRequest.alternative_time || 'N/A'}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-purple-900/30 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-400">Additional Notes</p>
                                <p class="font-medium text-gray-200">${data.visitRequest.additional_notes || 'No additional notes provided'}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start mt-4">
                            <div class="flex-shrink-0 bg-green-900/30 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-400">Terms Agreed</p>
                                <p class="font-medium text-gray-200">${data.visitRequest.terms_agreed ? 'Yes' : 'No'}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Visit Request Document -->
            <div class="lg:col-span-2 bg-gradient-to-br from-blue-900/20 to-indigo-900/20 rounded-lg p-5 border border-blue-800/30">
                <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-blue-800/30">Valid ID Document</h4>
                <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                    ${data.visitRequest.valid_id_path ? `
                    <div class="mt-3">
                        <img src="${data.visitRequest.valid_id_path}" alt="Valid ID" class="w-full h-auto rounded-lg border border-gray-600 max-h-96 object-contain" onerror="this.src='https://placehold.co/300x200/1e293b/94a3b8?text=Valid+ID'">
                    </div>
                    ` : `
                    <p class="text-gray-400 text-sm">No valid ID uploaded</p>
                    `}
                </div>
            </div>
        </div>
    </div>
`;
                        } else {
                            document.getElementById('request-details-content').innerHTML = `<p class="text-red-500 text-center py-4">Error loading visit request details: ${data.message || 'Unknown error'}</p>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching visit request details:', error);
                        document.getElementById('request-details-content').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the visit request details: ${error.message || 'Unknown error'}</p>`;
                    });
            };
            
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

                    const requestId = this.getAttribute('data-request-id');
                    const status = this.getAttribute('data-status');
                    
                    // Show loading state
                    document.getElementById('edit-request-details').innerHTML = '<p class="text-center py-4 text-gray-400">Loading request details...</p>';
                    const editModal = document.getElementById('edit-status-modal');
                    editModal.classList.add('show');
                    
                    // Set the request ID in the form
                    document.getElementById('request-id').value = requestId;
                    
                    // Set the current status in the dropdown
                    document.getElementById('status').value = status;
                    
                    // Fetch visit request details and display in edit modal
                    fetch(`/owner/visit-request/details/${requestId}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success && data.visitRequest) {
                                const request = data.visitRequest;
                                document.getElementById('edit-request-details').innerHTML = `
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-start pb-3 border-b border-gray-700">
                                            <div>
                                                <h5 class="font-medium text-gray-200">Request ID</h5>
                                                <p class="text-sm text-gray-400">${request.visit_request_id}</p>
                                            </div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusClass(request.status)}">
                                                ${getStatusText(request.status)}
                                            </span>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <h5 class="font-medium text-gray-200">Client Name</h5>
                                                <p class="text-sm text-gray-400">${request.client_name || 'N/A'}</p>
                                            </div>
                                            
                                            <div>
                                                <h5 class="font-medium text-gray-200">Property</h5>
                                                <p class="text-sm text-gray-400">${request.property_name || 'N/A'}</p>
                                            </div>
                                            
                                            <div>
                                                <h5 class="font-medium text-gray-200">Preferred Date</h5>
                                                <p class="text-sm text-gray-400">${request.preferred_date ? new Date(request.preferred_date).toLocaleDateString() : 'N/A'}</p>
                                            </div>
                                            
                                            <div>
                                                <h5 class="font-medium text-gray-200">Purpose of Visit</h5>
                                                <p class="text-sm text-gray-400">${request.purpose_of_visit || 'N/A'}</p>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            } else {
                                document.getElementById('edit-request-details').innerHTML = '<p class="text-red-500 text-center py-4">Failed to load request details.</p>';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching visit request details:', error);
                            document.getElementById('edit-request-details').innerHTML = '<p class="text-red-500 text-center py-4">Error loading request details.</p>';
                        });
                });
            });
            
            // Close modal handlers
            document.getElementById('close-edit-modal').addEventListener('click', function() {
                document.getElementById('edit-status-modal').classList.remove('show');
            });
            
            // Close view modal handlers
            document.getElementById('close-view-modal').addEventListener('click', function() {
                document.getElementById('view-request-modal').classList.remove('show');
            });
            
            document.getElementById('close-view-details').addEventListener('click', function() {
                document.getElementById('view-request-modal').classList.remove('show');
            });
            
            // Close modals when clicking outside
            document.getElementById('edit-status-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            document.getElementById('view-request-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            // Form submission handler
            document.getElementById('edit-status-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const requestId = document.getElementById('request-id').value;
                const newStatus = document.getElementById('status').value;
                
                // Show loading state on button
                const submitBtn = document.querySelector('#edit-status-form button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Updating...';
                submitBtn.disabled = true;
                
                // Prepare data to send
                const requestData = {
                    status: newStatus,
                    _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                };
                
                // Send AJAX request to update status
                fetch(`/owner/visit-request/update/${requestId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(requestData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update the UI
                        const row = document.querySelector(`tr[data-request-id="${requestId}"]`);
                        if (row) {
                            const statusBadge = row.querySelector('td:nth-child(6) span');
                            if (statusBadge) {
                                // Use status_text from response if available, otherwise fallback to getStatusText
                                const statusText = data.status_text || getStatusText(newStatus);
                                statusBadge.textContent = statusText;
                                // Use the status from response for class if available, otherwise use newStatus
                                const statusValue = data.status || newStatus;
                                statusBadge.className = 'px-2 py-1 text-xs rounded-full ' + getStatusClass(statusValue);
                            }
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
                    alert('An error occurred while updating the status: ' + error.message);
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
            });
            
        }, 100); // End of setTimeout
    }
    
    // Helper functions for status display
    function getStatusText(status) {
        var statusTexts = {
            'pending': 'Pending',
            'for landlord review': 'For Landlord Review',
            'approved': 'Approved',
            'completed': 'Completed',
            'rejected': 'Rejected'
        };
        return statusTexts[status] || status.charAt(0).toUpperCase() + status.slice(1);
    }
    
    function getStatusClass(status) {
        var statusClasses = {
            'pending': 'bg-yellow-900/50 text-yellow-400',
            'for landlord review': 'bg-green-900/50 text-green-400',
            'approved': 'bg-blue-900/50 text-blue-400',
            'completed': 'bg-indigo-900/50 text-indigo-400',
            'rejected': 'bg-red-900/50 text-red-400'
        };
        return statusClasses[status] || 'bg-gray-700 text-gray-300';
    }
</script>