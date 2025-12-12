<x-layout />
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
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
      <h1 class="text-3xl font-bold text-gray-800">My Visit Requests</h1>
      <p class="text-gray-600">Manage your property visit requests</p>
    </div>

    <!-- Tabs -->
  <div class="border-b border-gray-200 mb-8">
      <x-Client.navigation :pending-applications-count="$pendingApplicationsCount ?? 0" />
    </div>

    <!-- Container -->
    <div class="bg-white rounded-lg shadow-md p-6 flex-grow">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">My Visit Requests</h2>
        <a href="{{ route('client.findingapartment') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
          Request New Visit
        </a>
      </div>

      @if($visitRequests->count() > 0)
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white">
            <thead>
              <tr class="bg-gray-100">
                <th class="py-3 px-4 text-left">Request ID</th>
                <th class="py-3 px-4 text-left">Property</th>
                <th class="py-3 px-4 text-left">Preferred Date & Time</th>
                <th class="py-3 px-4 text-left">Alternative Date & Time</th>
                <th class="py-3 px-4 text-left">Purpose</th>
                <th class="py-3 px-4 text-left">Status</th>
                <th class="py-3 px-4 text-left">Date Submitted</th>
              </tr>
            </thead>
            <tbody>
              @foreach($visitRequests as $request)
                <tr class="border-b hover:bg-gray-50 cursor-pointer" onclick="openRequestDetailsModal('{{ $request->visit_request_id }}')">
                  <td class="py-3 px-4">{{ $request->visit_request_id }}</td>
                  <td class="py-3 px-4">
                    <div class="font-medium">{{ $request->property_name ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-500">{{ $request->property_location ?? 'N/A' }}</div>
                  </td>
                  <td class="py-3 px-4">
                    {{ $request->preferred_date ? \Carbon\Carbon::parse($request->preferred_date)->format('M d, Y') : 'N/A' }}
                    <br>
                    <span class="text-sm text-gray-500">{{ $request->preferred_time ?? 'N/A' }}</span>
                  </td>
                  <td class="py-3 px-4">
                    {{ $request->alternative_date ? \Carbon\Carbon::parse($request->alternative_date)->format('M d, Y') : 'N/A' }}
                    <br>
                    <span class="text-sm text-gray-500">{{ $request->alternative_time ?? 'N/A' }}</span>
                  </td>
                  <td class="py-3 px-4">
                    {{ $request->purpose_of_visit ?? 'N/A' }}
                    @if($request->other_purpose)
                      <br><span class="text-sm text-gray-500">Other: {{ $request->other_purpose }}</span>
                    @endif
                  </td>
                  <td class="py-3 px-4">
                    @if($request->status == 'pending')
                      <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                    @elseif($request->status == 'approved')
                      <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Approved</span>
                    @elseif($request->status == 'rejected')
                      <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>
                    @elseif($request->status == 'completed')
                      <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Completed</span>
                    @else
                      <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ ucfirst($request->status) }}</span>
                    @endif
                  </td>
                  <td class="py-3 px-4">{{ $request->created_at ? \Carbon\Carbon::parse($request->created_at)->format('M d, Y') : 'N/A' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">No visit requests</h3>
          <p class="mt-1 text-sm text-gray-500">Get started by requesting a visit to an apartment.</p>
          <div class="mt-6">
            <a href="{{ route('client.findingapartment') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
              Browse Apartments
            </a>
          </div>
        </div>
      @endif
    </div>
  </div>
</main>

<!-- Request Details Modal -->
<div id="requestDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800" id="detailsModalTitle">Visit Request Details</h3>
        <button onclick="closeRequestDetailsModal()" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="requestDetailsContent" class="space-y-6">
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
            <div>
              <label class="block text-gray-700 font-medium mb-2">Property Name</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Property name will be populated here --></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Location</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Location will be populated here --></p>
            </div>
          </div>
        </div>
        
        <!-- Client Information -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">2</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Client Information</h4>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Client Name</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Client name will be populated here --></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Email Address</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Email will be populated here --></p>
            </div>
          </div>
        </div>
        
        <!-- Visit Request Details -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">3</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Visit Request Details</h4>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Request ID</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Request ID will be populated here --></p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 font-medium mb-2">Preferred Date</label>
                <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Preferred date will be populated here --></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Preferred Time</label>
                <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Preferred time will be populated here --></p>
              </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 font-medium mb-2">Alternative Date</label>
                <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Alternative date will be populated here --></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Alternative Time</label>
                <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Alternative time will be populated here --></p>
              </div>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Purpose of Visit</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Purpose will be populated here --></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Additional Notes</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Additional notes will be populated here --></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Status</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg">
                <!-- Status badge will be populated here -->
              </p>
            </div>
            
            <div id="rejection-notes-section" style="display: none;">
              <label class="block text-gray-700 font-medium mb-2">Rejection Notes</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg" id="rejection-notes-content"><!-- Rejection notes will be populated here --></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Date Submitted</label>
              <p class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"><!-- Date submitted will be populated here --></p>
            </div>
          </div>
        </div>
        
        <!-- Valid ID Document -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">4</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Valid ID Document</h4>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center">
              <i class="fas fa-id-card text-3xl text-gray-400 mb-2"></i>
              <p class="text-gray-600">No Valid ID uploaded</p>
            </div>
          </div>
        </div>
        
        <!-- Terms Agreement -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">5</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Terms Agreement</h4>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div class="flex items-center">
              <input type="checkbox" id="termsAgreed" class="mr-3" disabled>
              <label for="termsAgreed" class="text-gray-700">I agree to the terms and conditions for property visits</label>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal made purely presentational as requested -->
<script>
  // Function to open the request details modal and fetch data
  function openRequestDetailsModal(requestId) {
    // Show loading state
    const modal = document.getElementById('requestDetailsModal');
    modal.classList.remove('hidden');
    
    // Fetch request details
    fetch(`/client/visit-requests/details/${requestId}`, {
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        const request = data.visitRequest;
        
        // Check if we have all the data we need
        if (!request) {
          alert('No visit request data found.');
          closeRequestDetailsModal();
          return;
        }
        
        // Simple approach - directly target elements by their position
        try {
          // Property Information
          const propertyElements = document.querySelectorAll('#requestDetailsContent > div:nth-child(1) .px-4.py-3');
          if (propertyElements.length >= 2) {
            propertyElements[0].textContent = request.property_name || 'N/A';
            propertyElements[1].textContent = request.property_location || 'N/A';
          }
          
          // Client Information
          const clientElements = document.querySelectorAll('#requestDetailsContent > div:nth-child(2) .px-4.py-3');
          if (clientElements.length >= 2) {
            clientElements[0].textContent = request.client_name || 'N/A';
            clientElements[1].textContent = request.client_email || 'N/A';
          }
          
          // Visit Request Details
          const requestDetailElements = document.querySelectorAll('#requestDetailsContent > div:nth-child(3) .px-4.py-3');
          if (requestDetailElements.length >= 8) {
            // Request ID
            requestDetailElements[0].textContent = request.visit_request_id || 'N/A';
            
            // Preferred Date & Time
            requestDetailElements[1].textContent = 
              request.preferred_date ? new Date(request.preferred_date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) : 'N/A';
            requestDetailElements[2].textContent = request.preferred_time || 'N/A';
            
            // Alternative Date & Time
            requestDetailElements[3].textContent = 
              request.alternative_date ? new Date(request.alternative_date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) : 'N/A';
            requestDetailElements[4].textContent = request.alternative_time || 'N/A';
            
            // Purpose of Visit
            requestDetailElements[5].textContent = request.purpose_of_visit || 'N/A';
            
            // Additional Notes
            requestDetailElements[6].textContent = request.additional_notes || 'N/A';
            
            // Status (special handling for badge)
            const statusElement = requestDetailElements[7];
            if (statusElement) {
              let statusBadge = '';
              switch(request.status) {
                case 'pending':
                  statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>';
                  break;
                case 'approved':
                  statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Approved</span>';
                  break;
                case 'rejected':
                  statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>';
                  break;
                case 'completed':
                  statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Completed</span>';
                  break;
                default:
                  statusBadge = `<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">${request.status ? request.status.charAt(0).toUpperCase() + request.status.slice(1) : 'N/A'}</span>`;
              }
              statusElement.innerHTML = statusBadge;
              
              // Show rejection notes section only if status is rejected
              const rejectionNotesSection = document.getElementById('rejection-notes-section');
              if (rejectionNotesSection) {
                if (request.status === 'rejected' && request.rejection_notes) {
                  document.getElementById('rejection-notes-content').textContent = request.rejection_notes;
                  rejectionNotesSection.style.display = 'block';
                } else {
                  rejectionNotesSection.style.display = 'none';
                }
              }
            }
            
            // Date Submitted
            const dateSubmittedElement = requestDetailElements[9];
            if (dateSubmittedElement) {
              dateSubmittedElement.textContent = 
                request.created_at ? new Date(request.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) : 'N/A';
            }
          }
          
          // Valid ID Document
          const idDocumentContainer = document.querySelector('#requestDetailsContent > div:nth-child(4) .border-2');
          if (idDocumentContainer) {
            if (request.valid_id_path) {
              // If there's a valid ID path, display the image directly
              idDocumentContainer.innerHTML = `
                <p class="text-gray-600 mb-2">Valid ID uploaded:</p>
                <img src="${request.valid_id_path}" alt="Valid ID Document" class="max-w-full h-auto rounded-lg border border-gray-300" onerror="this.src='https://placehold.co/300x200/1e293b/94a3b8?text=Valid+ID'">
              `;
            } else {
              // No ID uploaded
              idDocumentContainer.innerHTML = `
                <i class="fas fa-id-card text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">No Valid ID uploaded</p>
              `;
            }
          }
          
          // Terms Agreement
          const termsCheckbox = document.getElementById('termsAgreed');
          if (termsCheckbox) {
            termsCheckbox.checked = request.terms_agreed === 1 || request.terms_agreed === true;
          }
        } catch (e) {
          console.error('Error populating modal:', e);
          alert('Error populating modal: ' + e.message);
        }
      } else {
        alert('Failed to load request details: ' + (data.message || 'Unknown error'));
        closeRequestDetailsModal();
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred while loading request details: ' + error.message);
      closeRequestDetailsModal();
    });
  }
  
  // Simple function to close the modal
  function closeRequestDetailsModal() {
    document.getElementById('requestDetailsModal').classList.add('hidden');
  }
  
  // Close modal when clicking outside
  document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('requestDetailsModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeRequestDetailsModal();
      }
    });
  });
</script>

