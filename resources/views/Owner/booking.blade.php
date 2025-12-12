<x-layout />
<x-owner.sidebar />

<?php
// Helper functions for status display
function getStatusText($status) {
    $statusTexts = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected'
    ];
    return $statusTexts[$status] ?? ucfirst($status);
}

function getStatusClass($status) {
    $statusClasses = [
        'pending' => 'bg-yellow-900/50 text-yellow-400',
        'approved' => 'bg-green-900/50 text-green-400',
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
        'rejected' => 'Rejected',
        'wait' => 'Wait'
    ];
    return $statusTexts[$status] ?? ucfirst($status);
}

function getPaymentStatusClass($status) {
    $statusClasses = [
        'pending' => 'bg-yellow-900/50 text-yellow-400',
        'pending_verification' => 'bg-yellow-900/50 text-yellow-500 font-medium',
        'paid' => 'bg-green-900/50 text-green-400',
        'rejected' => 'bg-red-900/50 text-red-400',
        'wait' => 'bg-blue-900/50 text-blue-400'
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
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Documents</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($applications as $application)
                        <tr class="hover:bg-gray-800/50 transition-colors duration-150 cursor-pointer" onclick="viewApplication('{{ $application->application_id }}')">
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
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $application->status === 'approved' ? 'bg-green-900/30 text-green-400 border border-green-800/50' : ($application->status === 'rejected' ? 'bg-red-900/30 text-red-400 border border-red-800/50' : 'bg-yellow-900/30 text-yellow-400 border border-yellow-800/50') }}">
                                    {{ $application->status == 'pending' ? 'Pending for Admin Review' : ucfirst($application->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                <!-- Image indicators -->
                                <div class="flex space-x-2">
                                    @if($application->valid_id_path)
                                        <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-green-900/30 text-green-400 border border-green-800/50" title="Valid ID Uploaded">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-gray-700 text-gray-500" title="No Valid ID">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </span>
                                    @endif
                                    
                                    @if($application->income_document_path)
                                        <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-green-900/30 text-green-400 border border-green-800/50" title="Income Document Uploaded">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-gray-700 text-gray-500" title="No Income Document">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button class="btn-edit edit-btn" data-application-id="{{ $application->application_id }}" data-status="{{ $application->status }}">
                                    <i class="fas fa-edit"></i> Update Status
                                </button>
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
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancel-edit" class="px-5 py-2.5 text-gray-300 border border-gray-600 rounded-lg hover:bg-gray-700 transition duration-200">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-lg hover:from-cyan-500 hover:to-blue-500 transition duration-200 shadow-md">
                            Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- GCash Payment Details Modal -->
<div id="gcash-modal" class="modal-container">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-700 modal-header">
            <h3 class="text-2xl font-bold text-gray-200">GCash Payment Details</h3>
            <button id="close-gcash-modal" class="text-gray-500 hover:text-gray-300 text-2xl p-2">&times;</button>
        </div>
        <div id="gcash-details-content" class="mb-6 modal-body">
            <!-- GCash details will be loaded here -->
        </div>
        <div class="flex justify-end pt-4 border-t border-gray-700 modal-footer">
            <button id="close-gcash-details" class="px-6 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-600 transition duration-200">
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
                            if (!data.booking) {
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
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${getStatusClass(data.booking.status)}">
                    ${getStatusText(data.booking.status)}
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
                            <p class="font-medium text-gray-200">${data.booking.client_name || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.booking.client_email || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.booking.client_profile_phone || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.booking.property_name || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.booking.property_location || 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.booking.move_in_date ? new Date(data.booking.move_in_date).toLocaleDateString() : 'N/A'}</p>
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
                            <p class="font-medium text-gray-200">${data.booking.number_of_occupants || 'N/A'}</p>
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
                        ${data.booking.valid_id_path ? `
                        <div class="mt-3">
                            <img src="${data.booking.valid_id_path.startsWith('http') ? data.booking.valid_id_path : (data.booking.valid_id_path.startsWith('/storage/') ? data.booking.valid_id_path : (data.booking.valid_id_path.startsWith('storage/') ? '/' + data.booking.valid_id_path : '/storage/' + data.booking.valid_id_path))}" alt="Valid ID" class="w-full h-auto rounded-lg border border-gray-600 max-h-60 object-contain">
                        </div>
                        ` : `
                        <p class="text-gray-400 text-sm">No valid ID uploaded</p>
                        `}
                    </div>
                    
                    <!-- Income Document -->
                    <div class="bg-gray-800/30 rounded-lg p-5 border border-gray-700">
                        <h5 class="font-medium text-gray-200 mb-3">Income Document</h5>
                        <p class="text-sm text-gray-400 mb-2">Type: ${data.booking.income_document_type || 'N/A'}</p>
                        ${data.booking.income_document_path ? `
                        <div class="mt-3">
                            <img src="${data.booking.income_document_path.startsWith('http') ? data.booking.income_document_path : (data.booking.income_document_path.startsWith('/storage/') ? data.booking.income_document_path : (data.booking.income_document_path.startsWith('storage/') ? '/' + data.booking.income_document_path : '/storage/' + data.booking.income_document_path))}" alt="Income Document" class="w-full h-auto rounded-lg border border-gray-600 max-h-60 object-contain">
                        </div>
                        ` : `
                        <p class="text-gray-400 text-sm">No income document uploaded</p>
                        `}
                    </div>
                </div>
            </div>
            
            <!-- Application Summary -->
            <div class="lg:col-span-2 bg-gradient-to-br from-blue-900/20 to-indigo-900/20 rounded-lg p-5 border border-blue-800/30">
                <h4 class="font-semibold text-lg text-gray-200 mb-4 pb-2 border-b border-blue-800/30">Application Summary</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700 shadow-sm">
                        <p class="text-sm text-gray-400">Income Document Type</p>
                        <p class="text-xl font-bold text-gray-200">${data.booking.income_document_type || 'N/A'}</p>
                    </div>
                    
                    <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700 shadow-sm">
                        <p class="text-sm text-gray-400">Status</p>
                        <p class="text-xl font-bold ${getStatusClass(data.booking.status)}">
                            ${getStatusText(data.booking.status)}
                        </p>
                    </div>
                    
                    <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700 shadow-sm">
                        <p class="text-sm text-gray-400">Created At</p>
                        <p class="text-xl font-bold text-gray-200">${data.booking.created_at ? new Date(data.booking.created_at).toLocaleDateString() : 'N/A'}</p>
                    </div>
                </div>
                
                <!-- Additional Information -->
                <div class="mt-5 pt-5 border-t border-blue-800/30">
                    <h5 class="font-medium text-gray-200 mb-3">Message to Landlord</h5>
                    <div class="bg-gray-800/30 p-4 rounded-lg border border-gray-700">
                        <p class="font-medium text-gray-200">${data.booking.message_to_landlord || 'No message provided'}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
`;
                            
                            // Add event listener for GCash details button if it exists
                            const gcashButton = document.getElementById('view-gcash-details');
                            if (gcashButton) {
                                gcashButton.addEventListener('click', function() {
                                    // Close current modal
                                    document.getElementById('view-booking-modal').classList.remove('show');
                                    
                                    // Show GCash modal with details
                                    showGcashDetails(applicationId);
                                });
                            }
                        } else {
                            document.getElementById('application-details-content').innerHTML = `<p class="text-red-500 text-center py-4">Error loading application details: ${data.message || 'Unknown error'}</p>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching booking details:', error);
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
                button.addEventListener('click', function() {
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
                                if (!data.booking) {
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
                                                <p class="font-semibold text-gray-200 text-lg">${data.booking.client_name || 'N/A'}</p>
                                            </div>
                                            <div class="bg-blue-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Client Email</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.booking.client_email || 'N/A'}</p>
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
                                                <p class="font-semibold text-gray-200 text-lg">${data.booking.client_profile_phone || 'N/A'}</p>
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
                                                <p class="font-semibold text-gray-200 text-lg">${data.booking.property_name || 'N/A'}</p>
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
                                                <p class="font-semibold text-gray-200 text-lg">${data.booking.property_location || 'N/A'}</p>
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
                                                <p class="font-semibold text-gray-200 text-lg">${data.booking.move_in_date ? new Date(data.booking.move_in_date).toLocaleDateString() : 'N/A'}</p>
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
                                                <p class="font-semibold text-gray-200 text-lg">${data.booking.number_of_occupants || 'N/A'}</p>
                                            </div>
                                            <div class="bg-pink-900/30 p-3 rounded-full">
                                                <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between p-4 bg-gray-800/50 border border-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <p class="text-gray-400 text-sm font-medium">Income Document Type</p>
                                                <p class="font-semibold text-gray-200 text-lg">${data.booking.income_document_type || 'N/A'}</p>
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
                                                <p class="font-semibold text-gray-200 text-lg">${getStatusText(data.booking.status) || data.booking.status || 'N/A'}</p>
                                            </div>
                                            <div class="flex items-center justify-center w-10 h-10 rounded-full ${getStatusClass(data.booking.status).includes('yellow') ? 'bg-yellow-900/30' : getStatusClass(data.booking.status).includes('green') ? 'bg-green-900/30' : getStatusClass(data.booking.status).includes('red') ? 'bg-red-900/30' : 'bg-gray-700'}">
                                                <div class="w-4 h-4 rounded-full ${getStatusClass(data.booking.status).includes('yellow') ? 'bg-yellow-400' : getStatusClass(data.booking.status).includes('green') ? 'bg-green-400' : getStatusClass(data.booking.status).includes('red') ? 'bg-red-400' : getStatusClass(data.booking.status).includes('gray') ? 'bg-gray-400' : 'bg-gray-400'}"></div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                                
                                // Set the application ID in the form
                                document.getElementById('application-id').value = applicationId;
                                
                                // Set the current status in the dropdown
                                const statusSelect = document.getElementById('status');
                                statusSelect.value = data.booking.status;
                            } else {
                                document.getElementById('edit-application-details').innerHTML = `<p class="text-red-500 text-center py-4">Error loading application details: ${data.message || 'Unknown error'}</p>`;
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching booking details:', error);
                            document.getElementById('edit-application-details').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the application details: ${error.message || 'Unknown error'}</p>`;
                        });
                });
            });
            
            // Close modal handlers
            document.getElementById('close-edit-modal').addEventListener('click', function() {
                document.getElementById('edit-status-modal').classList.remove('show');
            });
            
            document.getElementById('cancel-edit').addEventListener('click', function() {
                document.getElementById('edit-status-modal').classList.remove('show');
            });
            
            // Close view modal handlers
            document.getElementById('close-view-modal').addEventListener('click', function() {
                document.getElementById('view-application-modal').classList.remove('show');
            });
            
            document.getElementById('close-view-details').addEventListener('click', function() {
                document.getElementById('view-application-modal').classList.remove('show');
            });
            
            // Close GCash modal handlers
            document.getElementById('close-gcash-modal').addEventListener('click', function() {
                document.getElementById('gcash-modal').classList.remove('show');
            });
            
            document.getElementById('close-gcash-details').addEventListener('click', function() {
                document.getElementById('gcash-modal').classList.remove('show');
            });
            
            // Close modals when clicking outside
            document.getElementById('edit-status-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            document.getElementById('view-application-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
            document.getElementById('gcash-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
            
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
                            const statusBadge = row.querySelector('td:nth-child(10) span');
                            if (statusBadge) {
                                statusBadge.textContent = getStatusText(newStatus);
                                statusBadge.className = 'px-2 py-1 text-xs rounded-full ' + getStatusClass(newStatus);
                            }
                            
                            // If status is approved or rejected, remove the row from the table
                            if (newStatus === 'approved' || newStatus === 'rejected') {
                                row.remove();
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
                    alert('An error occurred while updating the status.');
                })
                .finally(() => {
                    // Reset button state
                    if (submitBtn) {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }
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
                var statusTexts = {
                    'pending': 'Pending for Admin Review',
                    'reserved': 'Reserved',
                    'confirmed': 'Confirmed',
                    'active': 'Active',
                    'completed': 'Completed',
                    'cancelled': 'Cancelled',
                    'rejected': 'Rejected'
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
                    'rejected': 'bg-red-900/50 text-red-400'
                };
                return statusClasses[status] || 'bg-gray-700 text-gray-300';
            }
            
            // Helper function to get payment status text and class
            function getPaymentStatusText(status) {
                var statusTexts = {
                    'pending': 'Pending',
                    'pending_verification': 'Pending Verification',
                    'paid': 'Paid',
                    'rejected': 'Rejected'
                };
                return statusTexts[status] || status.charAt(0).toUpperCase() + status.slice(1);
            }
            
            function getPaymentStatusClass(status) {
                var statusClasses = {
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
            
            // Function to show GCash details modal
            function showGcashDetails(applicationId) {
                // Show loading state
                document.getElementById('gcash-details-content').innerHTML = '<p class="text-center py-4 text-gray-400">Loading GCash payment details...</p>';
                const gcashModal = document.getElementById('gcash-modal');
                gcashModal.classList.add('show');
                
                // Fetch GCash payment details
                fetch(`/owner/applications/details/${applicationId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success && data.booking) {
                            // Render GCash details content
                            document.getElementById('gcash-details-content').innerHTML = `
                                <div class="bg-gradient-to-br from-gray-800/50 to-gray-900/50 rounded-xl border border-cyan-500/20 backdrop-blur-sm overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-900/30 to-indigo-900/30 px-6 py-4 border-b border-cyan-500/20">
                                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                            <div>
                                                <h3 class="text-xl font-bold text-cyan-300">GCash Payment Details</h3>
                                                <p class="text-sm text-gray-400 mt-1">Application ID: ${applicationId}</p>
                                            </div>
                                            <div class="mt-3 md:mt-0">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
                                                    Pending Verification
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="p-6">
                                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                            <!-- Client Information -->
                                            <div class="bg-gray-800/30 rounded-lg p-5 border border-cyan-500/10 backdrop-blur-sm">
                                                <h4 class="font-semibold text-lg text-cyan-300 mb-4 pb-2 border-b border-cyan-500/10">Client Information</h4>
                                                <div class="space-y-4">
                                                    <div class="flex items-start">
                                                        <div class="flex-shrink-0 bg-blue-500/20 p-2 rounded-lg border border-blue-500/30">
                                                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                            </svg>
                                                        </div>
                                                        <div class="ml-4">
                                                            <p class="text-sm text-gray-400">Full Name</p>
                                                            <p class="font-medium text-gray-200">${data.booking.client_name || 'N/A'}</p>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="flex items-start">
                                                        <div class="flex-shrink-0 bg-purple-500/20 p-2 rounded-lg border border-purple-500/30">
                                                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                            </svg>
                                                        </div>
                                                        <div class="ml-4">
                                                            <p class="text-sm text-gray-400">Email Address</p>
                                                            <p class="font-medium text-gray-200">${data.booking.client_email || 'N/A'}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Payment Information -->
                                            <div class="bg-gray-800/30 rounded-lg p-5 border border-cyan-500/10 backdrop-blur-sm">
                                                <h4 class="font-semibold text-lg text-cyan-300 mb-4 pb-2 border-b border-cyan-500/10">Payment Information</h4>
                                                <div class="space-y-4">
                                                    <div class="flex items-start">
                                                        <div class="flex-shrink-0 bg-green-500/20 p-2 rounded-lg border border-green-500/30">
                                                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                        </div>
                                                        <div class="ml-4">
                                                            <p class="text-sm text-gray-400">Amount</p>
                                                            <p class="font-medium text-gray-200">₱${data.booking.deposit_amount ? parseFloat(data.booking.deposit_amount).toFixed(2) : '0.00'}</p>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="flex items-start">
                                                        <div class="flex-shrink-0 bg-yellow-500/20 p-2 rounded-lg border border-yellow-500/30">
                                                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                                            </svg>
                                                        </div>
                                                        <div class="ml-4">
                                                            <p class="text-sm text-gray-400">Reference Number</p>
                                                            <p class="font-medium text-gray-200">${data.booking.payment_reference || 'Not provided'}</p>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="flex items-start">
                                                        <div class="flex-shrink-0 bg-indigo-500/20 p-2 rounded-lg border border-indigo-500/30">
                                                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                            </svg>
                                                        </div>
                                                        <div class="ml-4">
                                                            <p class="text-sm text-gray-400">Payment Date</p>
                                                            <p class="font-medium text-gray-200">${data.booking.payment_date ? new Date(data.booking.payment_date).toLocaleDateString() : 'N/A'}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                            
                            // Add event listeners for verify and reject buttons
                            document.getElementById('verify-payment-btn').addEventListener('click', function() {
                                if (confirm('Are you sure you want to verify this payment?')) {
                                    verifyPayment(applicationId);
                                }
                            });
                            
                            document.getElementById('reject-payment-btn').addEventListener('click', function() {
                                const reason = prompt('Please provide a reason for rejecting this payment:');
                                if (reason !== null && reason.trim() !== '') {
                                    rejectPayment(applicationId, reason.trim());
                                } else if (reason !== null) {
                                    alert('A reason is required to reject the payment.');
                                }
                            });
                        } else {
                            document.getElementById('gcash-details-content').innerHTML = `<p class="text-red-500 text-center py-4">Error loading GCash payment details: ${data.message || 'Unknown error'}</p>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching GCash payment details:', error);
                        document.getElementById('gcash-details-content').innerHTML = `<p class="text-red-500 text-center py-4">An error occurred while loading the GCash payment details: ${error.message || 'Unknown error'}</p>`;
                    });
            }
            
            // Function to verify payment
            function verifyPayment(applicationId) {
                // Show loading state on button
                const verifyBtn = document.getElementById('verify-payment-btn');
                const originalText = verifyBtn.innerHTML;
                verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Verifying...';
                verifyBtn.disabled = true;
                
                // Send AJAX request to verify payment
                fetch(`/owner/gcash-payments/verify/${applicationId}`, {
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
                        // Close modal
                        document.getElementById('gcash-modal').classList.remove('show');
                        
                        // Show success message
                        alert(data.message);
                        
                        // Reload the page to update the application status
                        location.reload();
                    } else {
                        alert('Error verifying payment: ' + (data.message || 'Unknown error occurred'));
                    }
                })
                .catch(error => {
                    console.error('Error verifying payment:', error);
                    alert('An error occurred while verifying the payment: ' + error.message);
                })
                .finally(() => {
                    // Reset button state
                    if (verifyBtn) {
                        verifyBtn.innerHTML = originalText;
                        verifyBtn.disabled = false;
                    }
                });
            }
            
            // Function to reject payment
            function rejectPayment(applicationId, reason) {
                // If reason wasn't provided through parameter, prompt for it
                if (!reason || reason.trim() === '') {
                    reason = prompt('Please provide a reason for rejecting this payment:');
                    if (reason === null || reason.trim() === '') {
                        alert('A reason is required to reject the payment.');
                        return;
                    }
                    reason = reason.trim();
                }
                
                // Show loading state on button
                const rejectBtn = document.getElementById('reject-payment-btn');
                const originalText = rejectBtn.innerHTML;
                rejectBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Rejecting...';
                rejectBtn.disabled = true;
                
                // Send AJAX request to reject payment
                fetch(`/owner/gcash-payments/reject/${applicationId}`, {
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
                        // Close modal
                        document.getElementById('gcash-modal').classList.remove('show');
                        
                        // Show success message
                        alert(data.message);
                        
                        // Reload the page to update the application status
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
                    if (rejectBtn) {
                        rejectBtn.innerHTML = originalText;
                        rejectBtn.disabled = false;
                    }
                });
            }
        }, 100); // End of setTimeout
    }
</script>