<x-layout />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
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
        box-shadow: 0 0 40px rgba(59, 130, 246, 0.5);
        border: 2px solid rgba(59, 130, 246, 0.5);
    }
    
    .lightbox-video {
        max-width: 90vw;
        max-height: 90vh;
        border-radius: 0.5rem;
        box-shadow: 0 0 40px rgba(59, 130, 246, 0.5);
        border: 2px solid rgba(59, 130, 246, 0.5);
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
        border-color: rgba(59, 130, 246, 0.5);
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
</style>
@php
use Illuminate\Support\Str;
@endphp
<main class="flex-1 flex flex-col">
  <x-Client.header :user="$user"/>

  <div class="p-6 flex-grow flex flex-col">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-800">Report Problems</h1>
      <p class="text-gray-600">Submit and manage your property problem reports</p>
    </div>

    <div class="border-b border-gray-200 mb-8">
      <x-Client.navigation :pending-applications-count="$pendingApplicationsCount ?? 0" />
    </div>

    <!-- Container -->
    <div class="bg-white rounded-lg shadow-md p-6 flex-grow">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">My Problem Reports</h2>
        <button id="openReportModal" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
          <i class="fas fa-plus mr-2"></i>New Report
        </button>
      </div>

      <!-- Success/Error Messages -->
      @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-3">
              <p>{{ session('success') }}</p>
            </div>
          </div>
        </div>
      @endif

      @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-3">
              <p>{{ session('error') }}</p>
            </div>
          </div>
        </div>
      @endif

      <!-- Placeholder for when there are no reports -->
      <div class="text-center py-12" id="noReportsSection" style="display: none;">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No problem reports</h3>
        <p class="mt-1 text-sm text-gray-500">Get started by submitting a new problem report.</p>
        <div class="mt-6">
          <button id="openReportModalEmpty" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
            <i class="fas fa-plus mr-2"></i>Create Report
          </button>
        </div>
      </div>

      <!-- Table for displaying reports -->
      <div class="overflow-x-auto" id="reportsTableSection">
        <table class="min-w-full bg-white">
          <thead class="bg-gray-50">
            <tr>
              <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Report ID</th>
              <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
              <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
              <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Submitted</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @if(isset($reports) && $reports->count() > 0)
              @foreach($reports as $report)
                <tr class="hover:bg-gray-50 cursor-pointer" data-report-id="{{ $report->report_id }}">
                  <td class="py-3 px-4">{{ $report->report_id }}</td>
                  <td class="py-3 px-4">
                    <div class="font-medium text-gray-900">{{ $report->title }}</div>
                    <div class="text-sm text-gray-500">{{ Str::limit($report->description, 50) }}</div>
                  </td>
                  <td class="py-3 px-4">{{ $report->property_name ?? 'N/A' }}</td>
                  <td class="py-3 px-4">
                    @if($report->status == 'pending')
                      <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                    @elseif($report->status == 'in_progress')
                      <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">In Progress</span>
                    @elseif($report->status == 'resolved')
                      <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Resolved</span>
                    @elseif($report->status == 'rejected')
                      <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>
                    @else
                      <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ ucfirst($report->status) }}</span>
                    @endif
                  </td>
                  <td class="py-3 px-4">{{ $report->created_at ? \Carbon\Carbon::parse($report->created_at)->format('M d, Y') : 'N/A' }}</td>
                </tr>
              @endforeach
            @else
              <tr>
                <td colspan="5" class="py-8 px-4 text-center text-gray-500">
                  No problem reports found.
                </td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<!-- Report Problem Modal -->
<div id="reportProblemModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-3xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Report a Problem</h3>
        <button onclick="closeReportModal()" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <form id="reportProblemForm" action="{{ route('client.report.problem.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <!-- Success Message -->
        <div id="reportSuccessMessage" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
          <strong class="font-bold">Success! </strong>
          <span class="block sm:inline">Your problem report has been submitted successfully!</span>
        </div>
        
        <!-- Error Message -->
        <div id="reportErrorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
          <strong class="font-bold">Error! </strong>
          <span class="block sm:inline" id="reportErrorMessageText">There was an error submitting your report.</span>
        </div>
        
        <!-- Validation Errors -->
        <div id="reportValidationErrors" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
          <strong class="font-bold">Whoops! </strong>
          <span class="block sm:inline">Please correct the errors below.</span>
          <ul class="list-disc list-inside mt-2" id="reportValidationErrorList">
          </ul>
        </div>
        
        <!-- Title -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">1</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Problem Details</h4>
              <p class="text-gray-600 text-sm">Provide details about the issue</p>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div>
              <label for="title" class="block text-gray-700 font-medium mb-2">Title *</label>
              <input type="text" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" id="title" name="title" required placeholder="Brief description of the problem">
            </div>
            
            <div>
              <label for="description" class="block text-gray-700 font-medium mb-2">Description *</label>
              <textarea class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" id="description" name="description" rows="4" required placeholder="Please describe the problem in detail..."></textarea>
            </div>
          </div>
        </div>
        
        <!-- Property/Unit Selection -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">2</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Property Information</h4>
              <p class="text-gray-600 text-sm">Select the related property/unit (optional)</p>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div>
              <label for="property_id" class="block text-gray-700 font-medium mb-2">Related Property/Unit</label>
              <select class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" id="property_id" name="property_id">
                <option value="">Select a property (optional)</option>
                @foreach($activeRentals as $index => $rental)
                  <option value="{{ $rental->property_id }}" {{ $index === 0 ? 'selected' : '' }}>
                    {{ $rental->property_name }} - {{ $rental->property_location }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        
        <!-- Media Upload -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">3</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Media Attachments</h4>
              <p class="text-gray-600 text-sm">Upload images or videos to illustrate the problem</p>
            </div>
          </div>
          
          <div class="space-y-6 bg-gray-50 p-4 rounded-lg">
            <!-- Image Upload -->
            <div>
              <label class="block text-gray-700 font-medium mb-2">Upload Image (Optional)</label>
              <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer transition duration-300 hover:border-green-500 hover:bg-green-50" id="imageDropArea">
                <input type="file" id="image" name="image" accept="image/*" class="hidden">
                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">Drag & drop your image here or <span class="text-blue-600 font-medium">browse files</span></p>
                <p class="text-gray-500 text-sm mt-1">Supported formats: JPG, JPEG, PNG, GIF. Max size: 5MB</p>
                <p class="text-gray-500 text-sm mt-1" id="imageName"></p>
              </div>
            </div>
            
            <!-- Video Upload -->
            <div>
              <label class="block text-gray-700 font-medium mb-2">Upload Video (Optional)</label>
              <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer transition duration-300 hover:border-green-500 hover:bg-green-50" id="videoDropArea">
                <input type="file" id="video" name="video" accept="video/*" class="hidden">
                <i class="fas fa-video text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">Drag & drop your video here or <span class="text-blue-600 font-medium">browse files</span></p>
                <p class="text-gray-500 text-sm mt-1">Supported formats: MP4, MOV, AVI, WMV. Max size: 10MB</p>
                <p class="text-gray-500 text-sm mt-1" id="videoName"></p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Submit Button -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
          <button type="button" onclick="closeReportModal()" class="px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
            Cancel
          </button>
          <button type="submit" id="submitReportBtn" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-lg shadow hover:from-blue-600 hover:to-indigo-700 transition duration-300">
            Submit Report
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Report Details Modal -->
<div id="reportDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-4xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Report Details</h3>
        <button onclick="closeReportDetailsModal()" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="reportDetailsContent" class="space-y-6">
        <!-- Report details will be loaded here -->
      </div>
    </div>
  </div>
</div>

<script>
  // Show/hide reports table and placeholder based on whether there are reports
  document.addEventListener('DOMContentLoaded', function() {
    const reportsTableSection = document.getElementById('reportsTableSection');
    const noReportsSection = document.getElementById('noReportsSection');
    
    // Check if there are reports (by checking if the table has data rows)
    const hasReports = reportsTableSection.querySelector('tbody tr:not([colspan])') !== null;
    
    if (hasReports) {
      reportsTableSection.style.display = 'block';
      noReportsSection.style.display = 'none';
    } else {
      reportsTableSection.style.display = 'none';
      noReportsSection.style.display = 'block';
    }
  });
  
  // Open report modal
  document.getElementById('openReportModal').addEventListener('click', function() {
    document.getElementById('reportProblemModal').classList.remove('hidden');
  });
  
  document.getElementById('openReportModalEmpty').addEventListener('click', function() {
    document.getElementById('reportProblemModal').classList.remove('hidden');
  });
  
  // Close report modal
  function closeReportModal() {
    document.getElementById('reportProblemModal').classList.add('hidden');
    
    // Reset form
    document.getElementById('reportProblemForm').reset();
    
    // Clear file names
    document.getElementById('imageName').textContent = '';
    document.getElementById('videoName').textContent = '';
    
    // Hide messages
    document.getElementById('reportSuccessMessage').classList.add('hidden');
    document.getElementById('reportErrorMessage').classList.add('hidden');
    document.getElementById('reportValidationErrors').classList.add('hidden');
  }
  
  // Image drag and drop functionality
  const imageDropArea = document.getElementById('imageDropArea');
  const imageInput = document.getElementById('image');
  const imageName = document.getElementById('imageName');
  
  imageDropArea.addEventListener('click', () => {
    imageInput.click();
  });
  
  imageInput.addEventListener('change', function() {
    if (this.files.length > 0) {
      imageName.textContent = this.files[0].name;
    }
  });
  
  // Video drag and drop functionality
  const videoDropArea = document.getElementById('videoDropArea');
  const videoInput = document.getElementById('video');
  const videoName = document.getElementById('videoName');
  
  videoDropArea.addEventListener('click', () => {
    videoInput.click();
  });
  
  videoInput.addEventListener('change', function() {
    if (this.files.length > 0) {
      videoName.textContent = this.files[0].name;
    }
  });
  
  // Handle form submission
  document.getElementById('reportProblemForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show loading state
    const submitBtn = document.getElementById('submitReportBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Submitting...';
    submitBtn.disabled = true;
    
    // Hide previous messages
    document.getElementById('reportSuccessMessage').classList.add('hidden');
    document.getElementById('reportErrorMessage').classList.add('hidden');
    document.getElementById('reportValidationErrors').classList.add('hidden');
    
    // Create FormData object
    const formData = new FormData(this);
    
    // Send AJAX request
    fetch(this.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json', // Explicitly request JSON response
      }
    })
    .then(response => {
      // Check if response is OK (2xx status)
      if (!response.ok) {
        throw new Error(`HTTP error! Status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        // Show success message
        document.getElementById('reportSuccessMessage').classList.remove('hidden');
        
        // Reset form
        this.reset();
        imageName.textContent = '';
        videoName.textContent = '';
        
        // Reload the page after a short delay
        setTimeout(() => {
          location.reload();
        }, 2000);
      } else {
        // Show error message
        document.getElementById('reportErrorMessage').classList.remove('hidden');
        document.getElementById('reportErrorMessageText').textContent = data.message || 'There was an error submitting your report.';
        
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
      }
    })
    .catch(error => {
      console.error('Error:', error);
      
      // Show error message
      document.getElementById('reportErrorMessage').classList.remove('hidden');
      document.getElementById('reportErrorMessageText').textContent = 'An error occurred while submitting your report: ' + error.message;
      
      // Reset button
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
    });
  });
  
  // Make table rows clickable
  document.addEventListener('DOMContentLoaded', function() {
    // Add click event to open report details modal
    const reportRows = document.querySelectorAll('#reportsTableSection tbody tr[data-report-id]');
    reportRows.forEach(row => {
      row.addEventListener('click', function(e) {
        // Prevent opening modal when clicking on interactive elements
        if (e.target.tagName === 'BUTTON' || e.target.tagName === 'A') {
          return;
        }
        
        // Get report ID from data attribute
        const reportId = this.getAttribute('data-report-id');
        
        // Open report details modal
        openReportDetailsModal(reportId);
      });
    });
  });
  
  // Function to open report details modal
  function openReportDetailsModal(reportId) {
    // Show loading state
    const modalContent = document.getElementById('reportDetailsContent');
    modalContent.innerHTML = `
      <div class="flex justify-center items-center py-10">
        <svg class="animate-spin h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
      </div>
    `;
    
    // Show modal
    document.getElementById('reportDetailsModal').classList.remove('hidden');
    
    // Debugging: log the reportId
    console.log('Fetching report details for ID:', reportId);
    
    // Construct URL
    const url = `/client/report-problem/details/${reportId}`;
    console.log('Fetching from URL:', url);
    
    // Fetch report details
    fetch(url)
      .then(response => {
        console.log('Response status:', response.status);
        return response.json();
      })
      .then(data => {
        console.log('Response data:', data);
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
              statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>';
              break;
            case 'in_progress':
              statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">In Progress</span>';
              break;
            case 'resolved':
              statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Resolved</span>';
              break;
            case 'rejected':
              statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>';
              break;
            default:
              // Capitalize first letter of status
              const capitalizedStatus = data.report.status.charAt(0).toUpperCase() + data.report.status.slice(1);
              statusBadge = `<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">${capitalizedStatus}</span>`;
          }
          
          // Build media section
          let mediaSection = '';
          if (data.report.image_url || data.report.video_url) {
            mediaSection = `
              <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-lg text-gray-800 mb-3">Media Attachments</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            `;
            
            if (data.report.image_url) {
              mediaSection += `
                <div>
                  <h5 class="text-sm font-medium text-gray-700 mb-2">Image</h5>
                  <img src="${data.report.image_url}" alt="Report Image" class="clickable-media rounded-lg max-h-64 object-contain" data-type="image">
                </div>
              `;
            }
            
            if (data.report.video_url) {
              mediaSection += `
                <div>
                  <h5 class="text-sm font-medium text-gray-700 mb-2">Video</h5>
                  <video controls class="clickable-media rounded-lg max-h-64" data-type="video">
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
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <h4 class="font-semibold text-gray-700">Report ID</h4>
                    <p class="text-gray-900">${data.report.report_id}</p>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-700">Status</h4>
                    <p>${statusBadge}</p>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-700">Submitted Date</h4>
                    <p class="text-gray-900">${createdAt}</p>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-700">Last Updated</h4>
                    <p class="text-gray-900">${updatedAt}</p>
                  </div>
                  ${data.report.property_name ? `
                  <div>
                    <h4 class="font-semibold text-gray-700">Property</h4>
                    <p class="text-gray-900">${data.report.property_name}</p>
                  </div>
                  ` : ''}
                </div>
              </div>
              
              <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-lg text-gray-800 mb-2">Title</h4>
                <p class="text-gray-900">${data.report.title}</p>
              </div>
              
              <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-lg text-gray-800 mb-2">Description</h4>
                <p class="text-gray-900 whitespace-pre-wrap">${data.report.description}</p>
              </div>
              
              ${mediaSection}
            </div>
          `;
          
          // Add click listeners to media elements
          addMediaClickListeners();
        } else {
          modalContent.innerHTML = `
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
              <strong class="font-bold">Error! </strong>
              <span class="block sm:inline">${data.message || 'Failed to load report details.'}</span>
            </div>
          `;
        }
      })
      .catch(error => {
        console.error('Error:', error);
        modalContent.innerHTML = `
          <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <strong class="font-bold">Error! </strong>
            <span class="block sm:inline">An error occurred while loading report details.</span>
          </div>
        `;
      });
  }
  
  // Function to close report details modal
  function closeReportDetailsModal() {
    document.getElementById('reportDetailsModal').classList.add('hidden');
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