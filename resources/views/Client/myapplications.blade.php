  <x-layout /> 
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  .signature-tab.active {
    border-bottom: 2px solid #3b82f6;
    color: #3b82f6;
    font-weight: 600;
  }
  
  .signature-tab:not(.active) {
    color: #6b7280;
  }
  
  .signature-tab:not(.active):hover {
    color: #374151;
  }
</style>
<main class="flex-1 flex flex-col">
  <x-Client.header :user="$user"/>

  <div class="p-6 flex-grow flex flex-col">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-800">My Applications</h1>
      <p class="text-gray-600">Manage your property applications</p>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200 mb-8">
      <x-Client.navigation :pending-applications-count="$pendingApplicationsCount ?? 0" />
    </div>

    <!-- Container -->
    <div class="bg-white rounded-lg shadow-md p-6 flex-grow">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">My Applications</h2>
        <a href="{{ route('client.findingapartment') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
          Apply for New Apartment
        </a>
      </div>

      @if($applications->count() > 0)
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white">
            <thead>
              <tr class="bg-gray-100">
                <th class="py-3 px-4 text-left">Application ID</th>
                <th class="py-3 px-4 text-left">Property</th>
                <th class="py-3 px-4 text-left">Move-in Date</th>
                <th class="py-3 px-4 text-left">Occupants</th>
                <th class="py-3 px-4 text-left">Duration</th>
                <th class="py-3 px-4 text-left">Status</th>
                <th class="py-3 px-4 text-left">Date Submitted</th>
              </tr>
            </thead>
            <tbody>
              @foreach($applications as $application)
                <tr class="border-b hover:bg-gray-50 cursor-pointer" 
                  @if($application->status == 'approved' || $application->status == 'Approved' || $application->status == 'Contract Accepted' || $application->status == 'Active Tenant')
                    onclick="openContractModal('{{ $application->application_id }}')"
                  @else
                    onclick="openApplicationDetailsModal('{{ $application->application_id }}')"
                  @endif
                >
                  <td class="py-3 px-4">{{ $application->application_id }}</td> 
                  <td class="py-3 px-4">
                    <div class="font-medium">{{ $application->property_name ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-500">{{ $application->property_location ?? 'N/A' }}</div>
                  </td>
                  <td class="py-3 px-4">{{ $application->move_in_date ? \Carbon\Carbon::parse($application->move_in_date)->format('M d, Y') : 'N/A' }}</td>
                  <td class="py-3 px-4">{{ $application->number_of_occupants }}</td>
                  <td class="py-3 px-4">{{ $application->contract_duration ? $application->contract_duration . ' months' : 'N/A' }}</td>
                  <td class="py-3 px-4">
                    @if($application->status == 'pending' || $application->status == 'Pending for Admin Review')
                      <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending for Admin Review</span>
                    @elseif($application->status == 'approved' || $application->status == 'Approved')
                      <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Approved</span>
                        <button onclick="event.stopPropagation(); openContractModal('{{ $application->application_id }}')" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                          View Contract
                        </button>
                      </div>
                    @elseif($application->status == 'Active Tenant')
                      <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active Tenant</span>
                        <button onclick="event.stopPropagation(); openContractModal('{{ $application->application_id }}')" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                          View Contract
                        </button>
                      </div>
                    @elseif($application->status == 'Awaiting Landlord Final Approval')
                      <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Awaiting Landlord Final Approval</span>
                    @elseif($application->status == 'rejected')
                      <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>
                        @if(isset($application->rejection_reason) && $application->rejection_reason)
                          <span class="text-red-600 text-xs font-medium" title="{{ $application->rejection_reason }}">
                            Reason: {{ \Illuminate\Support\Str::limit($application->rejection_reason, 30) }}
                          </span>
                        @endif
                      </div>
                    @elseif($application->status == 'returned' || $application->status == 'Returned – Incomplete Requirements')
                      <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-800">Returned – Incomplete Requirements</span>
                        <button onclick="event.stopPropagation(); openEditModal('{{ $application->application_id }}')" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                          Edit Application
                        </button>
                      </div>
                    @elseif($application->status == 'For Landlord Review')
                      <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">For Landlord Review</span>
                    @elseif($application->status == 'Contract Accepted')
                      <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Contract Accepted - Awaiting Payment</span>
                        <button onclick="event.stopPropagation(); openContractModal('{{ $application->application_id }}')" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                          View Contract
                        </button>
                      </div>
                    @elseif($application->status == 'Awaiting Landlord Final Approval')
                      <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Awaiting Landlord Final Approval</span>
                    @elseif($application->status == 'Pending payment')
                      <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending Payment</span>
                        <span class="text-gray-600 text-xs font-medium">
                          Awaiting admin verification
                        </span>
                      </div>
                    @elseif($application->status == 'Payment Verified')
                      <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Payment Verified</span>
                        <button onclick="event.stopPropagation(); openESignatureModal('{{ $application->application_id }}')" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                          E-Sign Contract
                        </button>
                      </div>
                    @else
                      <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ ucfirst($application->status) }}</span>
                    @endif
                  </td>
                  <td class="py-3 px-4">{{ $application->created_at ? \Carbon\Carbon::parse($application->created_at)->format('M d, Y') : 'N/A' }}</td>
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
          <h3 class="mt-2 text-sm font-medium text-gray-900">No applications</h3>
          <p class="mt-1 text-sm text-gray-500">Get started by applying for an apartment.</p>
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

<!-- Application Details Modal -->
<div id="applicationDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800" id="detailsModalTitle">Application Details</h3>
        <button onclick="closeApplicationDetailsModal()" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="applicationDetailsContent" class="space-y-6">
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
              <p id="detailsPropertyName" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Location</label>
              <p id="detailsPropertyLocation" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
          </div>
        </div>
        
        <!-- Application Details -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">2</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Application Details</h4>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Application ID</label>
              <p id="detailsApplicationId" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Move-in Date</label>
              <p id="detailsMoveInDate" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Number of Occupants</label>
              <p id="detailsNumberOfOccupants" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Contract Duration</label>
              <p id="detailsContractDuration" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Message to Landlord</label>
              <p id="detailsMessageToLandlord" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg whitespace-pre-wrap"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Status</label>
              <p id="detailsStatus" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Date Submitted</label>
              <p id="detailsDateSubmitted" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
          </div>
        </div>
        
        <!-- Document Uploads -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">3</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Document Uploads</h4>
            </div>
          </div>
          
          <div class="space-y-6 bg-gray-50 p-4 rounded-lg">
            <!-- Valid ID -->
            <div>
              <label class="block text-gray-700 font-medium mb-2">Valid ID</label>
              <div id="detailsValidIdContainer" class="hidden">
                <a id="detailsValidIdLink" target="_blank" class="text-blue-600 hover:text-blue-800">
                  <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center">
                    <img id="detailsValidIdImage" src="" alt="Valid ID" class="max-h-48 mx-auto">
                  </div>
                </a>
                <p class="mt-2 text-center text-sm text-gray-600" id="detailsValidIdName"></p>
              </div>
              <div id="detailsValidIdPlaceholder" class="hidden border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center">
                <i class="fas fa-id-card text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">No Valid ID uploaded</p>
              </div>
            </div>
            
            <!-- Income Document -->
            <div>
              <label class="block text-gray-700 font-medium mb-2">Income Document</label>
              <div id="detailsIncomeDocumentContainer" class="hidden">
                <a id="detailsIncomeDocumentLink" target="_blank" class="text-blue-600 hover:text-blue-800">
                  <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center">
                    <img id="detailsIncomeDocumentImage" src="" alt="Income Document" class="max-h-48 mx-auto">
                  </div>
                </a>
                <p class="mt-2 text-center text-sm text-gray-600" id="detailsIncomeDocumentName"></p>
                <p class="mt-1 text-center text-sm text-gray-500" id="detailsIncomeDocumentType"></p>
              </div>
              <div id="detailsIncomeDocumentPlaceholder" class="hidden border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center">
                <i class="fas fa-file-alt text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">No Income Document uploaded</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Return Notes (only shown when application is returned) -->
        <div id="detailsReturnNotesContainer" class="mb-6 hidden">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">!</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Return Notes</h4>
              <p class="text-gray-600 text-sm">Reason for return - please address these issues</p>
            </div>
          </div>
          
          <div class="space-y-4 bg-orange-50 p-4 rounded-lg border border-orange-200">
            <div>
              <label class="block wtext-gray-700 font-medium mb-2">Administrator Notes</label>
              <div id="detailsReturnNotesContent" class="w-full px-4 py-3 bg-white border border-orange-300 rounded-lg text-gray-700 whitespace-pre-wrap"></div>
            </div>
          </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
          <button type="button" onclick="closeApplicationDetailsModal()" class="px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
            Close
          </button>
          <button type="button" id="editFromDetailsButton" class="hidden px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-lg shadow hover:from-orange-600 hover:to-orange-700 transition duration-300" onclick="openEditFromDetails()">
            Edit & Resubmit Application
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Application Modal -->
<div id="editApplicationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-3xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800" id="modal-title">Edit Application</h3>
        <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <form id="editApplicationForm" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('POST')
        <input type="hidden" id="editApplicationId" name="application_id">
        
        <!-- Success Message -->
        <div id="editSuccessMessage" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
          <strong class="font-bold">Success! </strong>
          <span class="block sm:inline">Your application has been updated successfully!</span>
        </div>
        
        <!-- Error Message -->
        <div id="editErrorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
          <strong class="font-bold">Error! </strong>
          <span class="block sm:inline" id="editErrorMessageText">There was an error updating your application.</span>
        </div>
        
        <!-- Validation Errors -->
        <div id="editValidationErrors" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
          <strong class="font-bold">Whoops! </strong>
          <span class="block sm:inline">Please correct the errors below.</span>
          <ul class="list-disc list-inside mt-2" id="editValidationErrorList">
          </ul>
        </div>
        
        <!-- Property Information -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">1</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Property Information</h4>
              <p class="text-gray-600 text-sm">Property details for your application</p>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Property Name</label>
              <p id="editPropertyName" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Location</label>
              <p id="editPropertyLocation" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300"></p>
            </div>
          </div>
        </div>
        
        <!-- Return Notes (only shown when application is returned) -->
        <div id="returnNotesSection" class="mb-6 hidden">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">!</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Return Notes</h4>
              <p class="text-gray-600 text-sm">Reason for return - please address these issues</p>
            </div>
          </div>
          
          <div class="space-y-4 bg-orange-50 p-4 rounded-lg border border-orange-200">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Administrator Notes</label>
              <div id="returnNotesContent" class="w-full px-4 py-3 bg-white border border-orange-300 rounded-lg text-gray-700 whitespace-pre-wrap"></div>
            </div>
          </div>
        </div>
        
        <!-- Rejection Reason (only shown when application is rejected) -->
        <div id="rejectionReasonSection" class="mb-6 hidden">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">!</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Rejection Reason</h4>
              <p class="text-gray-600 text-sm">Reason for rejection</p>
            </div>
          </div>
          
          <div class="space-y-4 bg-red-50 p-4 rounded-lg border border-red-200">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Administrator Notes</label>
              <div id="rejectionReasonContent" class="w-full px-4 py-3 bg-white border border-red-300 rounded-lg text-gray-700 whitespace-pre-wrap"></div>
            </div>
          </div>
        </div>
        
        <!-- Application Details -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">2</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Application Details</h4>
              <p class="text-gray-600 text-sm">Update your application information</p>
            </div>
          </div>
          
          <div class="space-y-4">
            <!-- Move-in Date -->
            <div>
              <label for="editMoveInDate" class="block text-gray-700 font-medium mb-2">Desired Move-in Date (required)</label>
              <input type="date" name="move_in_date" id="editMoveInDate" 
                     class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" required>
            </div>
            
            <!-- Number of Occupants -->
            <div>
              <label for="editNumberOfOccupants" class="block text-gray-700 font-medium mb-2">Number of Occupants (required)</label>
              <div class="mt-2">
                <div class="relative">
                  <input type="number" id="editNumberOfOccupants" name="number_of_occupants" min="1" max="10" 
                         class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300 pr-12" 
                         placeholder="Enter number of occupants (1-10)" required>
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500">
                    people
                  </div>
                </div>
                <p class="mt-1 text-sm text-gray-500">Enter the number of people who will be living in the property (1-10)</p>
              </div>
            </div>
            
            <!-- Contract Duration -->
            <div>
              <label for="editContractDuration" class="block text-gray-700 font-medium mb-2">Contract Duration (required)</label>
              <div class="mt-2">
                <div class="relative">
                  <input type="number" id="editContractDuration" name="contract_duration" min="1" max="60" 
                         class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300 pr-12" 
                         placeholder="Enter number of months (1-60)" required>
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500">
                    months
                  </div>
                </div>
                <p class="mt-1 text-sm text-gray-500">Enter the number of months you plan to stay (1-60 months)</p>
              </div>
            </div>
            
            <!-- Message to Landlord -->
            <div>
              <label for="editMessageToLandlord" class="block text-gray-700 font-medium mb-2">Message to Landlord (optional)</label>
              <textarea id="editMessageToLandlord" name="message_to_landlord" placeholder="Write your message here..." rows="4" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300"></textarea>
              <p class="mt-1 text-sm text-gray-500">Include any additional information or special requests for the landlord.</p>
            </div>
          </div>
        </div>
        
        <!-- Document Uploads -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">3</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Document Uploads</h4>
              <p class="text-gray-600 text-sm">Upload required documents</p>
            </div>
          </div>
          
          <div class="space-y-6">
            <!-- Valid ID -->
            <div>
              <label class="block text-gray-700 font-medium mb-2">Valid ID (required)</label>
              <div id="currentValidIdContainer" class="mb-3 hidden">
                <div class="flex items-center justify-between bg-blue-50 p-3 rounded-lg mb-3">
                  <div>
                    <p class="text-sm text-gray-700">Current file: <span id="currentValidIdName" class="font-medium"></span></p>
                  </div>
                  <a id="currentValidIdLink" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    View
                  </a>
                </div>
                <!-- Image preview for Valid ID -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center mb-3">
                  <img id="currentValidIdPreview" src="" alt="Valid ID Preview" class="max-h-48 mx-auto hidden">
                </div>
              </div>
              <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300">
                <i class="fas fa-id-card text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">Drag & drop your ID here or <span class="text-blue-500">browse files</span></p>
                <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                <input id="editValidId" name="valid_id" type="file" class="hidden" accept="image/*,application/pdf">
              </div>
            </div>
            
            <!-- Income Document -->
            <div>
              <label class="block text-gray-700 font-medium mb-2">Income Document (optional)</label>
              <div id="currentIncomeDocumentContainer" class="mb-3 hidden">
                <div class="flex items-center justify-between bg-blue-50 p-3 rounded-lg mb-3">
                  <div>
                    <p class="text-sm text-gray-700">Current file: <span id="currentIncomeDocumentName" class="font-medium"></span></p>
                  </div>
                  <a id="currentIncomeDocumentLink" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    View
                  </a>
                </div>
                <!-- Image preview for Income Document -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center mb-3">
                  <img id="currentIncomeDocumentPreview" src="" alt="Income Document Preview" class="max-h-48 mx-auto hidden">
                </div>
              </div>
              <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300">
                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">Drag & drop your file here or <span class="text-blue-500">browse files</span></p>
                <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                <input id="editIncomeDocument" name="income_document" type="file" class="hidden" accept="image/*,application/pdf">
              </div>
              
              <!-- Income Document Type -->
              <div class="mt-4">
                <label for="editIncomeDocumentType" class="block text-gray-700 font-medium mb-2">Income Document Type</label>
                <div class="flex space-x-4">
                  <label class="inline-flex items-center">
                    <input type="radio" class="form-radio text-blue-600" name="income_document_type" value="payslip">
                    <span class="ml-2">Payslip</span>
                  </label>
                  <label class="inline-flex items-center">
                    <input type="radio" class="form-radio text-blue-600" name="income_document_type" value="coe">
                    <span class="ml-2">COE</span>
                  </label>
                  <label class="inline-flex items-center">
                    <input type="radio" class="form-radio text-blue-600" name="income_document_type" value="bank_statement">
                    <span class="ml-2">Bank Statement</span>
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 pt-4">
          <button type="button" onclick="closeEditModal()" class="px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
            Cancel
          </button>
          <button type="button" id="submitEditButton" onclick="submitEditForm()" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-medium rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
            Update Application
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- E-Signature Modal -->
<div id="eSignatureModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">E-Signature for Rental Agreement</h3>
        <button onclick="closeESignatureModal()" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="eSignatureContent" class="space-y-6">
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
                <p id="eSignPropertyName" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Location</label>
                <p id="eSignPropertyLocation" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Contract Terms -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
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
                <p id="eSignMoveInDate" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Contract Duration</label>
                <p id="eSignDuration" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Number of Occupants</label>
                <p id="eSignOccupants" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Monthly Rent</label>
              <p id="eSignMonthlyRent" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Security Deposit</label>
              <p id="eSignSecurityDeposit" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Reservation Fee (15%)</label>
              <p id="eSignReservationFee" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-lg"></p>
            </div>
          </div>
        </div>
        
        <!-- Payment Status -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">3</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Payment Status</h4>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 font-medium mb-2">Payment Status</label>
                <p id="eSignPaymentStatus" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg font-bold text-green-600"></p>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Payment Date</label>
                <p id="eSignPaymentDate" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
              </div>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">GCash Reference Number</label>
              <p id="eSignGcashRefNumber" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg"></p>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Payment Receipt</label>
              <div id="eSignReceiptContainer" class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center">
                <img id="eSignReceiptImage" src="" alt="Payment Receipt" class="max-h-64 mx-auto">
              </div>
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
              <p class="text-gray-700">This agreement is made between the landlord and tenant for the rental of the described property. The tenant agrees to occupy the property for residential purposes only and agrees to maintain the property in a clean and tidy condition. No alterations or improvements may be made without the landlord's written consent. All keys and security devices must be returned upon termination of the lease.</p>
              
              <h5 class="font-semibold text-gray-800 mt-4">Payment Terms</h5>
              <p class="text-gray-700">Rent is due on the 1st day of each month. Late payments will incur a penalty of 5% per month. Security deposit will be refunded within 30 days after move-out, less any deductions. Tenant is responsible for all utilities unless otherwise specified.</p>
              
              <h5 class="font-semibold text-gray-800 mt-4">Termination</h5>
              <p class="text-gray-700">This lease may be terminated by either party with 30 days written notice. Landlord may terminate with immediate notice for non-payment of rent or violation of terms. Tenant may terminate early with 60 days notice and payment of one month's rent as penalty.</p>
            </div>
          </div>
        </div>
        
        <!-- E-Signature Section -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">5</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">E-Signature</h4>
            </div>
          </div>
          <div class="bg-gray-50 p-4 rounded-lg">
            <div class="space-y-4">
              <div class="flex items-start">
                <input type="checkbox" id="eSignAcceptTerms" class="mt-1 mr-3" />
                <label for="eSignAcceptTerms" class="text-gray-700">I have read and agree to the terms and conditions outlined above. I understand my obligations as a tenant and agree to abide by all rules and regulations.</label>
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
                    <canvas id="signaturePad" class="w-full h-32 cursor-crosshair" style="touch-action: none;"></canvas>
                  </div>
                  <div class="flex space-x-2 mt-2">
                    <button type="button" id="clearSignature" class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm">
                      Clear Signature
                    </button>
                  </div>
                </div>
                
                <!-- Upload Signature Section -->
                <div id="uploadSignatureSection" class="signature-section hidden">
                  <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300" id="uploadSignatureDropzone">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                    <p class="text-gray-600">Drag & drop your signature image here or <span class="text-blue-500">browse files</span></p>
                    <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                    <input id="uploadedSignature" name="uploaded_signature" type="file" class="hidden" accept="image/*,application/pdf">
                  </div>
                  <div id="signaturePreview" class="mt-4 hidden">
                    <p class="text-sm text-gray-600 mb-2">Signature Preview:</p>
                    <img id="signaturePreviewImage" src="" alt="Signature Preview" class="max-h-32 mx-auto border border-gray-300 rounded">
                  </div>
                </div>
              </div>
              
              <div id="eSignSuccessMessage" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Success! </strong>
                <span class="block sm:inline">Your contract has been e-signed successfully!</span>
              </div>
              
              <div id="eSignErrorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Error! </strong>
                <span class="block sm:inline" id="eSignErrorMessageText">There was an error processing your e-signature.</span>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 pt-4">
          <button type="button" onclick="closeESignatureModal()" class="px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
            Cancel
          </button>
          <button id="eSignContractBtn" type="button" onclick="eSignContract()" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-medium rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
            E-Sign Contract
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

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
                <input type="checkbox" id="contractAcceptTerms" class="mt-1 mr-3">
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
                    </div>
                    
                    <!-- GCash QR Code Display -->
                    <div id="gcashQrCodeSection" class="mt-4">
                      <label class="block text-gray-700 font-medium mb-2">GCash QR Code</label>
                      <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center">
                        <img id="gcashQrCodeImage" src="" alt="GCash QR Code" class="mx-auto max-h-64">
                        <p class="text-sm text-gray-600 mt-2">Scan this QR code to pay via GCash</p>
                      </div>
                      <!-- Admin GCash Details -->
                      <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800 mb-2">Payment Instructions</h4>
                        <p class="text-sm text-gray-600 mb-2">Please send your payment to the following GCash account:</p>
                        <div class="flex justify-between items-center mb-1">
                          <span class="text-gray-700 font-medium">GCash Name:</span>
                          <span id="adminGcashName" class="text-gray-900 font-semibold"></span>
                        </div>
                        <div class="flex justify-between items-center">
                          <span class="text-gray-700 font-medium">GCash Number:</span>
                          <span id="adminGcashNumber" class="text-gray-900 font-semibold"></span>
                        </div>
                      </div>
                    </div>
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
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Add file input click handler for payment receipt
  document.addEventListener('DOMContentLoaded', function() {
    // The event listener for the checkbox will be added when the modal is opened
    // since the checkbox is inside a dynamically loaded modal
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
  });
  
  // Function to open the contract modal
  function openContractModal(applicationId) {
    // Store application ID for later use
    document.getElementById('contractModal').setAttribute('data-application-id', applicationId);
    
    // Reset form and hide messages
    document.getElementById('paymentSection').classList.add('hidden');
    document.getElementById('contractSuccessMessage').classList.add('hidden');
    document.getElementById('contractErrorMessage').classList.add('hidden');
    document.getElementById('acceptContractBtn').classList.remove('hidden');
    document.getElementById('payNowBtn').classList.add('hidden');
    document.getElementById('exportPdfBtn').classList.add('hidden');
    
    // Fetch application details
    fetch(`/client/applications/details/${applicationId}`)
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
          const monthlyRentValue = data.application.monthly_rent ? parseFloat(data.application.monthly_rent) : 0;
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
          
          // Set QR code image by fetching application details
          if (applicationId) {
            fetch(`/client/applications/details/${applicationId}`)
              .then(response => response.json())
              .then(appData => {
                const gcashQrCodeImage = document.getElementById('gcashQrCodeImage');
                if (appData.success && appData.application.gcash_qr_code) {
                  gcashQrCodeImage.src = '/storage/admin_qr_code/' + appData.application.gcash_qr_code;
                  gcashQrCodeImage.alt = 'GCash QR Code';
                  // Add click event to show enlarged image
                  gcashQrCodeImage.onclick = function() {
                    showEnlargedImage(this.src);
                  };
                  gcashQrCodeImage.classList.add('cursor-pointer');
                } else {
                  gcashQrCodeImage.src = '';
                  gcashQrCodeImage.alt = 'QR Code not available';
                  gcashQrCodeImage.onclick = null;
                  gcashQrCodeImage.classList.remove('cursor-pointer');
                }
                
                // Set admin GCash details
                const adminGcashName = document.getElementById('adminGcashName');
                const adminGcashNumber = document.getElementById('adminGcashNumber');
                if (adminGcashName && adminGcashNumber) {
                  adminGcashName.textContent = appData.application.admin_gcash_name || 'N/A';
                  adminGcashNumber.textContent = appData.application.admin_gcash_number || 'N/A';
                }
              })
              .catch(error => {
                console.error('Error fetching application details:', error);
                const gcashQrCodeImage = document.getElementById('gcashQrCodeImage');
                gcashQrCodeImage.src = '';
                gcashQrCodeImage.alt = 'QR Code not available';
                gcashQrCodeImage.onclick = null;
                gcashQrCodeImage.classList.remove('cursor-pointer');
              });
          }
          

          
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
            }
          } else if (data.application.status === 'Contract Accepted') {
            // For Contract Accepted, hide accept button and show payment section
            document.getElementById('acceptContractBtn').classList.add('hidden');
            document.getElementById('payNowBtn').classList.remove('hidden');
            document.getElementById('paymentSection').classList.remove('hidden');
            
            // Show GCash QR code by default since GCash is the default payment method
            const gcashQrCodeSection = document.getElementById('gcashQrCodeSection');
            gcashQrCodeSection.classList.remove('hidden');
            
            // Set QR code image by fetching application details
            if (applicationId) {
              fetch(`/client/applications/details/${applicationId}`)
                .then(response => response.json())
                .then(appData => {
                  const gcashQrCodeImage = document.getElementById('gcashQrCodeImage');
                  if (appData.success && appData.application.gcash_qr_code) {
                    gcashQrCodeImage.src = '/storage/admin_qr_code/' + appData.application.gcash_qr_code;
                    gcashQrCodeImage.alt = 'GCash QR Code';
                    // Add click event to show enlarged image
                    gcashQrCodeImage.onclick = function() {
                      showEnlargedImage(this.src);
                    };
                    gcashQrCodeImage.classList.add('cursor-pointer');
                  } else {
                    gcashQrCodeImage.src = '';
                    gcashQrCodeImage.alt = 'QR Code not available';
                    gcashQrCodeImage.onclick = null;
                    gcashQrCodeImage.classList.remove('cursor-pointer');
                  }
                  
                  // Set admin GCash details
                  const adminGcashName = document.getElementById('adminGcashName');
                  const adminGcashNumber = document.getElementById('adminGcashNumber');
                  if (adminGcashName && adminGcashNumber) {
                    adminGcashName.textContent = appData.application.admin_gcash_name || 'N/A';
                    adminGcashNumber.textContent = appData.application.admin_gcash_number || 'N/A';
                  }
                })
                .catch(error => {
                  console.error('Error fetching application details:', error);
                  const gcashQrCodeImage = document.getElementById('gcashQrCodeImage');
                  gcashQrCodeImage.src = '';
                  gcashQrCodeImage.alt = 'QR Code not available';
                  gcashQrCodeImage.onclick = null;
                  gcashQrCodeImage.classList.remove('cursor-pointer');
                });
            }
            
            // Hide signature section for non-Active Tenants
            const signatureSection = document.getElementById('signatureSection');
            if (signatureSection) {
              signatureSection.classList.add('hidden');
            }
          } else {            // Hide signature section for other statuses
            const signatureSection = document.getElementById('signatureSection');
            if (signatureSection) {
              signatureSection.classList.add('hidden');
            }
          }
          
          // Check if terms were previously accepted for this application
          // OR if the application status is 'Contract Accepted' (awaiting payment) or 'Active Tenant'
          const savedTermsState = localStorage.getItem(`contractTermsAccepted_${applicationId}`);
          if (savedTermsState === 'true' || data.application.status === 'Contract Accepted' || data.application.status === 'Active Tenant') {
            document.getElementById('contractAcceptTerms').checked = true;
          } else {
            // Do NOT auto-check the terms and conditions by default
            document.getElementById('contractAcceptTerms').checked = false;
          }
          
          // Add event listener for auto-save functionality
          // Add event listener for auto-save functionality
          const termsCheckbox = document.getElementById('contractAcceptTerms');
          if (termsCheckbox) {
            // Remove any existing event listener to avoid duplicates
            termsCheckbox.removeEventListener('change', termsCheckbox.autoSaveHandler);
            
            // Create new event handler
            termsCheckbox.autoSaveHandler = function() {
              localStorage.setItem(`contractTermsAccepted_${applicationId}`, this.checked);
            };
            
            // Add the event listener
            termsCheckbox.addEventListener('change', termsCheckbox.autoSaveHandler);
          }
          
          // Show the modal
          document.getElementById('contractModal').classList.remove('hidden');
          
          // Small delay to ensure the image is properly displayed
          // GCash QR code display logic has been removed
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
    
    // Clear saved terms state when closing modal
    const applicationId = document.getElementById('contractModal').getAttribute('data-application-id');
    if (applicationId) {
      localStorage.removeItem(`contractTermsAccepted_${applicationId}`);
    }
    
    // Remove event listener and uncheck the terms checkbox
    const termsCheckbox = document.getElementById('contractAcceptTerms');
    if (termsCheckbox) {
      termsCheckbox.removeEventListener('change', termsCheckbox.autoSaveHandler);
      termsCheckbox.autoSaveHandler = null;
      termsCheckbox.checked = false;
    }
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
    fetch(`/client/applications/accept-contract/${applicationId}`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Hide accept button and show payment section
        document.getElementById('acceptContractBtn').classList.add('hidden');
        document.getElementById('payNowBtn').classList.remove('hidden');
        document.getElementById('paymentSection').classList.remove('hidden');
        
        // Show GCash QR code by default since GCash is the default payment method
        const gcashQrCodeSection = document.getElementById('gcashQrCodeSection');
        gcashQrCodeSection.classList.remove('hidden');
        
        // Set QR code image by fetching application details
        if (applicationId) {
          fetch(`/client/applications/details/${applicationId}`)
            .then(response => response.json())
            .then(appData => {
              const gcashQrCodeImage = document.getElementById('gcashQrCodeImage');
              if (appData.success && appData.application.gcash_qr_code) {
                gcashQrCodeImage.src = '/storage/admin_qr_code/' + appData.application.gcash_qr_code;
                gcashQrCodeImage.alt = 'GCash QR Code';
                // Add click event to show enlarged image
                gcashQrCodeImage.onclick = function() {
                  showEnlargedImage(this.src);
                };
                gcashQrCodeImage.classList.add('cursor-pointer');
              } else {
                gcashQrCodeImage.src = '';
                gcashQrCodeImage.alt = 'QR Code not available';
                gcashQrCodeImage.onclick = null;
                gcashQrCodeImage.classList.remove('cursor-pointer');
              }
              
              // Set admin GCash details
              const adminGcashName = document.getElementById('adminGcashName');
              const adminGcashNumber = document.getElementById('adminGcashNumber');
              if (adminGcashName && adminGcashNumber) {
                adminGcashName.textContent = appData.application.admin_gcash_name || 'N/A';
                adminGcashNumber.textContent = appData.application.admin_gcash_number || 'N/A';
              }
            })
            .catch(error => {
              console.error('Error fetching application details:', error);
              const gcashQrCodeImage = document.getElementById('gcashQrCodeImage');
              gcashQrCodeImage.src = '';
              gcashQrCodeImage.alt = 'QR Code not available';
              gcashQrCodeImage.onclick = null;
              gcashQrCodeImage.classList.remove('cursor-pointer');
            });
        }
        
        // Show success message above the payment section
        const successMessage = document.getElementById('contractSuccessMessage');
        successMessage.classList.remove('hidden');
        successMessage.innerHTML = '<strong class="font-bold">Success! </strong><span class="block sm:inline">' + data.message + '</span>';
        
        // Clear saved terms state and remove event listener since contract is now accepted
        if (applicationId) {
          localStorage.removeItem(`contractTermsAccepted_${applicationId}`);
        }
        
        // Remove event listener from terms checkbox
        const termsCheckbox = document.getElementById('contractAcceptTerms');
        if (termsCheckbox) {
          termsCheckbox.removeEventListener('change', termsCheckbox.autoSaveHandler);
          termsCheckbox.autoSaveHandler = null;
        }
        
        // Reset button
        acceptButton.innerHTML = originalText;
        acceptButton.disabled = false;
        
        // Hide success message after 3 seconds
        setTimeout(() => {
          successMessage.classList.add('hidden');
        }, 3000);
      } else {
        // Show error message
        const errorMessage = document.getElementById('contractErrorMessage');
        errorMessage.classList.remove('hidden');
        document.getElementById('contractErrorMessageText').textContent = data.message;
        
        // Reset button
        acceptButton.innerHTML = originalText;
        acceptButton.disabled = false;
      }
    })
    .catch(error => {
      console.error('Error:', error);
      const errorMessage = document.getElementById('contractErrorMessage');
      errorMessage.classList.remove('hidden');
      document.getElementById('contractErrorMessageText').textContent = 'An error occurred while accepting the contract.';
      
      // Reset button
      acceptButton.innerHTML = originalText;
      acceptButton.disabled = false;
    });
  }
  
  // Function to submit payment
  function submitPayment() {
    // Only GCash payment method is available now
    const paymentMethod = 'gcash';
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
        const paymentSuccessMessage = document.getElementById('paymentSuccessMessage');
        paymentSuccessMessage.classList.remove('hidden');
        document.getElementById('paymentErrorMessage').classList.add('hidden');
        paymentSuccessMessage.innerHTML = '<strong class="font-bold">Success! </strong><span class="block sm:inline">' + data.message + '</span>';
        
        // Reset button
        payButton.innerHTML = originalText;
        payButton.disabled = false;
        
        // Reload the page after a short delay to show updated status
        setTimeout(() => {
          location.reload();
        }, 3000);
      } else {
        // Show error message
        const paymentErrorMessage = document.getElementById('paymentErrorMessage');
        paymentErrorMessage.classList.remove('hidden');
        document.getElementById('paymentSuccessMessage').classList.add('hidden');
        document.getElementById('paymentErrorMessageText').textContent = data.message;
        
        // Reset button
        payButton.innerHTML = originalText;
        payButton.disabled = false;
      }
    })
    .catch(error => {
      console.error('Error:', error);
      const paymentErrorMessage = document.getElementById('paymentErrorMessage');
      paymentErrorMessage.classList.remove('hidden');
      document.getElementById('paymentSuccessMessage').classList.add('hidden');
      document.getElementById('paymentErrorMessageText').textContent = 'An error occurred while processing your payment.';
      
      // Reset button
      payButton.innerHTML = originalText;
      payButton.disabled = false;
    });
  }
  
  // Function to export contract as PDF
  function exportContractAsPdf() {
    const applicationId = document.getElementById('contractModal').getAttribute('data-application-id');
    
    // Show loading state
    const exportButton = document.getElementById('exportPdfBtn');
    const originalText = exportButton.innerHTML;
    exportButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Exporting...';
    exportButton.disabled = true;
    
    // Send AJAX request to generate PDF
    fetch(`/client/applications/export-contract-pdf/${applicationId}`, {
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
          // If parsing JSON fails, throw a generic error
          if (e instanceof SyntaxError) {
            throw new Error(`HTTP error! Status: ${response.status}`);
          }
          throw e;
        });
      }
    })
    .catch(error => {
      console.error('Error:', error);
      
      // Check if the error is related to missing GD extension
      let errorMessage = error.message;
      if (errorMessage.includes('GD extension') || errorMessage.includes('GD library')) {
        errorMessage = 'PDF generation failed due to a missing server component. Please contact the system administrator to install the PHP GD extension.';
      }
      
      alert('An error occurred while exporting the contract as PDF: ' + errorMessage);
      
      // Reset button
      exportButton.innerHTML = originalText;
      exportButton.disabled = false;
    });
  }
  
  // Close contract modal when clicking outside
  document.getElementById('contractModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeContractModal();
    }
  });
  
  
  // Add file input click handlers for the edit modal
  document.addEventListener('DOMContentLoaded', function() {
    const editModal = document.getElementById('editApplicationModal');
    if (editModal) {
      // Add file input click handlers
      const fileInputs = editModal.querySelectorAll('input[type="file"]');
      fileInputs.forEach(input => {
        const container = input.closest('.border-dashed');
        if (container) {
          container.addEventListener('click', () => {
            input.click();
          });
          
          // Add drag and drop functionality
          container.addEventListener('dragover', (e) => {
            e.preventDefault();
            container.classList.add('border-blue-500', 'bg-blue-50');
          });
          
          container.addEventListener('dragleave', () => {
            container.classList.remove('border-blue-500', 'bg-blue-50');
          });
          
          container.addEventListener('drop', (e) => {
            e.preventDefault();
            container.classList.remove('border-blue-500', 'bg-blue-50');
            
            if (e.dataTransfer.files.length) {
              input.files = e.dataTransfer.files;
              // Trigger change event to update UI
              const event = new Event('change', { bubbles: true });
              input.dispatchEvent(event);
            }
          });
          
          // Update UI when file is selected
          input.addEventListener('change', function() {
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
      });
    }
  });
  
  // Function to open the edit modal
  function openEditModal(applicationId) {
    // Reset form and hide messages
    document.getElementById('editApplicationForm').reset();
    document.getElementById('editSuccessMessage').classList.add('hidden');
    document.getElementById('editErrorMessage').classList.add('hidden');
    document.getElementById('editValidationErrors').classList.add('hidden');
    
    // Fetch application details
    fetch(`/client/applications/details/${applicationId}`)
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Populate form with application data
          document.getElementById('editApplicationId').value = data.application.application_id;
          document.getElementById('editPropertyName').textContent = data.application.property_name || 'N/A';
          document.getElementById('editPropertyLocation').textContent = data.application.property_location || 'N/A';
          document.getElementById('editMoveInDate').value = data.application.move_in_date || '';
          
          // If no move-in date, set to today
          if (!data.application.move_in_date) {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('editMoveInDate').value = today;
          }
          document.getElementById('editMessageToLandlord').value = data.application.message_to_landlord || '';
          
          // Set number of occupants value
          if (data.application.number_of_occupants) {
            document.getElementById('editNumberOfOccupants').value = data.application.number_of_occupants;
          } else {
            // If no occupants value, default to 1
            document.getElementById('editNumberOfOccupants').value = '1';
          }
          
          // Set contract duration value
          if (data.application.contract_duration) {
            document.getElementById('editContractDuration').value = data.application.contract_duration;
          } else {
            // If no duration value, default to 12
            document.getElementById('editContractDuration').value = '12';
          }
          
          // Set income document type radio button
          if (data.application.income_document_type) {
            const incomeDocTypeValue = data.application.income_document_type;
            const incomeDocTypeRadio = document.querySelector(`input[name="income_document_type"][value="${incomeDocTypeValue}"]`);
            if (incomeDocTypeRadio) {
              incomeDocTypeRadio.checked = true;
            }
          }
          
          // Show current files if they exist
          if (data.application.valid_id_path) {
            document.getElementById('currentValidIdContainer').classList.remove('hidden');
            document.getElementById('currentValidIdName').textContent = data.application.valid_id_path.split('/').pop();
            // Fix: Don't add extra '/' prefix to already full URLs
            document.getElementById('currentValidIdLink').href = data.application.valid_id_path;
            // Show image preview
            const validIdPreview = document.getElementById('currentValidIdPreview');
            validIdPreview.src = data.application.valid_id_path.startsWith('http') ? 
              data.application.valid_id_path : 
              (data.application.valid_id_path.startsWith('/storage/') ? data.application.valid_id_path : (data.application.valid_id_path.startsWith('storage/') ? '/' + data.application.valid_id_path : '/storage/' + data.application.valid_id_path));
            validIdPreview.classList.remove('hidden');
          } else {
            document.getElementById('currentValidIdContainer').classList.add('hidden');
          }
          
          if (data.application.income_document_path) {
            document.getElementById('currentIncomeDocumentContainer').classList.remove('hidden');
            document.getElementById('currentIncomeDocumentName').textContent = data.application.income_document_path.split('/').pop();
            // Fix: Don't add extra '/' prefix to already full URLs
            document.getElementById('currentIncomeDocumentLink').href = data.application.income_document_path;
            // Show image preview
            const incomeDocPreview = document.getElementById('currentIncomeDocumentPreview');
            incomeDocPreview.src = data.application.income_document_path.startsWith('http') ? 
              data.application.income_document_path : 
              (data.application.income_document_path.startsWith('/storage/') ? data.application.income_document_path : (data.application.income_document_path.startsWith('storage/') ? '/' + data.application.income_document_path : '/storage/' + data.application.income_document_path));
            incomeDocPreview.classList.remove('hidden');
          } else {
            document.getElementById('currentIncomeDocumentContainer').classList.add('hidden');
          }
          
          // Show return notes if application was returned
          const returnNotesSection = document.getElementById('returnNotesSection');
          const returnNotesContent = document.getElementById('returnNotesContent');
          
          // Check if application status indicates it was returned
          const isReturned = data.application.status === 'returned' || 
                            data.application.status === 'Returned – Incomplete Requirements' ||
                            (typeof data.application.status === 'string' && data.application.status.includes('Returned') && data.application.status.includes('Incomplete'));
          
          // Don't show return notes for 'For Landlord Review' status
          const isForLandlordReview = data.application.status === 'For Landlord Review';
          const isApproved = data.application.status === 'approved' || data.application.status === 'Approved';
          const isContractAccepted = data.application.status === 'Contract Accepted';
          const isActiveTenant = data.application.status === 'Active Tenant';
          const isRejected = data.application.status === 'rejected';
          
          if (isReturned && data.application.return_notes && !isForLandlordReview) {
            returnNotesContent.textContent = data.application.return_notes;
            returnNotesSection.classList.remove('hidden');
          } else {
            returnNotesSection.classList.add('hidden');
          }
          
          // Show rejection reason if application was rejected
          const rejectionReasonSection = document.getElementById('rejectionReasonSection');
          const rejectionReasonContent = document.getElementById('rejectionReasonContent');
          
          if (isRejected && data.application.rejection_reason && typeof data.application.rejection_reason === 'string' && rejectionReasonSection && rejectionReasonContent) {
            rejectionReasonContent.textContent = data.application.rejection_reason;
            rejectionReasonSection.classList.remove('hidden');
          } else if (rejectionReasonSection) {
            rejectionReasonSection.classList.add('hidden');
          }
          
          // Disable editing for applications with post-approval statuses
          if (isApproved || isContractAccepted || isActiveTenant) {
            // Disable all form fields
            const formElements = document.getElementById('editApplicationForm').elements;
            for (let i = 0; i < formElements.length; i++) {
              formElements[i].disabled = true;
            }
            
            // Show a message that editing is not allowed
            const errorMessage = document.getElementById('editErrorMessage');
            errorMessage.classList.remove('hidden');
            document.getElementById('editErrorMessageText').textContent = 'Editing is not allowed for applications with approved status or beyond.';
          } else {
            // Enable form fields for editable applications
            const formElements = document.getElementById('editApplicationForm').elements;
            for (let i = 0; i < formElements.length; i++) {
              formElements[i].disabled = false;
            }
            
            // Hide error message
            document.getElementById('editErrorMessage').classList.add('hidden');
          }
          
          // Show the modal
          document.getElementById('editApplicationModal').classList.remove('hidden');
        } else {
          alert('Error loading application details: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while loading the application details.');
      });
  }
  
  // Function to close the edit modal
  function closeEditModal() {
    document.getElementById('editApplicationModal').classList.add('hidden');
  }
  
  // Function to close the application details modal
  function closeApplicationDetailsModal() {
    document.getElementById('applicationDetailsModal').classList.add('hidden');
  }
  
  // Function to open edit modal from application details modal
  function openEditFromDetails() {
    const editButton = document.getElementById('editFromDetailsButton');
    const applicationId = editButton.getAttribute('data-application-id');
    
    if (applicationId) {
      // Close the details modal
      closeApplicationDetailsModal();
      // Open the edit modal
      openEditModal(applicationId);
    } else {
      alert('Unable to load application for editing.');
    }
  }
  
  // Function to submit the edit form
  function submitEditForm() {
    const form = document.getElementById('editApplicationForm');
    const formData = new FormData(form);
    const applicationId = document.getElementById('editApplicationId').value;
    
    // Show loading state
    const submitButton = document.getElementById('submitEditButton');
    if (!submitButton) {
      console.error('Submit button not found');
      return;
    }
    
    const originalText = submitButton.innerHTML;
    submitButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Updating...';
    submitButton.disabled = true;
    
    // Send AJAX request
    fetch(`/client/applications/update/${applicationId}`, {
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
        document.getElementById('editSuccessMessage').classList.remove('hidden');
        document.getElementById('editErrorMessage').classList.add('hidden');
        document.getElementById('editValidationErrors').classList.add('hidden');
        
        // Reload the page after a short delay to show updated status
        setTimeout(() => {
          location.reload();
        }, 2000);
      } else {
        // Show error message
        document.getElementById('editErrorMessage').classList.remove('hidden');
        document.getElementById('editSuccessMessage').classList.add('hidden');
        
        if (data.errors) {
          // Show validation errors
          document.getElementById('editValidationErrors').classList.remove('hidden');
          const errorList = document.getElementById('editValidationErrorList');
          errorList.innerHTML = '';
          for (const field in data.errors) {
            data.errors[field].forEach(error => {
              const li = document.createElement('li');
              li.textContent = error;
              errorList.appendChild(li);
            });
          }
        } else {
          // Show general error message
          document.getElementById('editErrorMessageText').textContent = data.message || 'There was an error updating your application.';
        }
        
        // Reset button state on error
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
      }
    })
    .catch(error => {
      console.error('Error:', error);
      document.getElementById('editErrorMessage').classList.remove('hidden');
      document.getElementById('editErrorMessageText').textContent = 'An error occurred while updating your application.';
      document.getElementById('editSuccessMessage').classList.add('hidden');
      
      // Reset button state on error
      submitButton.innerHTML = originalText;
      submitButton.disabled = false;
    })
    .finally(() => {
      // For successful updates, the button will be reset when the page reloads
      // For errors, we've already reset it in the catch block or error handling
    });
  }
  
  // Close modal when clicking outside
  document.getElementById('editApplicationModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeEditModal();
    }
  });
  
  // Close application details modal when clicking outside
  document.getElementById('applicationDetailsModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeApplicationDetailsModal();
    }
  });
  
  // Function to open the application details modal
  function openApplicationDetailsModal(applicationId) {
    // Fetch application details
    fetch(`/client/applications/details/${applicationId}`)
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Populate modal with application data
          document.getElementById('detailsApplicationId').textContent = data.application.application_id;
          document.getElementById('detailsPropertyName').textContent = data.application.property_name || 'N/A';
          document.getElementById('detailsPropertyLocation').textContent = data.application.property_location || 'N/A';
          document.getElementById('detailsMoveInDate').textContent = data.application.move_in_date ? new Date(data.application.move_in_date).toLocaleDateString() : 'N/A';
          document.getElementById('detailsNumberOfOccupants').textContent = data.application.number_of_occupants || 'N/A';
          document.getElementById('detailsContractDuration').textContent = data.application.contract_duration ? data.application.contract_duration + ' months' : 'N/A';
          document.getElementById('detailsMessageToLandlord').textContent = data.application.message_to_landlord || 'N/A';
          
          // Format status display
          let statusText = 'N/A';
          switch(data.application.status) {
            case 'pending':
            case 'Pending for Admin Review':
              statusText = 'Pending for Admin Review';
              break;
            case 'approved':
            case 'Approved':
              statusText = 'Approved';
              break;
            case 'rejected':
              statusText = 'Rejected';
              if (data.application.rejection_reason && typeof data.application.rejection_reason === 'string') {
                statusText += ' - ' + data.application.rejection_reason;
              }
              break;
            case 'returned':
            case 'Returned – Incomplete Requirements':
              statusText = 'Returned – Incomplete Requirements';
              break;
            case 'For Landlord Review':
              statusText = 'For Landlord Review';
              break;
            case 'Contract Accepted':
              statusText = 'Contract Accepted - Awaiting Payment';
              break;
            case 'Pending payment':
              statusText = 'Pending Payment - Awaiting Admin Verification';
              break;
            case 'Payment Verified':
              statusText = 'Payment Verified - Ready for E-Signature';
              break;
            case 'Active Tenant':
              statusText = 'Active Tenant';
              break;
            case 'Awaiting Landlord Final Approval':
              statusText = 'Awaiting Landlord Final Approval';
              break;
            default:
              statusText = data.application.status;
          }
          document.getElementById('detailsStatus').textContent = statusText;
          
          // Add View Contract button for approved applications in the details modal
          const detailsStatusElement = document.getElementById('detailsStatus').parentElement;
          if (data.application.status === 'approved' || data.application.status === 'Approved') {
            // Check if button already exists to avoid duplicates
            if (!detailsStatusElement.querySelector('.view-contract-btn')) {
              const viewContractBtn = document.createElement('button');
              viewContractBtn.className = 'ml-2 text-blue-600 hover:text-blue-800 text-xs font-medium view-contract-btn';
              viewContractBtn.textContent = 'View Contract';
              viewContractBtn.onclick = function() {
                closeApplicationDetailsModal();
                openContractModal(data.application.application_id);
              };
              detailsStatusElement.appendChild(viewContractBtn);
            }
          }
          
          document.getElementById('detailsDateSubmitted').textContent = data.application.created_at ? new Date(data.application.created_at).toLocaleDateString() : 'N/A';
          
          // Handle Valid ID document
          if (data.application.valid_id_path) {
            document.getElementById('detailsValidIdContainer').classList.remove('hidden');
            document.getElementById('detailsValidIdPlaceholder').classList.add('hidden');
            // Ensure the image path is correctly formatted
            const validIdPath = data.application.valid_id_path.startsWith('http') ? 
              data.application.valid_id_path : 
              (data.application.valid_id_path.startsWith('/storage/') ? data.application.valid_id_path : (data.application.valid_id_path.startsWith('storage/') ? '/' + data.application.valid_id_path : '/storage/' + data.application.valid_id_path));
            document.getElementById('detailsValidIdImage').src = validIdPath;
            document.getElementById('detailsValidIdLink').href = validIdPath;
            document.getElementById('detailsValidIdName').textContent = data.application.valid_id_path.split('/').pop();
          } else {
            document.getElementById('detailsValidIdContainer').classList.add('hidden');
            document.getElementById('detailsValidIdPlaceholder').classList.remove('hidden');
          }
          
          // Handle Income Document
          if (data.application.income_document_path) {
            document.getElementById('detailsIncomeDocumentContainer').classList.remove('hidden');
            document.getElementById('detailsIncomeDocumentPlaceholder').classList.add('hidden');
            // Ensure the image path is correctly formatted
            const incomeDocPath = data.application.income_document_path.startsWith('http') ? 
              data.application.income_document_path : 
              (data.application.income_document_path.startsWith('/storage/') ? data.application.income_document_path : (data.application.income_document_path.startsWith('storage/') ? '/' + data.application.income_document_path : '/storage/' + data.application.income_document_path));
            document.getElementById('detailsIncomeDocumentImage').src = incomeDocPath;
            document.getElementById('detailsIncomeDocumentLink').href = incomeDocPath;
            document.getElementById('detailsIncomeDocumentName').textContent = data.application.income_document_path.split('/').pop();
            
            // Display income document type if available
            let docTypeText = 'N/A';
            switch(data.application.income_document_type) {
              case 'payslip':
                docTypeText = 'Payslip';
                break;
              case 'coe':
                docTypeText = 'COE';
                break;
              case 'bank_statement':
                docTypeText = 'Bank Statement';
                break;
              default:
                docTypeText = data.application.income_document_type || 'N/A';
            }
            document.getElementById('detailsIncomeDocumentType').textContent = `Type: ${docTypeText}`;
          } else {
            document.getElementById('detailsIncomeDocumentContainer').classList.add('hidden');
            document.getElementById('detailsIncomeDocumentPlaceholder').classList.remove('hidden');
          }
          
          // Show return notes if application was returned
          const returnNotesContainer = document.getElementById('detailsReturnNotesContainer');
          const returnNotesContent = document.getElementById('detailsReturnNotesContent');
          const editFromDetailsButton = document.getElementById('editFromDetailsButton');
          
          // Check if application status indicates it was returned
          const isReturned = data.application.status === 'returned' || 
                            data.application.status === 'Returned – Incomplete Requirements' ||
                            (typeof data.application.status === 'string' && data.application.status.includes('Returned') && data.application.status.includes('Incomplete'));
          
          // Don't show return notes for 'For Landlord Review' status
          const isForLandlordReview = data.application.status === 'For Landlord Review';
          
          if (isReturned && data.application.return_notes && !isForLandlordReview) {
            returnNotesContent.textContent = data.application.return_notes;
            returnNotesContainer.classList.remove('hidden');
            // Show Edit & Resubmit button for returned applications
            if (editFromDetailsButton) {
              editFromDetailsButton.classList.remove('hidden');
              // Store application ID for editing
              editFromDetailsButton.setAttribute('data-application-id', data.application.application_id);
            }
          } else {
            returnNotesContainer.classList.add('hidden');
            // Hide Edit & Resubmit button if not returned
            if (editFromDetailsButton) {
              editFromDetailsButton.classList.add('hidden');
            }
          }
          
          // Show rejection reason if application was rejected
          if (data.application.status === 'rejected' && data.application.rejection_reason && typeof data.application.rejection_reason === 'string') {
            // Create a rejection reason section if it doesn't exist
            let rejectionReasonContainer = document.getElementById('detailsRejectionReasonContainer');
            if (!rejectionReasonContainer) {
              // Create the container
              rejectionReasonContainer = document.createElement('div');
              rejectionReasonContainer.id = 'detailsRejectionReasonContainer';
              rejectionReasonContainer.className = 'mb-6';
              
              // Create the header
              const headerDiv = document.createElement('div');
              headerDiv.className = 'flex items-center mb-4';
              
              const iconDiv = document.createElement('div');
              iconDiv.className = 'w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center mr-3';
              iconDiv.innerHTML = '<span class="text-sm font-bold">!</span>';
              
              const textDiv = document.createElement('div');
              textDiv.innerHTML = '<h4 class="font-semibold text-lg text-gray-800">Rejection Reason</h4>' +
                                 '<p class="text-gray-600 text-sm">Reason for rejection</p>';
              
              headerDiv.appendChild(iconDiv);
              headerDiv.appendChild(textDiv);
              rejectionReasonContainer.appendChild(headerDiv);
              
              // Create the content area
              const contentDiv = document.createElement('div');
              contentDiv.className = 'space-y-4 bg-red-50 p-4 rounded-lg border border-red-200';
              
              const label = document.createElement('label');
              label.className = 'block text-gray-700 font-medium mb-2';
              label.textContent = 'Administrator Notes';
              
              const reasonContent = document.createElement('div');
              reasonContent.id = 'detailsRejectionReasonContent';
              reasonContent.className = 'w-full px-4 py-3 bg-white border border-red-300 rounded-lg text-gray-700 whitespace-pre-wrap';
              
              contentDiv.appendChild(label);
              contentDiv.appendChild(reasonContent);
              rejectionReasonContainer.appendChild(contentDiv);
              
              // Insert before the modal closing div
              const modalContent = document.getElementById('applicationDetailsContent');
              modalContent.appendChild(rejectionReasonContainer);
            }
            
            // Update the rejection reason content
            document.getElementById('detailsRejectionReasonContent').textContent = data.application.rejection_reason;
            rejectionReasonContainer.classList.remove('hidden');
          } else {
            // Hide rejection reason container if it exists
            const rejectionReasonContainer = document.getElementById('detailsRejectionReasonContainer');
            if (rejectionReasonContainer) {
              rejectionReasonContainer.classList.add('hidden');
            }
          }
          
          // Show the modal
          document.getElementById('applicationDetailsModal').classList.remove('hidden');
        } else {
          alert('Error loading application details: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while loading the application details.');
      });
  }
  
  // Function to close the e-signature modal
  function closeESignatureModal() {
    document.getElementById('eSignatureModal').classList.add('hidden');
  }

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
    
    // If it starts with 'storage/app/public/application/payment_receipt/', format it correctly
    if (path.startsWith('storage/app/public/application/payment_receipt/')) {
      return '/' + path;
    }
    
    // If it starts with 'storage/app/public/', format it correctly
    if (path.startsWith('storage/app/public/')) {
      return '/' + path;
    }
    
    // For other paths in storage, add the storage prefix
    if (path.startsWith('storage/')) {
      return '/' + path;
    }
    
    // Default case - assume it's in the payment receipt directory
    return '/storage/app/public/application/payment_receipt/' + path;
  }

  // Function to initialize signature pad
  function initSignaturePad() {
    const canvas = document.getElementById('signaturePad');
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
    document.getElementById('clearSignature').addEventListener('click', () => {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
    });
    
    // Store reference to signature pad for later use
    window.signaturePad = {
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
  
  // Function to initialize signature tabs
  function initSignatureTabs() {
    const tabs = document.querySelectorAll('.signature-tab');
    const sections = document.querySelectorAll('.signature-section');
    
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        // Remove active class from all tabs
        tabs.forEach(t => t.classList.remove('active'));
        // Hide all sections
        sections.forEach(section => section.classList.add('hidden'));
        
        // Add active class to clicked tab
        tab.classList.add('active');
        
        // Show corresponding section
        const tabType = tab.getAttribute('data-tab');
        document.getElementById(`${tabType}SignatureSection`).classList.remove('hidden');
      });
    });
    
    // Initialize file upload functionality
    initSignatureUpload();
  }
  
  // Function to initialize signature upload
  function initSignatureUpload() {
    const dropzone = document.getElementById('uploadSignatureDropzone');
    const fileInput = document.getElementById('uploadedSignature');
    const preview = document.getElementById('signaturePreview');
    const previewImage = document.getElementById('signaturePreviewImage');
    
    if (!dropzone || !fileInput) return;
    
    // Click on dropzone triggers file input
    dropzone.addEventListener('click', () => {
      fileInput.click();
    });
    
    // Drag and drop functionality
    dropzone.addEventListener('dragover', (e) => {
      e.preventDefault();
      dropzone.classList.add('border-blue-500', 'bg-blue-50');
    });
    
    dropzone.addEventListener('dragleave', () => {
      dropzone.classList.remove('border-blue-500', 'bg-blue-50');
    });
    
    dropzone.addEventListener('drop', (e) => {
      e.preventDefault();
      dropzone.classList.remove('border-blue-500', 'bg-blue-50');
      
      if (e.dataTransfer.files.length) {
        fileInput.files = e.dataTransfer.files;
        handleSignatureFile(fileInput.files[0]);
      }
    });
    
    // File input change
    fileInput.addEventListener('change', () => {
      if (fileInput.files.length) {
        handleSignatureFile(fileInput.files[0]);
      }
    });
    
    // Function to handle selected file
    function handleSignatureFile(file) {
      if (!file.type.match('image.*')) {
        alert('Please select an image file (JPG, PNG)');
        return;
      }
      
      const reader = new FileReader();
      reader.onload = (e) => {
        previewImage.src = e.target.result;
        preview.classList.remove('hidden');
        
        // Store the data URL for later use (consistent with drawn signature)
        window.uploadedSignatureDataUrl = e.target.result;
        // Also store the file for FormData upload
        window.uploadedSignature = file;
      };
      reader.readAsDataURL(file);
    }
  }

  // Function to initialize signature pad when modal opens
  function openESignatureModal(applicationId) {
    // Reset form and hide messages
    document.getElementById('eSignAcceptTerms').checked = false;
    document.getElementById('eSignSuccessMessage').classList.add('hidden');
    document.getElementById('eSignErrorMessage').classList.add('hidden');
    
    // Reset signature sections
    document.getElementById('drawSignatureSection').classList.remove('hidden');
    document.getElementById('uploadSignatureSection').classList.add('hidden');
    
    // Reset tabs
    const tabs = document.querySelectorAll('.signature-tab');
    tabs.forEach(tab => {
      if (tab.getAttribute('data-tab') === 'draw') {
        tab.classList.add('active');
      } else {
        tab.classList.remove('active');
      }
    });
    
    // Clear any previous signature preview
    document.getElementById('signaturePreview').classList.add('hidden');
    document.getElementById('uploadedSignature').value = '';
    window.uploadedSignature = null;
    
    // Initialize signature pad
    setTimeout(() => {
      initSignaturePad();
      if (window.signaturePad) {
        window.signaturePad.clear();
      }
      
      // Initialize signature tabs
      initSignatureTabs();
    }, 100);
    
    // Fetch application details
    fetch(`/client/applications/details/${applicationId}`)
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Check if application status is Payment Verified
          if (data.application.status !== 'Payment Verified') {
            alert('E-signature is only available for applications with Payment Verified status.');
            return;
          }
          
          // Populate e-signature modal with application data
          document.getElementById('eSignPropertyName').textContent = data.application.property_name || 'N/A';
          document.getElementById('eSignPropertyLocation').textContent = data.application.property_location || 'N/A';
          document.getElementById('eSignMoveInDate').textContent = data.application.move_in_date ? new Date(data.application.move_in_date).toLocaleDateString() : 'N/A';
          document.getElementById('eSignDuration').textContent = data.application.contract_duration ? data.application.contract_duration + ' months' : 'N/A';
          document.getElementById('eSignOccupants').textContent = data.application.number_of_occupants || 'N/A';
          
          // Format payment details
          const monthlyRentValue = data.application.monthly_rent ? parseFloat(data.application.monthly_rent) : 0;
          const monthlyRent = monthlyRentValue ? '₱' + monthlyRentValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
          const securityDeposit = monthlyRentValue ? '₱' + monthlyRentValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
          const reservationFeeValue = monthlyRentValue * 0.15;
          const reservationFee = monthlyRentValue ? '₱' + reservationFeeValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') : '₱0.00';
          
          document.getElementById('eSignMonthlyRent').textContent = monthlyRent;
          document.getElementById('eSignSecurityDeposit').textContent = securityDeposit;
          document.getElementById('eSignReservationFee').textContent = reservationFee;
          
          // Populate payment status information
          document.getElementById('eSignPaymentStatus').textContent = data.application.payment_status || 'N/A';
          // Use payment_date from payments table instead of completed_at from applications table
          // Display full date and time instead of just date
          document.getElementById('eSignPaymentDate').textContent = data.application.payment_date ? new Date(data.application.payment_date).toLocaleString() : 'N/A';
          document.getElementById('eSignGcashRefNumber').textContent = data.application.gcash_reference_number || 'N/A';
          
          // Display payment receipt if available
          if (data.application.payment_receipt_path) {
            document.getElementById('eSignReceiptImage').src = data.application.payment_receipt_path;
            document.getElementById('eSignReceiptContainer').classList.remove('hidden');
          } else {
            document.getElementById('eSignReceiptContainer').classList.add('hidden');
          }
          
          // Store application ID for later use
          document.getElementById('eSignatureModal').setAttribute('data-application-id', applicationId);
          
          // Show the modal
          document.getElementById('eSignatureModal').classList.remove('hidden');
        } else {
          alert('Error loading application details: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while loading the application details.');
      });
  }

  // Function to e-sign the contract
  function eSignContract() {
    const acceptTerms = document.getElementById('eSignAcceptTerms');
    if (!acceptTerms.checked) {
      alert('Please agree to the terms and conditions before e-signing the contract.');
      return;
    }
    
    // Check which signature method is being used
    const activeTab = document.querySelector('.signature-tab.active');
    const signatureType = activeTab ? activeTab.getAttribute('data-tab') : 'draw';
    
    let signatureData = null;
    
    if (signatureType === 'draw') {
      // Check if signature pad is empty
      if (window.signaturePad && window.signaturePad.isEmpty()) {
        alert('Please draw your signature before submitting.');
        return;
      }
      
      // Get drawn signature data
      if (window.signaturePad) {
        signatureData = window.signaturePad.toDataURL();
      }
    } else if (signatureType === 'upload') {
      // Check if uploaded signature exists
      if (!window.uploadedSignatureDataUrl) {
        alert('Please upload your signature before submitting.');
        return;
      }
      
      // For uploaded signatures, use the data URL
      signatureData = window.uploadedSignatureDataUrl;
    }
    
    const applicationId = document.getElementById('eSignatureModal').getAttribute('data-application-id');
    
    // Show loading state
    const eSignButton = document.getElementById('eSignContractBtn');
    const originalText = eSignButton.innerHTML;
    eSignButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Signing...';
    eSignButton.disabled = true;
    
    // Handle both signature types with FormData
    const formData = new FormData();
    formData.append('signature_type', signatureType);
    
    if (signatureType === 'draw') {
      // For drawn signatures, send the data URL
      formData.append('signature', signatureData);
    } else {
      // For uploaded signatures, send the data URL
      formData.append('signature', window.uploadedSignatureDataUrl);
    }
    
    // Send AJAX request to e-sign contract
    fetch(`/client/applications/e-sign-contract/${applicationId}`, {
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
        document.getElementById('eSignSuccessMessage').classList.remove('hidden');
        document.getElementById('eSignErrorMessage').classList.add('hidden');
        
        // Hide accept button
        document.getElementById('eSignContractBtn').classList.add('hidden');
        
        // Reload the page after a short delay to show updated status
        setTimeout(() => {
          location.reload();
        }, 3000);
      } else {
        // Show error message
        document.getElementById('eSignErrorMessage').classList.remove('hidden');
        document.getElementById('eSignSuccessMessage').classList.add('hidden');
        document.getElementById('eSignErrorMessageText').textContent = data.message;
        
        // Reset button
        eSignButton.innerHTML = originalText;
        eSignButton.disabled = false;
      }
    })
    .catch(error => {
      console.error('Error:', error);
      document.getElementById('eSignErrorMessage').classList.remove('hidden');
      document.getElementById('eSignSuccessMessage').classList.add('hidden');
      document.getElementById('eSignErrorMessageText').textContent = 'An error occurred while e-signing the contract.';
      
      // Reset button
      eSignButton.innerHTML = originalText;
      eSignButton.disabled = false;
    });
  }
  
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
  document.getElementById('enlargedImageModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeEnlargedImageModal();
    }
  });
  
  // Close e-signature modal when clicking outside
  document.getElementById('eSignatureModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeESignatureModal();
    }
  });
  
</script>

<!-- Enlarged Image Modal -->
<div id="enlargedImageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden">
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