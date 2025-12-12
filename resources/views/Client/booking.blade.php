<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $property->apartment }} - Booking</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <!-- Include CSRF token for AJAX requests -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50">

  <!-- Add the header component -->
  <x-Client.header :user="$user"/>

  <!-- Breadcrumb -->
  <div class="text-sm text-gray-600 p-4">
    <a href="{{ route('landing') }}" class="text-blue-500 hover:underline">Home</a> > 
    <a href="{{ route('client.findingapartment', request()->except(['property_id'])) }}" class="text-blue-500 hover:underline">Find Apartment</a> > 
    <span>{{ $property->apartment }}</span>
  </div>

  <!-- Container -->
  <div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Left content -->
    <div class="lg:col-span-2 space-y-4">

      <!-- Title & Info -->
      <div>
        <h1 class="text-2xl font-bold">{{ $property->apartment }}</h1>
        <p class="text-gray-600">{{ $property->location }}</p>
        <span class="text-green-600 font-medium">✔ Available for Renting</span>
      </div>

      <!-- Enhanced Header Image Gallery -->
      <div class="relative overflow-hidden rounded-xl">
        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent z-10"></div>
        
        <!-- Image Gallery Container -->
        <div id="bookingImageGallery" class="relative" data-asset-path="{{ asset('') }}">
          <!-- Main Image Display -->
          <div id="mainImageContainer" class="relative">
            <img id="mainImage" src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==" alt="Property Image" 
                 class="w-full h-80 md:h-96 lg:h-[500px] object-cover transition-transform duration-500">
            
            <!-- Navigation Arrows -->
            <button id="prevImageBtn" 
                    class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white rounded-full p-2 transition-all duration-300 z-20 opacity-0 pointer-events-none">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
              </svg>
            </button>
            
            <button id="nextImageBtn" 
                    class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white rounded-full p-2 transition-all duration-300 z-20 opacity-0 pointer-events-none">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </button>
            
            <!-- Image Counter -->
            <div id="imageCounter" 
                 class="absolute bottom-4 left-4 bg-black/60 text-white px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm z-20 opacity-0">
              <span id="currentImageIndex">1</span> / <span id="totalImages">1</span>
            </div>
          </div>
          
          <!-- Thumbnail Strip -->
          <div id="thumbnailStrip" class="absolute bottom-0 left-0 right-0 p-4 opacity-0 pointer-events-none transition-opacity duration-300">
            <div class="flex space-x-2 overflow-x-auto scrollbar-hide">
              <!-- Thumbnails will be populated by JavaScript -->
            </div>
          </div>
        </div>
        
        <!-- No Images Placeholder -->
        <div id="noImagesPlaceholder" class="hidden w-full h-80 md:h-96 lg:h-[500px] bg-gray-200 flex items-center justify-center">
          <div class="text-center text-gray-500">
            <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <p class="text-lg font-medium">No Images Available</p>
            <p class="text-sm">This property doesn't have any images yet</p>
          </div>
        </div>
      </div>

      <!-- Description -->
      <div class="bg-white p-4 rounded shadow">
        <h2 class="text-lg font-semibold">Description</h2>
        <p class="text-gray-700 mt-2">
          {{ $property->description ?? 'No description available.' }}
        </p>
      </div>

      <!-- Property Details -->
      <div class="bg-white p-4 rounded shadow">
        <h2 class="text-lg font-semibold mb-3">Property Details</h2>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <p class="text-sm text-gray-500">Property Type</p>
            <p class="font-medium">{{ $property->property_type }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Rental Type</p>
            <p class="font-medium">{{ $property->rental_type ?? 'Not specified' }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Bedrooms</p>
            <p class="font-medium">{{ $property->bedrooms }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Bathrooms</p>
            <p class="font-medium">{{ $property->bathrooms }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Area</p>
            <p class="font-medium">{{ $property->area }} sqm</p>
          </div>
        </div>
      </div>

      <!-- Map Section -->
      <div class="bg-white p-4 rounded shadow relative" style="z-index: 0; position: relative;">
        <h2 class="text-lg font-semibold mb-3">Property Location</h2>
        <div id="propertyMap" class="w-full h-80 rounded-lg" style="z-index: 0; position: relative;"></div>
        <div class="mt-2 text-sm text-gray-600">
          <p><strong>Address:</strong> {{ $property->location }}</p>
          <p><strong>Coordinates:</strong> {{ $property->latitude }}, {{ $property->longitude }}</p>
        </div>
      </div>

    </div>

    <!-- Right sidebar -->
    <div class="space-y-6">

      <!-- Pricing Info -->
      <div class="bg-white p-4 rounded shadow">
        <div class="flex justify-between">
          <div>
            <p class="text-sm text-gray-500">
              @if(isset($property->rental_type) && $property->rental_type === 'Daily rentals')
                Night Rate
              @else
                Month Rate
              @endif
            </p>
            <p class="font-bold text-lg">
              @if(isset($property->rental_type) && $property->rental_type === 'Daily rentals')
                ₱{{ number_format($property->price / 30, 2) }}
              @else
                ₱{{ number_format($property->price, 2) }}
              @endif
            </p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Sq. Area</p>
            <p class="font-bold text-lg">{{ $property->area }} sqm</p>
          </div>
        </div>
        
        <!-- Security Deposit -->
        <div class="mt-4 pt-4 border-t border-gray-200">
          <p class="text-sm text-gray-500">Security Deposit</p>
          <p class="font-bold text-lg">
            @if(isset($property->rental_type) && $property->rental_type === 'Daily rentals')
              ₱{{ number_format($property->price / 30, 2) }}
            @else
              ₱{{ number_format($property->price, 2) }}
            @endif
          </p>
        </div>
        
        <!-- Book Now Button -->
        <div class="mt-4">
          <button onclick="document.getElementById('applicationModal').classList.remove('hidden')" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
           Rental Application
          </button>
        </div>
        <!-- Schedule Visit Button -->
        <div class="mt-4">
          <button onclick="document.getElementById('visitModal').classList.remove('hidden')" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
           Schedule Apartment Visit
          </button>
        </div>
      </div>

      <!-- Inquiry Form -->
      <div class="bg-lime-100 p-4 rounded shadow">
        <h3 class="font-semibold text-lg mb-3">Send Inquiry</h3>
        <form id="inquiryForm" class="space-y-3">
          @csrf
          <input type="hidden" name="property_id" value="{{ $property->property_id }}">
          <input type="text" name="name" placeholder="Name" class="w-full border rounded p-2" value="{{ isset($user) && is_array($user) && isset($user['name']) ? $user['name'] : '' }}" required>
          <input type="email" name="email" placeholder="Email" class="w-full border rounded p-2" value="{{ isset($user) && is_array($user) && isset($user['email']) ? $user['email'] : '' }}" required>
          <input type="text" name="mobile" placeholder="Mobile" class="w-full border rounded p-2" value="{{ isset($user) && is_array($user) && isset($user['contact_number']) ? $user['contact_number'] : '' }}" required>
          <textarea name="message" placeholder="Your message" class="w-full border rounded p-2" rows="4" required></textarea>
          <button type="submit" id="submitInquiry" class="w-full bg-gray-700 text-white py-2 rounded hover:bg-gray-800">Submit</button>
        </form>
        <!-- Success message -->
        <div id="inquirySuccess" class="hidden mt-3 p-3 bg-green-100 text-green-700 rounded">
          Your inquiry has been sent successfully! <a href="{{ route('client.inquiry') }}" class="underline font-medium">View your inquiries</a>
        </div>
        <!-- Error message -->
        <div id="inquiryError" class="hidden mt-3 p-3 bg-red-100 text-red-700 rounded">
          There was an error sending your inquiry. Please try again.
        </div>
      </div>

      <!-- Contact Person -->
      <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold text-lg mb-3">Property Owner</h3>
        <div class="flex items-center space-x-4">
          <!-- Owner Avatar -->
          <img src="{{ $property->avatar ?: 'https://via.placeholder.com/100' }}" 
               alt="Owner Avatar" 
               class="w-16 h-16 rounded-full object-cover border-2 border-gray-200">
          
          <!-- Owner Details -->
          <div class="flex-1">
            <p class="font-semibold text-lg">{{ $property->owner_name }}</p>
            <p class="text-sm text-gray-600">Property Owner</p>
            
            <!-- Owner Contact Info (if available) -->
            @if(isset($property->contact_number) && $property->contact_number)
              <div class="mt-2 flex items-center text-sm text-gray-600">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                {{ $property->contact_number }}
              </div>
            @endif
            
            <!-- Owner Email -->
            <div class="mt-1 flex items-center text-sm text-gray-600">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
              </svg>
              {{ $property->email }}
            </div>
          </div>
        </div>
        
        <!-- Owner Properties Count -->
        <div class="mt-4 pt-3 border-t border-gray-100">
          <p class="text-sm text-gray-600">
            <span class="font-medium">About the owner:</span> Verified property owner with experience in rental management.
          </p>
        </div>
      </div>

    </div>
  </div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 flex items-center justify-center z-50 hidden overflow-y-auto py-4" style="background-color: rgba(0, 0, 0, 0.3);">
  <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4 shadow-2xl my-auto">
    <div class="text-center">
      <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
        <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
      </div>
      <h3 class="text-2xl font-bold text-gray-900 mb-2">Inquiry Sent!</h3>
      <p class="text-gray-600 mb-6">Your inquiry has been sent to the property owner.</p>
      <p id="success_inquiry_reference" class="text-sm font-medium text-gray-900 mb-6 bg-gray-50 p-3 rounded-lg"></p>
      <div id="inquiryInstructions" class="bg-blue-50 rounded-xl p-5 mb-6 border border-blue-100">
        <h4 class="font-bold text-blue-800 mb-3 text-lg">Next Steps</h4>
        <ul class="text-sm text-blue-700 text-left space-y-2">
          <li class="flex items-start">
            <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span>Wait for the property owner to respond to your inquiry</span>
          </li>
          <li class="flex items-start">
            <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span>You will receive a response via email shortly</span>
          </li>
          <li class="flex items-start">
            <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span>Check your inquiry status in your account</span>
          </li>
        </ul>
      </div>
      <button id="closeSuccessModal" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all font-medium shadow-md hover:shadow-lg">
        View My Inquiries
      </button>
    </div>
  </div>
</div>

<!-- Application Modal -->
<div id="applicationModal" class="fixed inset-0 flex items-center justify-center z-40 hidden overflow-y-auto py-4" style="background-color: rgba(0, 0, 0, 0.3);">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-3xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Apply for {{ $property->apartment }}</h3>
        <button onclick="document.getElementById('applicationModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <form id="applicationForm" action="{{ route('client.applications.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="property_id" value="{{ $property->property_id }}">
        
        <!-- Success Message -->
        @if(session('success'))
          <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Success! </strong>
            <span class="block sm:inline">{{ session('success') }}</span>
          </div>
        @endif
        
        <!-- Error Message -->
        @if(session('error'))
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Error! </strong>
            <span class="block sm:inline">{{ session('error') }}</span>
          </div>
        @endif
        
        <!-- Validation Errors -->
        @if($errors->any())
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Whoops! </strong>
            <span class="block sm:inline">Please correct the errors below.</span>
            <ul class="list-disc list-inside mt-2">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        
        <!-- Proof of Income -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">1</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Proof of Income (optional)</h4>
              <p class="text-gray-600 text-sm">Upload your payslip, COE, or bank statement</p>
            </div>
          </div>
          
          <div class="space-y-4">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Income Document Type</label>
              <div class="flex space-x-4">
                <label class="inline-flex items-center">
                  <input type="radio" class="form-radio text-blue-600" name="income_document_type" value="payslip" {{ old('income_document_type') == 'payslip' ? 'checked' : '' }}>
                  <span class="ml-2">Payslip</span>
                </label>
                <label class="inline-flex items-center">
                  <input type="radio" class="form-radio text-blue-600" name="income_document_type" value="coe" {{ old('income_document_type') == 'coe' ? 'checked' : '' }}>
                  <span class="ml-2">COE</span>
                </label>
                <label class="inline-flex items-center">
                  <input type="radio" class="form-radio text-blue-600" name="income_document_type" value="bank_statement" {{ old('income_document_type') == 'bank_statement' ? 'checked' : '' }}>
                  <span class="ml-2">Bank Statement</span>
                </label>
              </div>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Upload File</label>
              <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300">
                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">Drag & drop your file here or <span class="text-blue-500">browse files</span></p>
                <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                <input type="file" name="income_document" class="hidden" accept="image/*,application/pdf">
              </div>
            </div>
          </div>
        </div>
        
        <!-- Desired Move-in Date -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">2</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Desired Move-in Date (required)</h4>
              <p class="text-gray-600 text-sm">When would you like to move in?</p>
            </div>
          </div>
          
          <div>
            <input type="date" name="move_in_date" value="{{ old('move_in_date') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" required>
          </div>
        </div>
        
        <!-- Message to Landlord -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">3</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Message to Landlord (optional)</h4>
              <p class="text-gray-600 text-sm">Introduce yourself or share any concerns</p>
            </div>
          </div>
          
          <div>
            <textarea name="message_to_landlord" placeholder="Write your message here..." rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300">{{ old('message_to_landlord') }}</textarea>
          </div>
        </div>
        
        <!-- Number of Occupants -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">4</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Number of Occupants (required)</h4>
              <p class="text-gray-600 text-sm">How many people will be living in the property?</p>
            </div>
          </div>
          
          <div class="mt-2">
            <label for="number_of_occupants" class="block text-gray-700 font-medium mb-2">Number of Occupants</label>
            <div class="relative">
              <input type="number" id="number_of_occupants" name="number_of_occupants" min="1" max="10" value="{{ old('number_of_occupants') }}" 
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
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">5</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Contract Duration (required)</h4>
              <p class="text-gray-600 text-sm">How many months do you plan to stay?</p>
            </div>
          </div>
          
          <div class="mt-2">
            <label for="contract_duration" class="block text-gray-700 font-medium mb-2">Number of Months</label>
            <div class="relative">
              <input type="number" id="contract_duration" name="contract_duration" min="1" max="60" value="{{ old('contract_duration') }}" 
                     class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300 pr-12" 
                     placeholder="Enter number of months (1-60)" required>
              <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500">
                months
              </div>
            </div>
            <p class="mt-1 text-sm text-gray-500">Enter the number of months you plan to stay (1-60 months)</p>
          </div>
        </div>
  
        <!-- ID Upload -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">6</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">ID Upload (required)</h4>
              <p class="text-gray-600 text-sm">Upload a valid government-issued ID for verification</p>
            </div>
          </div>
          
          <div>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300">
              <i class="fas fa-id-card text-3xl text-gray-400 mb-2"></i>
              <p class="text-gray-600">Drag & drop your ID here or <span class="text-blue-500">browse files</span></p>
              <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
              <input type="file" name="valid_id" class="hidden" accept="image/*,application/pdf" required>
            </div>
          </div>
        </div>
        
        <!-- Terms & Conditions -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">7</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Terms & Conditions Confirmation (required)</h4>
              <p class="text-gray-600 text-sm">Please agree to our rental terms</p>
            </div>
          </div>
          
          <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <label class="flex items-start">
              <input type="checkbox" name="terms_agreed" class="mt-1 text-blue-600" {{ old('terms_agreed') ? 'checked' : '' }} required>
              <span class="ml-3 text-gray-700">I agree to the rental terms and certify that the information provided is true.</span>
            </label>
          </div>

               <!-- Success Message -->
        @if(session('visit_success'))
          <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Success! </strong>
            <span class="block sm:inline">{{ session('visit_success') }}</span>
          </div>
        @endif
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 pt-4">
          <button type="button" onclick="document.getElementById('applicationModal').classList.add('hidden')" class="px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
            Cancel
          </button>
          <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-medium rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
            Submit Application
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Visit Request Modal -->
<div id="visitModal" class="fixed inset-0 flex items-center justify-center z-40 hidden py-4" style="background-color: rgba(0, 0, 0, 0.3);">
  <div class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-3xl w-full mx-4 my-auto max-h-[90vh] overflow-y-auto">
    <div class="p-1 bg-gradient-to-r from-green-500 to-emerald-600"></div>
    
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Schedule Apartment Visit</h3>
        <button onclick="document.getElementById('visitModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <form id="visitForm" action="{{ route('client.visit.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="property_id" value="{{ $property->property_id }}">
        

        
        <!-- Error Message -->
        @if(session('visit_error'))
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Error! </strong>
            <span class="block sm:inline">{{ session('visit_error') }}</span>
          </div>
        @endif
        
        <!-- Validation Errors -->
        @if($errors->any())
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Whoops! </strong>
            <span class="block sm:inline">Please correct the errors below.</span>
            <ul class="list-disc list-inside mt-2">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        
        <!-- Tenant Information -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">1</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Tenant Information</h4>
              <p class="text-gray-600 text-sm">Auto-filled from your account</p>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Full Name</label>
              <input type="text" name="full_name" value="{{ isset($user) && is_array($user) ? $user['name'] : '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300" readonly>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 font-medium mb-2">Contact Number</label>
                <input type="text" name="contact_number" value="{{ isset($user) && is_array($user) && isset($user['contact_number']) ? $user['contact_number'] : '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300" readonly>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Email Address</label>
                <input type="email" name="email" value="{{ isset($user) && is_array($user) ? $user['email'] : '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300" readonly>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Apartment Information -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">2</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Apartment Information</h4>
              <p class="text-gray-600 text-sm">Auto-filled property details</p>
            </div>
          </div>
          
          <div class="space-y-4 bg-gray-50 p-4 rounded-lg">
            <div>
              <label class="block text-gray-700 font-medium mb-2">Property Name / Unit Name</label>
              <input type="text" name="property_name" value="{{ $property->apartment }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300" readonly>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Address</label>
              <input type="text" name="address" value="{{ $property->location }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300" readonly>
            </div>
            
            <div>
              <label class="block text-gray-700 font-medium mb-2">Landlord Name</label>
              <input type="text" name="landlord_name" value="{{ $property->owner_name ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300" readonly>
            </div>
          </div>
        </div>
        
        <!-- Preferred Visit Schedule -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">3</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Preferred Visit Schedule</h4>
              <p class="text-gray-600 text-sm">Select your preferred dates and times</p>
            </div>
          </div>
          
          <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 font-medium mb-2">Preferred Date (required)</label>
                <input type="date" name="preferred_date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300" required>
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Preferred Time (required)</label>
                <input type="time" name="preferred_time" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300" required>
              </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 font-medium mb-2">Alternative Date (optional)</label>
                <input type="date" name="alternative_date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300">
              </div>
              
              <div>
                <label class="block text-gray-700 font-medium mb-2">Alternative Time (optional)</label>
                <input type="time" name="alternative_time" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300">
              </div>
            </div>
          </div>
        </div>
        
        <!-- Purpose of Visit -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">4</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Purpose of Visit</h4>
              <p class="text-gray-600 text-sm">Select the purpose of your visit</p>
            </div>
          </div>
          
          <div class="space-y-3">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
              <label class="cursor-pointer">
                <input type="radio" name="purpose_of_visit" class="sr-only peer" value="First viewing" required>
                <div class="text-center p-3 border border-gray-300 rounded-lg peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:font-semibold transition duration-300 h-full flex items-center justify-center">
                  <span class="block font-medium">First viewing</span>
                </div>
              </label>
              
              <label class="cursor-pointer">
                <input type="radio" name="purpose_of_visit" class="sr-only peer" value="Follow-up viewing" required>
                <div class="text-center p-3 border border-gray-300 rounded-lg peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:font-semibold transition duration-300 h-full flex items-center justify-center">
                  <span class="block font-medium">Follow-up viewing</span>
                </div>
              </label>
              
              <label class="cursor-pointer">
                <input type="radio" name="purpose_of_visit" class="sr-only peer" value="Checking amenities" required>
                <div class="text-center p-3 border border-gray-300 rounded-lg peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:font-semibold transition duration-300 h-full flex items-center justify-center">
                  <span class="block font-medium">Checking amenities</span>
                </div>
              </label>
              
              <label class="cursor-pointer">
                <input type="radio" name="purpose_of_visit" class="sr-only peer" value="Contract verification" required>
                <div class="text-center p-3 border border-gray-300 rounded-lg peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:font-semibold transition duration-300 h-full flex items-center justify-center">
                  <span class="block font-medium">Contract verification</span>
                </div>
              </label>
              
              <label class="cursor-pointer md:col-span-2">
                <input type="radio" name="purpose_of_visit" class="sr-only peer" value="Others" id="purpose_others" required>
                <div class="text-center p-3 border border-gray-300 rounded-lg peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:font-semibold transition duration-300 h-full flex items-center justify-center">
                  <span class="block font-medium">Others</span>
                </div>
              </label>
            </div>
            
            <div id="other_purpose_container" class="hidden mt-3">
              <label class="block text-gray-700 font-medium mb-2">Please specify</label>
              <input type="text" name="other_purpose" placeholder="Specify your purpose..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300">
            </div>
          </div>
        </div>
        
        <!-- Additional Notes -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">5</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Additional Notes</h4>
              <p class="text-gray-600 text-sm">Anything you want the landlord to know?</p>
            </div>
          </div>
          
          <div>
            <textarea name="additional_notes" placeholder="Write any additional notes here..." rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300"></textarea>
          </div>
        </div>
        
        <!-- Verification Requirement -->
        <div class="mb-6">
          <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
              <span class="text-sm font-bold">6</span>
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-800">Verification Requirement</h4>
              <p class="text-gray-600 text-sm">Required for security purposes</p>
            </div>
          </div>
          
          <div class="space-y-6">
            <!-- ID Upload -->
            <div>
              <label class="block text-gray-700 font-medium mb-2">Attach Valid ID (required)</label>
              <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 w-full text-center cursor-pointer hover:border-green-400 transition duration-300">
                <i class="fas fa-id-card text-3xl text-gray-400 mb-2"></i>
                <p class="text-gray-600">Drag & drop your ID here or <span class="text-green-500">browse files</span></p>
                <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                <input type="file" name="valid_id" class="hidden" accept="image/*,application/pdf" required>
              </div>
            </div>
            
            <!-- Terms & Conditions -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
              <label class="flex items-start">
                <input type="checkbox" name="terms_agreed" class="mt-1 text-green-600" required>
                <span class="ml-3 text-gray-700">I agree to follow building rules, respect schedule, and avoid no-show.</span>
              </label>
            </div>
          </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 pt-4">
          <button type="button" onclick="document.getElementById('visitModal').classList.add('hidden')" class="px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
            Cancel
          </button>
          <button type="submit" class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-emerald-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
            Request Visit
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Handle application form submission
    const applicationForm = document.getElementById('applicationForm');
    if (applicationForm) {
      // Add file input click handlers
      const fileInputs = applicationForm.querySelectorAll('input[type="file"]');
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
      
      // Handle form submission with AJAX
      applicationForm.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        
        // Show confirmation alert
        if (!confirm('Are you sure you want to submit this application?')) {
          return; // If user cancels, do nothing
        }
        
        // Show loading state on submit button
        const submitButton = applicationForm.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.innerHTML;
        submitButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Submitting...';
        submitButton.disabled = true;
        
        // Hide any previous messages
        const successMessage = applicationForm.querySelector('.bg-green-100');
        const errorMessage = applicationForm.querySelector('.bg-red-100');
        const validationErrors = applicationForm.querySelector('ul.list-disc');
        
        if (successMessage) successMessage.classList.add('hidden');
        if (errorMessage) errorMessage.classList.add('hidden');
        if (validationErrors) validationErrors.closest('.bg-red-100').classList.add('hidden');
        
        // Prepare form data
        const formData = new FormData(applicationForm);
        
        // Send AJAX request
        fetch(applicationForm.getAttribute('action'), {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest' // This header is needed for Laravel to recognize AJAX requests
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Show success message
            if (successMessage) {
              successMessage.querySelector('span').textContent = data.message || 'Application submitted successfully!';
              successMessage.classList.remove('hidden');
            } else {
              // Create and show a success message if one doesn't exist
              const successAlert = document.createElement('div');
              successAlert.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4';
              successAlert.role = 'alert';
              successAlert.innerHTML = `
                <strong class="font-bold">Success! </strong>
                <span class="block sm:inline">${data.message || 'Application submitted successfully!'}</span>
              `;
              applicationForm.insertBefore(successAlert, applicationForm.firstChild);
              // Remove the alert after 3 seconds
              setTimeout(() => {
                if (successAlert.parentNode) {
                  successAlert.parentNode.removeChild(successAlert);
                }
              }, 3000);
            }
            
            // Reset form
            applicationForm.reset();
            
            // Reset file input UI
            const fileContainers = applicationForm.querySelectorAll('.border-dashed');
            fileContainers.forEach(container => {
              const icon = container.querySelector('i');
              const textElements = container.querySelectorAll('p');
              if (icon && textElements.length >= 2) {
                icon.className = 'fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2';
                textElements[0].innerHTML = 'Drag & drop your file here or <span class="text-blue-500">browse files</span>';
                textElements[1].textContent = 'JPG, PNG, or PDF (Max 5MB)';
              }
            });
            
            // Close modal after successful submission with a delay to show success message
            setTimeout(() => {
              document.getElementById('applicationModal').classList.add('hidden');
            }, 3000);
          } else {
            // Show error message
            if (errorMessage) {
              errorMessage.querySelector('span').textContent = data.message || 'There was an error submitting your application. Please try again.';
              errorMessage.classList.remove('hidden');
            } else {
              // Create and show an error message if one doesn't exist
              const errorAlert = document.createElement('div');
              errorAlert.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4';
              errorAlert.role = 'alert';
              errorAlert.innerHTML = `
                <strong class="font-bold">Error! </strong>
                <span class="block sm:inline">${data.message || 'There was an error submitting your application. Please try again.'}</span>
              `;
              applicationForm.insertBefore(errorAlert, applicationForm.firstChild);
              // Remove the alert after 3 seconds
              setTimeout(() => {
                if (errorAlert.parentNode) {
                  errorAlert.parentNode.removeChild(errorAlert);
                }
              }, 3000);
            }
            
            // Show validation errors if present
            if (data.errors) {
              const errorList = validationErrors ? validationErrors : document.createElement('ul');
              errorList.className = 'list-disc list-inside mt-2';
              errorList.innerHTML = '';
              
              Object.keys(data.errors).forEach(field => {
                data.errors[field].forEach(error => {
                  const li = document.createElement('li');
                  li.textContent = error;
                  errorList.appendChild(li);
                });
              });
              
              if (!validationErrors) {
                const errorContainer = document.createElement('div');
                errorContainer.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4';
                errorContainer.role = 'alert';
                errorContainer.innerHTML = `
                  <strong class="font-bold">Whoops! </strong>
                  <span class="block sm:inline">Please correct the errors below.</span>
                `;
                errorContainer.appendChild(errorList);
                applicationForm.insertBefore(errorContainer, applicationForm.firstChild);
              } else {
                validationErrors.innerHTML = errorList.innerHTML;
                validationErrors.closest('.bg-red-100').classList.remove('hidden');
              }
            }
          }
        })
        .catch(error => {
          console.error('Error:', error);
          // Show error message
          if (errorMessage) {
            errorMessage.querySelector('span').textContent = 'There was an error submitting your application. Please try again.';
            errorMessage.classList.remove('hidden');
          } else {
            // Create and show an error message if one doesn't exist
            const errorAlert = document.createElement('div');
            errorAlert.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4';
            errorAlert.role = 'alert';
            errorAlert.innerHTML = `
              <strong class="font-bold">Error! </strong>
              <span class="block sm:inline">There was an error submitting your application. Please try again.</span>
            `;
            applicationForm.insertBefore(errorAlert, applicationForm.firstChild);
            // Remove the alert after 3 seconds
            setTimeout(() => {
              if (errorAlert.parentNode) {
                errorAlert.parentNode.removeChild(errorAlert);
              }
            }, 3000);
          }
        })
        .finally(() => {
          // Restore submit button after a delay to ensure user sees the success message
          setTimeout(() => {
            submitButton.innerHTML = originalButtonText;
            submitButton.disabled = false;
          }, 2000);
        });
      });
    }
    
    // Handle visit form submission
    const visitForm = document.getElementById('visitForm');
    if (visitForm) {
      // Add file input click handlers
      const fileInputs = visitForm.querySelectorAll('input[type="file"]');
      fileInputs.forEach(input => {
        const container = input.closest('.border-dashed');
        if (container) {
          container.addEventListener('click', () => {
            input.click();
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
      
      // Handle form submission with AJAX
      visitForm.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        
        // Show confirmation alert
        if (!confirm('Are you sure you want to submit this visit request?')) {
          return; // If user cancels, do nothing
        }
        
        // Show loading state on submit button
        const submitButton = visitForm.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.innerHTML;
        submitButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Submitting...';
        submitButton.disabled = true;
        
        // Hide any previous messages
        const successMessage = visitForm.querySelector('.bg-green-100');
        const errorMessage = visitForm.querySelector('.bg-red-100');
        const validationErrors = visitForm.querySelector('ul.list-disc');
        
        if (successMessage) successMessage.classList.add('hidden');
        if (errorMessage) errorMessage.classList.add('hidden');
        if (validationErrors) validationErrors.closest('.bg-red-100').classList.add('hidden');
        
        // Prepare form data
        const formData = new FormData(visitForm);
        
        // Send AJAX request
        fetch(visitForm.getAttribute('action'), {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest' // This header is needed for Laravel to recognize AJAX requests
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Show success message
            if (successMessage) {
              successMessage.querySelector('span').textContent = data.message;
              successMessage.classList.remove('hidden');
            } else {
              // Create and show a success message if one doesn't exist
              const successAlert = document.createElement('div');
              successAlert.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4';
              successAlert.role = 'alert';
              successAlert.innerHTML = `
                <strong class="font-bold">Success! </strong>
                <span class="block sm:inline">${data.message || 'Visit request submitted successfully!'}</span>
              `;
              visitForm.insertBefore(successAlert, visitForm.firstChild);
              // Remove the alert after 3 seconds
              setTimeout(() => {
                if (successAlert.parentNode) {
                  successAlert.parentNode.removeChild(successAlert);
                }
              }, 3000);
            }
            
            // Reset form
            visitForm.reset();
            
            // Reset file input UI
            const fileContainers = visitForm.querySelectorAll('.border-dashed');
            fileContainers.forEach(container => {
              const icon = container.querySelector('i');
              const textElements = container.querySelectorAll('p');
              if (icon && textElements.length >= 2) {
                icon.className = 'fas fa-id-card text-3xl text-gray-400 mb-2';
                textElements[0].innerHTML = 'Drag & drop your ID here or <span class="text-green-500">browse files</span>';
                textElements[1].textContent = 'JPG, PNG, or PDF (Max 5MB)';
              }
            });
            
            // Hide "Others" purpose field if visible
            const otherPurposeContainer = document.getElementById('other_purpose_container');
            if (otherPurposeContainer) {
              otherPurposeContainer.classList.add('hidden');
            }
            
            // Close modal after successful submission
            setTimeout(() => {
              document.getElementById('visitModal').classList.add('hidden');
            }, 3000);
          } else {
            // Show error message
            if (errorMessage) {
              errorMessage.querySelector('span').textContent = data.message;
              errorMessage.classList.remove('hidden');
            } else {
              // Create and show an error message if one doesn't exist
              const errorAlert = document.createElement('div');
              errorAlert.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4';
              errorAlert.role = 'alert';
              errorAlert.innerHTML = `
                <strong class="font-bold">Error! </strong>
                <span class="block sm:inline">${data.message || 'There was an error submitting your visit request. Please try again.'}</span>
              `;
              visitForm.insertBefore(errorAlert, visitForm.firstChild);
              // Remove the alert after 3 seconds
              setTimeout(() => {
                if (errorAlert.parentNode) {
                  errorAlert.parentNode.removeChild(errorAlert);
                }
              }, 3000);
            }
            
            // Show validation errors if present
            if (data.errors) {
              const errorList = validationErrors ? validationErrors : document.createElement('ul');
              errorList.className = 'list-disc list-inside mt-2';
              errorList.innerHTML = '';
              
              Object.keys(data.errors).forEach(field => {
                data.errors[field].forEach(error => {
                  const li = document.createElement('li');
                  li.textContent = error;
                  errorList.appendChild(li);
                });
              });
              
              if (!validationErrors) {
                const errorContainer = document.createElement('div');
                errorContainer.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4';
                errorContainer.role = 'alert';
                errorContainer.innerHTML = `
                  <strong class="font-bold">Whoops! </strong>
                  <span class="block sm:inline">Please correct the errors below.</span>
                `;
                errorContainer.appendChild(errorList);
                visitForm.insertBefore(errorContainer, visitForm.firstChild);
              } else {
                validationErrors.innerHTML = errorList.innerHTML;
                validationErrors.closest('.bg-red-100').classList.remove('hidden');
              }
            }
          }
        })
        .catch(error => {
          console.error('Error:', error);
          // Show error message
          if (errorMessage) {
            errorMessage.querySelector('span').textContent = 'There was an error submitting your visit request. Please try again.';
            errorMessage.classList.remove('hidden');
          } else {
            // Create and show an error message if one doesn't exist
            const errorAlert = document.createElement('div');
            errorAlert.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4';
            errorAlert.role = 'alert';
            errorAlert.innerHTML = `
              <strong class="font-bold">Error! </strong>
              <span class="block sm:inline">There was an error submitting your visit request. Please try again.</span>
            `;
            visitForm.insertBefore(errorAlert, visitForm.firstChild);
            // Remove the alert after 3 seconds
            setTimeout(() => {
              if (errorAlert.parentNode) {
                errorAlert.parentNode.removeChild(errorAlert);
              }
            }, 3000);
          }
        })
        .finally(() => {
          // Restore submit button
          setTimeout(() => {
            submitButton.innerHTML = originalButtonText;
            submitButton.disabled = false;
          }, 1000);
        });
      });
    }
    
    // Handle purpose of visit selection
    const purposeOthersRadio = document.getElementById('purpose_others');
    const otherPurposeContainer = document.getElementById('other_purpose_container');
    
    if (purposeOthersRadio && otherPurposeContainer) {
      purposeOthersRadio.addEventListener('change', function() {
        if (this.checked) {
          otherPurposeContainer.classList.remove('hidden');
        }
      });
      
      // Hide the "Others" text field if another option is selected
      const otherPurposeRadios = document.querySelectorAll('input[name="purpose_of_visit"]:not(#purpose_others)');
      otherPurposeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
          if (this.checked) {
            otherPurposeContainer.classList.add('hidden');
          }
        });
      });
    }
    
    // Image gallery elements
    const gallery = document.getElementById('bookingImageGallery');
    const mainImage = document.getElementById('mainImage');
    const mainImageContainer = document.getElementById('mainImageContainer');
    const noImagesPlaceholder = document.getElementById('noImagesPlaceholder');
    const prevImageBtn = document.getElementById('prevImageBtn');
    const nextImageBtn = document.getElementById('nextImageBtn');
    const imageCounter = document.getElementById('imageCounter');
    const currentImageIndex = document.getElementById('currentImageIndex');
    const totalImages = document.getElementById('totalImages');
    const thumbnailStrip = document.getElementById('thumbnailStrip');
    const assetPath = gallery.getAttribute('data-asset-path');
      
      // Get property images from PHP
      const propertyImages = <?php echo json_encode($property->images ?? []); ?>;
      let currentImageIdx = 0;

      // Initialize image gallery
      function initImageGallery(images) {
        if (!Array.isArray(images) || images.length === 0) {
          // Show no images placeholder
          mainImageContainer.classList.add('hidden');
          noImagesPlaceholder.classList.remove('hidden');
          return;
        }
        
        // Show main image container
        mainImageContainer.classList.remove('hidden');
        noImagesPlaceholder.classList.add('hidden');
        
        // Update total images count
        totalImages.textContent = images.length;
        
        // Show/hide navigation elements based on image count
        if (images.length > 1) {
          prevImageBtn.classList.remove('opacity-0', 'pointer-events-none');
          nextImageBtn.classList.remove('opacity-0', 'pointer-events-none');
          imageCounter.classList.remove('opacity-0');
          thumbnailStrip.classList.remove('opacity-0', 'pointer-events-none');
          
          // Create thumbnails
          createThumbnails(images);
        } else {
          prevImageBtn.classList.add('opacity-0', 'pointer-events-none');
          nextImageBtn.classList.add('opacity-0', 'pointer-events-none');
          imageCounter.classList.add('opacity-0');
          thumbnailStrip.classList.add('opacity-0', 'pointer-events-none');
        }
        
        // Display first image
        displayImage(0, images);
      }
      
      // Display specific image
      function displayImage(index, images) {
        if (index < 0 || index >= images.length) return;
        
        currentImageIdx = index;
        currentImageIndex.textContent = index + 1;
        
        const imagePath = images[index];
        // Handle image path construction
        let imageUrl;
        
        if (typeof imagePath === 'string') {
          // If it's already a full URL, use as is
          if (imagePath.startsWith('http')) {
            imageUrl = imagePath;
          }
          // If it has 'storage/landlord_properties/' prefix, construct URL correctly
          else if (imagePath.startsWith('storage/landlord_properties/')) {
            imageUrl = assetPath + imagePath;
          }
          // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
          else if (imagePath.startsWith('uploads/')) {
            imageUrl = assetPath + imagePath;
          }
          // If it doesn't have either prefix, assume it's in the new location
          else {
            imageUrl = assetPath + 'storage/landlord_properties/' + imagePath;
          }
        } else {
          // Handle object format with same logic
          if (imagePath && typeof imagePath === 'object') {
            // If it has 'storage/landlord_properties/' prefix, construct URL correctly
            if (imagePath.path && imagePath.path.startsWith('storage/landlord_properties/')) {
              imageUrl = assetPath + imagePath.path;
            }
            // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
            else if (imagePath.path && imagePath.path.startsWith('uploads/')) {
              imageUrl = assetPath + imagePath.path;
            }
            // If it doesn't have either prefix, assume it's in the new location
            else if (imagePath.path) {
              imageUrl = assetPath + 'storage/landlord_properties/' + imagePath.path;
            }
            // Fallback to url property if path doesn't exist
            else {
              imageUrl = imagePath.url || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==';
            }
          } else {
            // Complete fallback
            imageUrl = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==';
          }
        }
          
        mainImage.src = imageUrl;
        
        // Update thumbnail selection
        updateThumbnailSelection(index);
      }
      
      // Create thumbnail strip
      function createThumbnails(images) {
        const thumbnailContainer = thumbnailStrip.querySelector('.flex');
        thumbnailContainer.innerHTML = '';
        
        images.forEach((image, index) => {
          // Handle image path construction for thumbnails
          let imageUrl;
          
          if (typeof image === 'string') {
            // If it's already a full URL, use as is
            if (image.startsWith('http')) {
              imageUrl = image;
            }
            // If it has 'storage/landlord_properties/' prefix, construct URL correctly
            else if (image.startsWith('storage/landlord_properties/')) {
              imageUrl = assetPath + image;
            }
            // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
            else if (image.startsWith('uploads/')) {
              imageUrl = assetPath + image;
            }
            // If it doesn't have either prefix, assume it's in the new location
            else {
              imageUrl = assetPath + 'storage/landlord_properties/' + image;
            }
          } else {
            // Handle object format with same logic
            if (image && typeof image === 'object') {
              // If it has 'storage/landlord_properties/' prefix, construct URL correctly
              if (image.path && image.path.startsWith('storage/landlord_properties/')) {
                imageUrl = assetPath + image.path;
              }
              // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
              else if (image.path && image.path.startsWith('uploads/')) {
                imageUrl = assetPath + image.path;
              }
              // If it doesn't have either prefix, assume it's in the new location
              else if (image.path) {
                imageUrl = assetPath + 'storage/landlord_properties/' + image.path;
              }
              // Fallback to url property if path doesn't exist
              else {
                imageUrl = image.url || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==';
              }
            } else {
              // Complete fallback
              imageUrl = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==';
            }
          }
            
          const thumbnail = document.createElement('div');
          thumbnail.className = 'flex-shrink-0 w-16 h-12 rounded-lg overflow-hidden cursor-pointer border-2 border-transparent hover:border-white transition-all duration-300 thumbnail';
          thumbnail.dataset.index = index;
          
          thumbnail.innerHTML = `
            <img src="${imageUrl}" alt="Thumbnail ${index + 1}" class="w-full h-full object-cover">
          `;
          
          thumbnail.addEventListener('click', () => {
            displayImage(index, images);
          });
          
          thumbnailContainer.appendChild(thumbnail);
        });
      }
      
      // Update thumbnail selection
      function updateThumbnailSelection(activeIndex) {
        const thumbnails = thumbnailStrip.querySelectorAll('.thumbnail');
        thumbnails.forEach((thumb, index) => {
          if (index === activeIndex) {
            thumb.classList.add('border-white', 'scale-110');
            thumb.classList.remove('border-transparent');
          } else {
            thumb.classList.remove('border-white', 'scale-110');
            thumb.classList.add('border-transparent');
          }
        });
      }
      
      // Navigation functions
      function showPreviousImage() {
        const newIndex = currentImageIdx > 0 ? currentImageIdx - 1 : propertyImages.length - 1;
        displayImage(newIndex, propertyImages);
      }
      
      function showNextImage() {
        const newIndex = currentImageIdx < propertyImages.length - 1 ? currentImageIdx + 1 : 0;
        displayImage(newIndex, propertyImages);
      }
      
      // Event listeners for navigation
      prevImageBtn.addEventListener('click', showPreviousImage);
      nextImageBtn.addEventListener('click', showNextImage);
      
      // Keyboard navigation
      document.addEventListener('keydown', (e) => {
        if (propertyImages.length > 1) {
          if (e.key === 'ArrowLeft') {
            e.preventDefault();
            showPreviousImage();
          } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            showNextImage();
          }
        }
      });
      
      // Initialize the gallery
      initImageGallery(propertyImages);
      
      // Initialize property map
      function initPropertyMap() {
        // Get property data from PHP
        const propertyData = {
          latitude: parseFloat("{{ $property->latitude ?? 0 }}"),
          longitude: parseFloat("{{ $property->longitude ?? 0 }}"),
          apartment: "{{ $property->apartment }}",
          location: "{{ $property->location }}",
          price: parseFloat("{{ $property->price }}")
        };
        
        // Check if latitude and longitude are available
        if (propertyData.latitude && propertyData.longitude) {
          // Create map centered on property location
          const propertyMap = L.map('propertyMap').setView([propertyData.latitude, propertyData.longitude], 15);
          
          // Add OpenStreetMap tiles
          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
          }).addTo(propertyMap);
          
          // Add marker for property location
          const marker = L.marker([propertyData.latitude, propertyData.longitude]).addTo(propertyMap);
          
          // Format price based on rental type
          let priceDisplay;
          if ("{{ $property->rental_type }}" === "Daily rentals") {
            const dailyRate = (propertyData.price / 30).toFixed(2);
            priceDisplay = "₱" + dailyRate + "/night";
          } else {
            priceDisplay = "₱" + propertyData.price.toFixed(2) + "/mo";
          }
          
          marker.bindPopup(
            "<b>" + propertyData.apartment + "</b><br>" +
            propertyData.location + "<br>" +
            priceDisplay
          ).openPopup();
        }
      }
      
      // Initialize the map
      initPropertyMap();
      
      // Handle inquiry form submission
      const inquiryForm = document.getElementById('inquiryForm');
      const submitButton = document.getElementById('submitInquiry');
      const successMessage = document.getElementById('inquirySuccess');
      const errorMessage = document.getElementById('inquiryError');
      
      if (inquiryForm) {
        inquiryForm.addEventListener('submit', function(e) {
          e.preventDefault();
          
          // Debug: Log form data
          console.log('Inquiry form submitted');
          
          // Get form data
          const formData = new FormData(inquiryForm);
          
          // Debug: Log form data entries
          for (let [key, value] of formData.entries()) {
            console.log(key, value);
          }
          
          // Disable submit button and show loading state
          submitButton.disabled = true;
          submitButton.textContent = 'Sending...';
          
          // Hide any previous messages
          successMessage.classList.add('hidden');
          errorMessage.classList.add('hidden');
          
          // Send AJAX request
          fetch('{{ route("client.inquiry.submit") }}', {
            method: 'POST',
            body: formData,
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
          })
          .then(response => {
            console.log('Response status:', response.status);
            return response.json();
          })
          .then(data => {
            console.log('Response data:', data);
            if (data.success) {
              // Show success message
              successMessage.classList.remove('hidden');
              // Reset form
              inquiryForm.reset();
            } else {
              // Show error message
              errorMessage.textContent = data.message || 'There was an error sending your inquiry. Please try again.';
              errorMessage.classList.remove('hidden');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            // Show error message
            errorMessage.textContent = 'There was an error sending your inquiry. Please try again.';
            errorMessage.classList.remove('hidden');
          })
          .finally(() => {
            // Re-enable submit button
            submitButton.disabled = false;
            submitButton.textContent = 'Submit';
          });
        });
      }
      
      // Success modal elements
      const successModal = document.getElementById('successModal');
      const successInquiryReference = document.getElementById('success_inquiry_reference');
      
      // Success modal close button
      const closeSuccessModal = document.getElementById('closeSuccessModal');
      if (closeSuccessModal) {
        closeSuccessModal.addEventListener('click', function() {
          successModal.classList.add('hidden');
          // Redirect to inquiry history
          window.location.href = '{{ route("client.inquiry") }}';
        });
      }
      
      // Close success modal when clicking outside
      if (successModal) {
        successModal.addEventListener('click', function(e) {
          if (e.target === successModal) {
            successModal.classList.add('hidden');
            // Redirect to inquiry history
            window.location.href = '{{ route("client.inquiry") }}';
          }
        });
      }
      
      // Show inquiry success message
      function showInquirySuccess(message) {
        const successMessage = document.getElementById('inquirySuccessMessage');
        if (successMessage) {
          successMessage.textContent = message;
          successMessage.classList.remove('hidden');
        }
      }
      
      // Show inquiry error message
      function showInquiryError(message) {
        const errorMessage = document.getElementById('inquiryErrorMessage');
        if (errorMessage) {
          errorMessage.textContent = message;
          errorMessage.classList.remove('hidden');
        }
      }
    });
  </script>

</body>
</html> 