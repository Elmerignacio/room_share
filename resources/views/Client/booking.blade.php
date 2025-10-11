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
        <span class="text-green-600 font-medium">✔ Available for Booking</span>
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
      <div class="bg-white p-4 rounded shadow">
        <h2 class="text-lg font-semibold mb-3">Property Location</h2>
        <div id="propertyMap" class="w-full h-80 rounded-lg"></div>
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
        <!-- Book Now Button -->
        <div class="mt-4">
          <button id="bookNowBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
            Book Now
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
          <img src="{{ $property->avatar ? asset($property->avatar) : 'https://via.placeholder.com/100' }}" 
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

  <!-- Booking Modal -->
  <div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-2xl mx-4 shadow-2xl my-auto">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Book This Apartment</h3>
        <button id="closeModal" class="text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-full p-2 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <form id="bookingForm">
        @csrf
        <input type="hidden" name="property_id" value="{{ $property->property_id }}">
        
        <div class="mb-6">
          <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
            <div class="flex-shrink-0">
              <div class="bg-blue-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
              </div>
            </div>
            <div class="flex-1">
              <p class="font-bold text-gray-800 text-base">{{ $property->apartment }}</p>
              <p class="text-sm text-gray-600">{{ $property->location }}</p>
              <p class="text-lg font-bold text-blue-600 mt-1">
                @if(isset($property->rental_type) && $property->rental_type === 'Daily rentals')
                  ₱{{ number_format($property->price / 30, 2) }}/night
                @else
                  ₱{{ number_format($property->price, 2) }}/month
                @endif
              </p>
            </div>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="move_in_date">
              Move-in Date
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
              </div>
              <input type="date" id="move_in_date" name="move_in_date" class="w-full pl-10 pr-3 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
            </div>
          </div>
          
          <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="duration">
              @if(isset($property->rental_type) && $property->rental_type === 'Daily rentals')
                Duration (Nights)
              @else
                Duration (Months)
              @endif
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <select id="duration" name="duration" class="w-full pl-10 pr-8 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none" required>
                @if($property->rental_type === 'Daily rentals')
                  @for ($i = 1; $i <= 365; $i++)
                    <option value="{{ $i }}" {{ $i == 1 ? 'selected' : '' }}>{{ $i }} Night{{ $i > 1 ? 's' : '' }}</option>
                  @endfor
                @else
                  @for ($i = 1; $i <= 24; $i++)
                    <option value="{{ $i }}" {{ $i == 1 ? 'selected' : '' }}>{{ $i }} Month{{ $i > 1 ? 's' : '' }}</option>
                  @endfor
                @endif
              </select>
              <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </div>
            </div>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="number_of_guests">
              Number of Guests
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </div>
              <input type="number" id="number_of_guests" name="number_of_guests" min="1" max="20" class="w-full pl-10 pr-3 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="1" required>
            </div>
          </div>
          
          <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="contact_number">
              Contact Number
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
              </div>
              <input type="tel" id="contact_number" name="contact_number" class="w-full pl-10 pr-3 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Contact number" value="{{ $user['contact_number'] ?? '' }}" required>
            </div>
          </div>
        </div>
        
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="special_requirements">
            Special Requirements (Optional)
          </label>
          <textarea id="special_requirements" name="special_requirements" class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="3" placeholder="Any special requests..."></textarea>
        </div>
        
        <div class="mb-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
          <h4 class="font-bold text-gray-800 mb-3 text-lg">Booking Summary</h4>
          <div class="space-y-3">
            <div class="flex justify-between text-sm">
              <span class="text-gray-600">
                @if($property->rental_type === 'Daily rentals')
                  Nightly Rate:
                @else
                  Monthly Rate:
                @endif
              </span>
              <span class="font-medium">
                @if($property->rental_type === 'Daily rentals')
                  ₱{{ number_format($property->price / 30, 2) }}
                @else
                  ₱{{ number_format($property->price, 2) }}
                @endif
              </span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-600">Duration:</span>
              <span class="font-medium" id="duration_display">
                @if($property->rental_type === 'Daily rentals')
                  1 Night
                @else
                  1 Month
                @endif
              </span>
            </div>
            <div class="flex justify-between pt-3 border-t border-gray-200 text-base">
              <span class="text-gray-800 font-bold">Total:</span>
              <span class="text-gray-800 font-bold" id="total_amount">
                @if($property->rental_type === 'Daily rentals')
                  ₱{{ number_format($property->price / 30, 2) }}
                @else
                  ₱{{ number_format($property->price, 2) }}
                @endif
              </span>
            </div>
            <div class="flex justify-between text-base">
              <span class="text-green-600 font-bold">Deposit (20%):</span>
              <span class="text-green-600 font-bold" id="deposit_amount">
                @if($property->rental_type === 'Daily rentals')
                  ₱{{ number_format(($property->price / 30) * 0.2, 2) }}
                @else
                  ₱{{ number_format($property->price * 0.2, 2) }}
                @endif
              </span>
            </div>
          </div>
        </div>
        
        <div class="mb-6">
          <label class="flex items-start">
            <input type="checkbox" class="form-checkbox mt-1 h-5 w-5 text-blue-600 rounded focus:ring-blue-500" required>
            <span class="ml-3 text-gray-700 text-sm">I agree to the <a href="#" class="text-blue-600 hover:underline font-medium">Terms</a> and <a href="#" class="text-blue-600 hover:underline font-medium">Privacy Policy</a></span>
          </label>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3">
          <button id="cancelBooking" type="button" class="flex-1 px-4 py-3 text-sm border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
            Cancel
          </button>
          <button id="confirmBooking" type="submit" class="flex-1 px-4 py-3 text-sm bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 font-medium transition-all shadow-md hover:shadow-lg">
            Proceed to Payment
          </button>
        </div>
      </form>
    </div>
  </div>
  <!-- Payment Modal -->
  <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-2xl mx-4 shadow-2xl my-auto">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Secure Payment</h3>
        <button id="closePaymentModal" class="text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-full p-2 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div class="mb-6">
        <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
          <div class="flex-shrink-0">
            <div class="bg-green-100 p-3 rounded-lg">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
          <div class="flex-1">
            <p class="font-bold text-gray-800 text-base" id="payment_property_name"></p>
            <p class="text-sm text-gray-600" id="payment_property_location"></p>
            <div class="flex justify-between mt-2">
              <p class="text-sm font-medium text-gray-800">Total: <span id="payment_total_amount" class="font-bold"></span></p>
              <p class="text-sm font-bold text-green-600">Deposit: <span id="payment_deposit_amount"></span></p>
            </div>
          </div>
        </div>
      </div>
      
      <form id="paymentForm">
        @csrf
        <input type="hidden" name="booking_id" id="booking_id">
        <input type="hidden" name="payment_amount" id="payment_amount">
        
        <div class="mb-6">
          <label class="block text-gray-700 text-sm font-bold mb-3">
            Select Payment Method
          </label>
          <div class="grid grid-cols-2 gap-3">
            <label class="payment-method flex flex-col items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all group">
              <input type="radio" name="payment_method" value="gcash" class="form-radio hidden" required checked>
              <div class="mb-2 text-2xl">
                <i class="fas fa-mobile-alt text-blue-500"></i>
              </div>
              <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600">GCash</span>
            </label>
          </div>
        </div>
        
        <!-- GCash Payment Details Section -->
        <div id="gcashPaymentDetails" class="mb-6">
          <div class="bg-blue-50 rounded-xl p-5 border border-blue-100">
            <h4 class="font-bold text-gray-800 mb-4 text-lg">GCash Payment Details</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
              <div class="bg-white p-3 rounded-lg border border-gray-200">
                <p class="text-xs text-gray-500 mb-1">Account Name</p>
                <p class="font-medium text-sm" id="gcash_account_name">{{ $property->gcash_account_name ?? 'N/A' }}</p>
              </div>
              <div class="bg-white p-3 rounded-lg border border-gray-200">
                <p class="text-xs text-gray-500 mb-1">Account Number</p>
                <p class="font-medium text-sm" id="gcash_account_number">{{ $property->gcash_account_number ?? 'N/A' }}</p>
              </div>
            </div>
            
            <div id="qrCodeContainer" class="mb-5 flex flex-col items-center" style="display: none;">
              <p class="text-sm text-gray-700 font-medium mb-3">Scan QR Code to Pay</p>
              <img id="gcash_qr_code" alt="GCash QR Code" class="w-48 h-48 object-contain rounded-xl border-4 border-white p-4 bg-white shadow-lg" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x150?text=QR+Error'">
              <p class="text-xs text-gray-600 mt-2 text-center">Open GCash app > Scan QR</p>
            </div>
            
            <div id="noQrCodeMessage" class="mb-5 flex flex-col items-center py-4" style="display: none;">
              <p class="text-sm text-gray-700 font-medium mb-3">QR Code Not Available</p>
              <div class="w-48 h-48 bg-gray-200 rounded-xl flex items-center justify-center border-2 border-gray-300">
                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
              </div>
            </div>
            
            <div class="mt-4">
              <label class="block text-gray-700 text-sm font-bold mb-2">GCash Reference Number</label>
              <input type="text" id="paymentReference" name="payment_reference" placeholder="Enter GCash reference number" class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
              <p class="mt-2 text-xs text-gray-500">Enter the reference number after completing your GCash payment</p>
            </div>
          </div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3">
          <button id="backToBooking" type="button" class="flex-1 px-4 py-3 text-sm border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
            Back to Booking
          </button>
          <button id="confirmPayment" type="submit" class="flex-1 px-4 py-3 text-sm bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 font-medium transition-all shadow-md hover:shadow-lg">
            Confirm Payment
          </button>
        </div>
      </form>
    </div>
  </div>
  <!-- Success Modal -->
  <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden overflow-y-auto py-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4 shadow-2xl my-auto">
      <div class="text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
          <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h3>
        <p class="text-gray-600 mb-6">Your booking has been confirmed.</p>
        <p id="success_booking_reference" class="text-sm font-medium text-gray-900 mb-6 bg-gray-50 p-3 rounded-lg"></p>
        <div id="paymentInstructions" class="bg-blue-50 rounded-xl p-5 mb-6 border border-blue-100">
          <h4 class="font-bold text-blue-800 mb-3 text-lg">Next Steps</h4>
          <ul class="text-sm text-blue-700 text-left space-y-2">
            <li class="flex items-start">
              <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
              <span>Wait for the property owner to verify your GCash payment</span>
            </li>
            <li class="flex items-start">
              <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
              <span>You will receive a confirmation email shortly</span>
            </li>
            <li class="flex items-start">
              <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
              <span>Check your booking status in your account</span>
            </li>
          </ul>
        </div>
        <button id="closeSuccessModal" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all font-medium shadow-md hover:shadow-lg">
          View My Bookings
        </button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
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
          if (imagePath.startsWith('http')) {
            // Already a full URL
            imageUrl = imagePath;
          } else if (imagePath.startsWith('uploads/')) {
            // Has uploads prefix, use as is with asset path
            imageUrl = assetPath + imagePath;
          } else {
            // No uploads prefix, add it
            imageUrl = assetPath + 'uploads/' + imagePath;
          }
        } else {
          // Handle object format or fallback
          imageUrl = imagePath.url || imagePath.path || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==';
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
            if (image.startsWith('http')) {
              // Already a full URL
              imageUrl = image;
            } else if (image.startsWith('uploads/')) {
              // Has uploads prefix, use as is with asset path
              imageUrl = assetPath + image;
            } else {
              // No uploads prefix, add it
              imageUrl = assetPath + 'uploads/' + image;
            }
          } else {
            // Handle object format or fallback
            imageUrl = image.url || image.path || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==';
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
          
          // Get form data
          const formData = new FormData(inquiryForm);
          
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
          .then(response => response.json())
          .then(data => {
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
      
      // Booking modal elements
      const bookNowBtn = document.getElementById('bookNowBtn');
      const bookingModal = document.getElementById('bookingModal');
      const closeModal = document.getElementById('closeModal');
      const cancelBooking = document.getElementById('cancelBooking');
      const confirmBooking = document.getElementById('confirmBooking');
      
      // Show booking modal
      if (bookNowBtn) {
        bookNowBtn.addEventListener('click', function() {
          // Check if user is logged in
          const isLoggedIn = "{{ (!empty($user) && isset($user['id']) && !empty($user['id'])) ? 'true' : 'false' }}" === 'true';
          
          if (!isLoggedIn) {
            // Redirect to login page if not authenticated
            window.location.href = '{{ route("login") }}';
            return;
          }
          
          bookingModal.classList.remove('hidden');
        });
      }
      
      // Close modal functions
      function closeBookingModal() {
        bookingModal.classList.add('hidden');
      }
      
      if (closeModal) {
        closeModal.addEventListener('click', closeBookingModal);
      }
      
      if (cancelBooking) {
        cancelBooking.addEventListener('click', closeBookingModal);
      }
      
      // Confirm booking
      if (confirmBooking) {
        confirmBooking.addEventListener('click', function() {
          // Here you would typically send a request to your backend
          // For now, we'll just show an alert and close the modal
          alert('Booking confirmed! The property owner will contact you shortly.');
          closeBookingModal();
        });
      }
      
      // Close modals when clicking outside
      bookingModal.addEventListener('click', function(e) {
        if (e.target === bookingModal) {
          closeBookingModal();
        }
      });
      
      // Booking form elements
      const bookingForm = document.getElementById('bookingForm');
      const duration = document.getElementById('duration');
      const durationDisplay = document.getElementById('duration_display');
      const totalAmount = document.getElementById('total_amount');
      const depositAmount = document.getElementById('deposit_amount');
      
      // Payment form elements
      const paymentForm = document.getElementById('paymentForm');
      const paymentModal = document.getElementById('paymentModal');
      const closePaymentModal = document.getElementById('closePaymentModal');
      const backToBooking = document.getElementById('backToBooking');
      const paymentPropertyName = document.getElementById('payment_property_name');
      const paymentPropertyLocation = document.getElementById('payment_property_location');
      const paymentTotalAmount = document.getElementById('payment_total_amount');
      const paymentDepositAmount = document.getElementById('payment_deposit_amount');
      const paymentAmount = document.getElementById('payment_amount');
      
      // Success modal elements
      const successModal = document.getElementById('successModal');
      const successBookingReference = document.getElementById('success_booking_reference');
      
      // Handle payment method selection
      const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
      const gcashPaymentDetails = document.getElementById('gcashPaymentDetails');
      
      // Since only GCash is available, we'll always show its details
      if (gcashPaymentDetails) {
        gcashPaymentDetails.classList.remove('hidden');
      }
      
      // Update booking summary when duration changes
      if (duration) {
        duration.addEventListener('change', function() {
          const durationValue = parseInt(this.value);
          const price = parseFloat("{{ $property->price }}");
          let total, deposit;
          
          // Calculate based on rental type
          if ("{{ $property->rental_type }}" === "Daily rentals") {
            // For daily rentals, calculate based on nightly rate
            const nightlyRate = price / 30;
            total = nightlyRate * durationValue; // nightly rate * number of nights
          } else {
            // For monthly rentals, standard calculation
            total = price * durationValue;
          }
          
          deposit = total * 0.2;
          
          // Update display based on rental type
          if ("{{ $property->rental_type }}" === "Daily rentals") {
            durationDisplay.textContent = durationValue + ' Night' + (durationValue > 1 ? 's' : '');
          } else {
            durationDisplay.textContent = durationValue + ' Month' + (durationValue > 1 ? 's' : '');
          }
          
          totalAmount.textContent = '₱' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
          depositAmount.textContent = '₱' + deposit.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        });
        
        // Trigger the change event initially to set correct values
        duration.dispatchEvent(new Event('change'));
      }
      
      // Handle booking form submission
      if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
          e.preventDefault();
          
          // Check if user is logged in
          const isLoggedIn = "{{ (!empty($user) && isset($user['id']) && !empty($user['id'])) ? 'true' : 'false' }}" === 'true';
          
          if (!isLoggedIn) {
            // Redirect to login page if not authenticated
            window.location.href = '{{ route("login") }}';
            return;
          }
          
          // Get form data
          const formData = new FormData(bookingForm);
          
          // Disable submit button and show loading state
          const submitButton = document.getElementById('confirmBooking');
          const originalText = submitButton.textContent;
          submitButton.disabled = true;
          submitButton.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Processing...';
          
          // Send AJAX request
          fetch('{{ route("client.booking.process") }}', {
            method: 'POST',
            body: formData,
            headers: {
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
              try {
                // Debug: log the entire response data
                console.log('Booking response data:', data);
                
                // Populate payment modal with booking details
                const bookingIdInput = document.getElementById('booking_id');
                // Try multiple ways to access the booking ID
                let bookingId = null;
                
                // Check if booking_data exists and has booking_id
                if (data.booking_data && data.booking_data.booking_id) {
                  bookingId = data.booking_data.booking_id;
                } 
                // Check if booking_data is the booking object itself
                else if (data.booking_data && data.booking_data.id) {
                  bookingId = data.booking_data.id;
                }
                // Check if booking_id is directly in the response
                else if (data.booking_id) {
                  bookingId = data.booking_id;
                }
                
                if (bookingIdInput && bookingId) {
                  bookingIdInput.value = bookingId;
                  console.log('Booking ID set in payment modal:', bookingId);
                } else {
                  console.error('Failed to set booking ID in payment modal', {
                    bookingIdInput: bookingIdInput,
                    bookingData: data.booking_data,
                    bookingId: bookingId,
                    fullResponse: data
                  });
                  // Show an error and prevent proceeding to payment
                  alert('Error: Could not retrieve booking information. Please try booking again.');
                  return;
                }
                
                const propertyNameElement = document.getElementById('payment_property_name');
                if (propertyNameElement && data.property_name) {
                  propertyNameElement.textContent = data.property_name;
                }
                
                const propertyLocationElement = document.getElementById('payment_property_location');
                if (propertyLocationElement && data.property_location) {
                  propertyLocationElement.textContent = data.property_location;
                }
                
                const totalAmountElement = document.getElementById('payment_total_amount');
                if (totalAmountElement && data.total_amount) {
                  totalAmountElement.textContent = '₱' + parseFloat(data.total_amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                
                const depositAmountElement = document.getElementById('payment_deposit_amount');
                if (depositAmountElement && data.deposit_amount) {
                  depositAmountElement.textContent = '₱' + parseFloat(data.deposit_amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                
                // Set payment amount to deposit by default
                const paymentAmountInput = document.getElementById('payment_amount');
                if (paymentAmountInput && data.deposit_amount) {
                  paymentAmountInput.value = data.deposit_amount;
                }
                
                // Update GCash details in payment modal
                if (data.gcash_details) {
                  const accountNameElement = document.getElementById('gcash_account_name');
                  if (accountNameElement) {
                    accountNameElement.textContent = data.gcash_details.account_name || 'N/A';
                  }
                  
                  const accountNumberElement = document.getElementById('gcash_account_number');
                  if (accountNumberElement) {
                    accountNumberElement.textContent = data.gcash_details.account_number || 'N/A';
                  }
                  
                  // Handle QR code display
                  const qrCodeContainer = document.getElementById('qrCodeContainer');
                  const noQrCodeMessage = document.getElementById('noQrCodeMessage');
                  const qrCodeImage = document.getElementById('gcash_qr_code');
                  
                  if (data.gcash_details.qr_code && qrCodeImage) {
                    qrCodeImage.src = data.gcash_details.qr_code;
                    if (qrCodeContainer) qrCodeContainer.style.display = 'flex';
                    if (noQrCodeMessage) noQrCodeMessage.style.display = 'none';
                  } else {
                    if (qrCodeContainer) qrCodeContainer.style.display = 'none';
                    if (noQrCodeMessage) noQrCodeMessage.style.display = 'flex';
                  }
                }
                
                // Hide booking modal and show payment modal
                if (bookingModal) bookingModal.classList.add('hidden');
                if (paymentModal) paymentModal.classList.remove('hidden');
              } catch (e) {
                console.error('Error populating payment modal:', e);
                alert('Booking created successfully! Please proceed to payment.');
                // Try to redirect to payment or bookings page
                if (data.redirect_url) {
                  window.location.href = data.redirect_url;
                }
              }
            } else {
              alert(data.message || 'An error occurred. Please try again.');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
          })
          .finally(() => {
            // Re-enable submit button
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
          });
        });
      }
      
      // Handle payment form submission
      if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
          e.preventDefault();
          
          // Check if user is logged in
          const isLoggedIn = "{{ (!empty($user) && isset($user['id']) && !empty($user['id'])) ? 'true' : 'false' }}" === 'true';
          
          if (!isLoggedIn) {
            // Redirect to login page if not authenticated
            window.location.href = '{{ route("login") }}';
            return;
          }
          
          // Get form data
          const formData = new FormData(paymentForm);
          
          // Log form data for debugging
          console.log('Form data being sent:');
          for (let [key, value] of formData.entries()) {
            console.log(key, value);
          }
          
          // Add the reference number (required for GCash)
          const paymentReference = document.getElementById('paymentReference').value;
          if (!paymentReference.trim()) {
            alert('Please enter the GCash reference number.');
            return;
          }
          // Note: We don't need to append payment_reference here since it's already in the form
          // The input field with name="payment_reference" is already included in formData
          
          // Ensure booking_id is included
          const bookingIdInput = document.getElementById('booking_id');
          console.log('Booking ID input element:', bookingIdInput);
          console.log('Booking ID input value:', bookingIdInput ? bookingIdInput.value : 'N/A');
          
          if (bookingIdInput && bookingIdInput.value) {
            // Already included in formData, but let's make sure it's properly set
            formData.set('booking_id', bookingIdInput.value);
            console.log('Booking ID set to:', bookingIdInput.value);
          } else {
            console.error('Booking ID is missing or empty');
            alert('Booking ID is missing. Please try again.');
            return;
          }
          
          // Disable submit button and show loading state
          const submitButton = document.getElementById('confirmPayment');
          const originalText = submitButton.textContent;
          submitButton.disabled = true;
          submitButton.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Processing Payment...';
          
          // Send AJAX request
          fetch('{{ route("client.booking.payment") }}', {
            method: 'POST',
            body: formData,
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
          })
          .then(response => {
            // Check if response is ok
            if (!response.ok) {
              // If it's a validation error (422), try to get the error details
              if (response.status === 422) {
                return response.json().then(errorData => {
                  throw new Error(`Validation Error: ${errorData.message || 'Invalid data provided'}`);
                });
              }
              throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
          })
          .then(data => {
            if (data.success) {
              try {
                // Show success modal
                const successRefElement = document.getElementById('success_booking_reference');
                if (successRefElement) {
                  successRefElement.textContent = 'Booking Reference: ' + (data.booking_reference || 'N/A');
                }
                
                // Hide payment modal and show success modal
                if (paymentModal) {
                  paymentModal.classList.add('hidden');
                }
                
                if (successModal) {
                  successModal.classList.remove('hidden');
                } else {
                  console.error('Success modal not found');
                  // Fallback: redirect to bookings page
                  window.location.href = data.redirect_url || '{{ route("client.bookings") }}';
                }
                
                // Show GCash payment instructions
                const paymentInstructions = document.getElementById('paymentInstructions');
                if (paymentInstructions) {
                  paymentInstructions.classList.remove('hidden');
                }
              } catch (e) {
                console.error('Error showing success modal:', e);
                alert('Payment successful! Redirecting to your bookings...');
                window.location.href = data.redirect_url || '{{ route("client.bookings") }}';
              }
            } else {
              alert(data.message || 'Payment failed. Please try again.');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('An error occurred during payment processing: ' + error.message);
          })
          .finally(() => {
            // Re-enable submit button
            submitButton.disabled = false;
            submitButton.textContent = originalText;
          });

        });
      }
      
      // Close payment modal
      if (closePaymentModal) {
        closePaymentModal.addEventListener('click', function() {
          paymentModal.classList.add('hidden');
        });
      }
      
      // Back to booking from payment
      if (backToBooking) {
        backToBooking.addEventListener('click', function() {
          paymentModal.classList.add('hidden');
          bookingModal.classList.remove('hidden');
        });
      }
      
      // Close modals when clicking outside
      bookingModal.addEventListener('click', function(e) {
        if (e.target === bookingModal) {
          closeBookingModal();
        }
      });
      
      paymentModal.addEventListener('click', function(e) {
        if (e.target === paymentModal) {
          paymentModal.classList.add('hidden');
        }
      });
      
      // Success modal close button
      const closeSuccessModal = document.getElementById('closeSuccessModal');
      if (closeSuccessModal) {
        closeSuccessModal.addEventListener('click', function() {
          successModal.classList.add('hidden');
          // Redirect to booking history
          window.location.href = '{{ route("client.bookings") }}';
        });
      }
      
      // Close success modal when clicking outside
      if (successModal) {
        successModal.addEventListener('click', function(e) {
          if (e.target === successModal) {
            successModal.classList.add('hidden');
            // Redirect to booking history
            window.location.href = '{{ route("client.bookings") }}';
          }
        });
      }
      
      // Show payment success message
      function showPaymentSuccess(message) {
        const successMessage = document.getElementById('paymentSuccessMessage');
        if (successMessage) {
          successMessage.textContent = message;
          successMessage.classList.remove('hidden');
        }
      }
      
      // Show payment error message
      function showPaymentError(message) {
        const errorMessage = document.getElementById('paymentErrorMessage');
        if (errorMessage) {
          errorMessage.textContent = message;
          errorMessage.classList.remove('hidden');
        }
      }
    });
  </script>

</body>
</html>