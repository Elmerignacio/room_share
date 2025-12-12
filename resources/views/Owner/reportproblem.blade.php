<x-layout />
<x-owner.sidebar />

@php
use Illuminate\Support\Str;
@endphp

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
    
    .status-in-progress {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .status-resolved {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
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
    /* Lightbox styles */
    .lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        z-index: 10000;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(5px);
    }
    
    .lightbox.show {
        display: flex;
    }
    
    .lightbox-content {
        max-width: 90vw;
        max-height: 90vh;
        object-fit: contain;
        border-radius: 0.5rem;
        box-shadow: 0 0 40px rgba(56, 189, 248, 0.5);
        border: 2px solid rgba(56, 189, 248, 0.5);
    }
    
    .lightbox-video {
        max-width: 90vw;
        max-height: 90vh;
        border-radius: 0.5rem;
        box-shadow: 0 0 40px rgba(56, 189, 248, 0.5);
        border: 2px solid rgba(56, 189, 248, 0.5);
    }
    
    /* Mobile responsive adjustments */
    @media (max-width: 768px) {
        .lightbox-content,
        .lightbox-video {
            max-width: 95vw;
            max-height: 85vh;
        }
        
        .lightbox-close {
            font-size: 2rem;
            width: 40px;
            height: 40px;
            top: 10px;
            right: 10px;
            line-height: 1;
            text-align: center;
            padding: 0;
        }
    }
    
    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 20px;
        color: white;
        font-size: 3rem;
        cursor: pointer;
        background: rgba(30, 41, 59, 0.7);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.3s ease;
        line-height: 1;
        text-align: center;
        padding: 0;
    }
    
    .lightbox-close:hover {
        background: rgba(239, 68, 68, 0.8);
    }
    
    .clickable-media {
        cursor: zoom-in;
        transition: all 0.3s ease;
    }
    
    .clickable-media:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
        border-color: rgba(56, 189, 248, 0.5);
    }
</style>

<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white">
    <div class="mt-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
            Problem Reports
        </h1>
        <p class="text-gray-400 mt-2">Manage problem reports from tenants</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-cyan-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Reports</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">
                        {{ $reports->count() }}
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
                    <h3 class="text-gray-400 text-sm">Pending Reports</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">
                        {{ $reports->where('status', 'pending')->count() }}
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
                    <h3 class="text-gray-400 text-sm">In Progress</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-500">
                        {{ $reports->where('status', 'in_progress')->count() }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-blue-500/10">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-yellow-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Resolved</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 to-orange-500">
                        {{ $reports->where('status', 'resolved')->count() }}
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-yellow-500/10">
                    <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="mt-8 futuristic-card">
        <div class="px-6 py-5 border-b border-gray-700">
            <h2 class="text-xl font-bold text-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                All Problem Reports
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
                    <input type="text" placeholder="Search reports..."
                        class="w-full md:w-80 pl-10 pr-4 py-3 bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300"/>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left divide-y divide-gray-700 futuristic-table">
                    <thead class="bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">REPORT ID</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">TITLE</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">PROPERTY</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">CLIENT</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">STATUS</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-cyan-400 uppercase tracking-wider">DATE SUBMITTED</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @if(isset($reports) && $reports->count() > 0)
                            @foreach($reports as $report)
                                <tr class="hover:bg-gray-800/50 cursor-pointer report-row" data-report-id="{{ $report->report_id }}">
                                    <td class="px-6 py-4">{{ $report->report_id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-200">{{ $report->title }}</div>
                                        <div class="text-sm text-gray-400">{{ Str::limit($report->description, 50) }}</div>
                                    </td>
                                    <td class="px-6 py-4">{{ $report->property_name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">{{ $report->client_name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">
                                        @if($report->status == 'pending')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">Pending</span>
                                        @elseif($report->status == 'in_progress')
                                            <span class="px-2 py-1 text-xs rounded-full bg-blue-500/20 text-blue-300 border border-blue-500/30">In Progress</span>
                                        @elseif($report->status == 'resolved')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-500/20 text-green-300 border border-green-500/30">Resolved</span>
                                        @elseif($report->status == 'rejected')
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-500/20 text-red-300 border border-red-500/30">Rejected</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-500/20 text-gray-300 border border-gray-500/30">{{ ucfirst($report->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $report->created_at ? \Carbon\Carbon::parse($report->created_at)->format('M d, Y') : 'N/A' }}</td>
                                 
                                </tr>
                        @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="text-lg">No problem reports found</p>
                                        <p class="text-sm mt-1">Tenants haven't submitted any problem reports yet.</p>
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

<!-- Report Details Modal -->
<div id="reportDetailsModal" class="modal-container">
    <div class="modal-content">
        <div class="modal-header">
            <div class="flex justify-between items-center">
                <h3 class="text-2xl font-bold text-white">Report Details</h3>
                <button id="closeReportModal" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <div class="modal-body">
            <div id="reportDetailsContent">
                <!-- Report details will be loaded here -->
            </div>
        </div>
        
        <div class="modal-footer">
            <div class="flex justify-end space-x-3">
                <button id="closeModalBtn" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div id="updateStatusModal" class="modal-container">
    <div class="modal-content">
        <div class="modal-header">
            <div class="flex justify-between items-center">
                <h3 class="text-2xl font-bold text-white">Update Report Status</h3>
                <button id="closeUpdateStatusModal" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <div class="modal-body">
            <div id="updateStatusMessage" class="hidden mb-4 p-3 rounded-lg"></div>
            <form id="updateStatusForm">
                @csrf
                <input type="hidden" id="reportIdInput" name="report_id">
                <div class="mb-6">
                    <label for="statusSelect" class="block text-gray-300 font-medium mb-2">New Status</label>
                    <select id="statusSelect" name="status" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500">
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" id="cancelUpdateStatusBtn" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Show report details modal
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure modals are hidden on page load
        document.querySelectorAll('.modal-container').forEach(modal => {
            modal.classList.remove('show');
        });
        
        // Make entire row clickable
        document.querySelectorAll('.report-row').forEach(row => {
            row.addEventListener('click', function() {
                const reportId = this.getAttribute('data-report-id');
                openReportDetailsModal(reportId);
            });
        });
        
        // Close modal buttons
        document.getElementById('closeReportModal').addEventListener('click', closeReportDetailsModal);
        document.getElementById('closeModalBtn').addEventListener('click', closeReportDetailsModal);
        document.getElementById('closeUpdateStatusModal').addEventListener('click', closeUpdateStatusModal);
        document.getElementById('cancelUpdateStatusBtn').addEventListener('click', closeUpdateStatusModal);
        
        // Close modals when clicking outside
        document.querySelectorAll('.modal-container').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        });
        
        // Update status form submission
        document.getElementById('updateStatusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            updateReportStatus();
        });
    });
    
    // Function to open report details modal
    function openReportDetailsModal(reportId) {
        // Show loading state
        const modalContent = document.getElementById('reportDetailsContent');
        modalContent.innerHTML = `
            <div class="flex justify-center items-center py-10">
                <svg class="animate-spin h-10 w-10 text-cyan-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        `;
        
        // Show modal
        document.getElementById('reportDetailsModal').classList.add('show');
        
        // Construct URL
        const url = `/owner/report-problem/details/${reportId}`;
        
        // Fetch report details
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Format dates
                    const createdAt = new Date(data.report.created_at).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                    
                    const updatedAt = new Date(data.report.updated_at).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                    
                    // Build status badge
                    let statusBadge = '';
                    switch(data.report.status) {
                        case 'pending':
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">Pending</span>';
                            break;
                        case 'in_progress':
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-blue-500/20 text-blue-300 border border-blue-500/30">In Progress</span>';
                            break;
                        case 'resolved':
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-green-500/20 text-green-300 border border-green-500/30">Resolved</span>';
                            break;
                        case 'rejected':
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-red-500/20 text-red-300 border border-red-500/30">Rejected</span>';
                            break;
                        default:
                            statusBadge = `<span class="px-2 py-1 text-xs rounded-full bg-gray-500/20 text-gray-300 border border-gray-500/30">${ucfirst(data.report.status)}</span>`;
                    }
                    
                    // Build media section
                    let mediaSection = '';
                    if (data.report.image_url || data.report.video_url) {
                        mediaSection = `
                            <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700">
                                <h4 class="font-semibold text-lg text-gray-200 mb-3">Media Attachments</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        `;
                        
                        if (data.report.image_url) {
                            mediaSection += `
                                <div>
                                    <h5 class="text-sm font-medium text-gray-400 mb-2">Image</h5>
                                    <img src="${data.report.image_url}" alt="Report Image" class="clickable-media rounded-lg max-h-64 object-contain border border-gray-700" data-type="image">
                                </div>
                            `;
                        }
                        
                        if (data.report.video_url) {
                            mediaSection += `
                                <div>
                                    <h5 class="text-sm font-medium text-gray-400 mb-2">Video</h5>
                                    <video controls class="clickable-media rounded-lg max-h-64 border border-gray-700" data-type="video">
                                        <source src="${data.report.video_url}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            `;
                        }
                        
                        mediaSection += `
                                </div>
                            </div>
                        `;
                    }
                    
                    // Update modal content
                    modalContent.innerHTML = `
                        <div class="space-y-6">
                            <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <h4 class="font-semibold text-gray-400">Report ID</h4>
                                        <p class="text-gray-200">${data.report.report_id}</p>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-400">Status</h4>
                                        <p>${statusBadge}</p>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-400">Submitted Date</h4>
                                        <p class="text-gray-200">${createdAt}</p>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-400">Last Updated</h4>
                                        <p class="text-gray-200">${updatedAt}</p>
                                    </div>
                                    ${data.report.property_name ? `
                                    <div>
                                        <h4 class="font-semibold text-gray-400">Property</h4>
                                        <p class="text-gray-200">${data.report.property_name}</p>
                                    </div>
                                    ` : ''}
                                    ${data.report.client_name ? `
                                    <div>
                                        <h4 class="font-semibold text-gray-400">Client</h4>
                                        <p class="text-gray-200">${data.report.client_name}</p>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                            
                            <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700">
                                <h4 class="font-semibold text-lg text-gray-200 mb-2">Title</h4>
                                <p class="text-gray-200">${data.report.title}</p>
                            </div>
                            
                            <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700">
                                <h4 class="font-semibold text-lg text-gray-200 mb-2">Description</h4>
                                <p class="text-gray-200 whitespace-pre-wrap">${data.report.description}</p>
                            </div>
                            
                            ${mediaSection}
                            
                            <div class="flex justify-end">
                                <button id="updateStatusBtn" class="px-4 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition" data-report-id="${data.report.report_id}" data-current-status="${data.report.status}">
                                    <i class="fas fa-edit mr-2"></i>Update Status
                                </button>
                            </div>
                        </div>
                    `;
                    
                    // Add event listener to update status button
                    if (document.getElementById('updateStatusBtn')) {
                        document.getElementById('updateStatusBtn').addEventListener('click', function() {
                            const reportId = this.getAttribute('data-report-id');
                            const currentStatus = this.getAttribute('data-current-status');
                            openUpdateStatusModal(reportId, currentStatus);
                        });
                    }
                    
                    // Add click listeners to media elements
                    addMediaClickListeners();
                } else {
                    modalContent.innerHTML = `
                        <div class="bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-lg">
                            <strong class="font-bold">Error! </strong>
                            <span class="block sm:inline">${data.message || 'Failed to load report details.'}</span>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                modalContent.innerHTML = `
                    <div class="bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-lg">
                        <strong class="font-bold">Error! </strong>
                        <span class="block sm:inline">An error occurred while loading report details.</span>
                    </div>
                `;
            });
    }
    
    // Function to close report details modal
    function closeReportDetailsModal() {
        document.getElementById('reportDetailsModal').classList.remove('show');
    }
    
    // Function to open update status modal
    function openUpdateStatusModal(reportId, currentStatus) {
        // Set report ID in hidden input
        document.getElementById('reportIdInput').value = reportId;
        
        // Set current status in select dropdown
        document.getElementById('statusSelect').value = currentStatus;
        
        // Show modal
        document.getElementById('updateStatusModal').classList.add('show');
    }
    
    // Function to close update status modal
    function closeUpdateStatusModal() {
        document.getElementById('updateStatusModal').classList.remove('show');
    }
    
    // Function to update report status
    function updateReportStatus() {
        const reportId = document.getElementById('reportIdInput').value;
        const status = document.getElementById('statusSelect').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const messageDiv = document.getElementById('updateStatusMessage');
        
        // Hide any previous messages
        messageDiv.classList.add('hidden');
        
        // Validate inputs
        if (!reportId || !status) {
            showMessage(messageDiv, 'Missing required information.', 'error');
            return;
        }
        
        // Show loading state on submit button
        const submitBtn = document.querySelector('#updateStatusForm button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Updating...';
        submitBtn.disabled = true;
        
        // Send update request
        fetch(`/owner/report-problem/update/${reportId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                status: status,
                _token: csrfToken
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Show success message
                showMessage(messageDiv, 'Report status updated successfully!', 'success');
                
                // Close modals after a delay
                setTimeout(() => {
                    closeUpdateStatusModal();
                    closeReportDetailsModal();
                    
                    // Reload page to show updated status
                    location.reload();
                }, 1500);
            } else {
                // Show error message
                showMessage(messageDiv, 'Error updating report status: ' + (data.message || 'Unknown error'), 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage(messageDiv, 'An error occurred while updating report status: ' + error.message, 'error');
        })
        .finally(() => {
            // Reset submit button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }
    
    // Helper function to show messages
    function showMessage(element, message, type) {
        element.textContent = message;
        element.classList.remove('hidden', 'bg-red-900/50', 'border-red-700', 'text-red-300', 'bg-green-900/50', 'border-green-700', 'text-green-300');
        
        if (type === 'error') {
            element.classList.add('bg-red-900/50', 'border', 'border-red-700', 'text-red-300');
        } else {
            element.classList.add('bg-green-900/50', 'border', 'border-green-700', 'text-green-300');
        }
        
        element.classList.remove('hidden');
    }
    
    // Helper function to capitalize first letter
    function ucfirst(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
    
    // Lightbox functionality
    function openLightbox(mediaUrl, mediaType) {
        const lightbox = document.getElementById('mediaLightbox');
        const lightboxImg = document.getElementById('lightboxImage');
        const lightboxVideo = document.getElementById('lightboxVideo');
        const videoSource = document.getElementById('lightboxVideoSource');
        
        if (mediaType === 'image') {
            lightboxImg.src = mediaUrl;
            lightboxImg.style.display = 'block';
            lightboxVideo.style.display = 'none';
        } else if (mediaType === 'video') {
            videoSource.src = mediaUrl;
            lightboxVideo.load();
            lightboxVideo.style.display = 'block';
            lightboxImg.style.display = 'none';
        }
        
        lightbox.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    function closeLightbox() {
        const lightbox = document.getElementById('mediaLightbox');
        lightbox.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // Add click event listeners to media elements
    function addMediaClickListeners() {
        // Add click listeners to images
        document.querySelectorAll('.clickable-media[data-type="image"]').forEach(img => {
            img.addEventListener('click', function() {
                openLightbox(this.src, 'image');
            });
        });
        
        // Add click listeners to videos
        document.querySelectorAll('.clickable-media[data-type="video"]').forEach(video => {
            video.addEventListener('click', function() {
                openLightbox(this.querySelector('source').src, 'video');
            });
        });
    }
    
    // Call this function after dynamically loading content
    // Removed DOMContentLoaded listener since it's already registered above
    // Just define the function to be called when needed
</script>

<!-- Lightbox for media attachments -->
<div id="mediaLightbox" class="lightbox">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <img id="lightboxImage" class="lightbox-content" style="display: none;">
    <video id="lightboxVideo" class="lightbox-video" controls style="display: none;">
        <source id="lightboxVideoSource" src="" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</div>