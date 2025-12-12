<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RentPad Clone</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans bg-white">

  <x-Client.header :user="$user"/>

  <!-- Hero Section -->
  <section class="relative w-full bg-cover bg-center h-[400px] flex items-center justify-center"
    style="background-image: url('https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1470&q=80');">
    <div class="absolute inset-0 bg-black/30"></div>
    <div class="relative text-center text-white max-w-2xl px-4">
      <h1 class="text-3xl md:text-4xl font-bold mb-2">Find your next home that suits you</h1>
      <p class="mb-6">Easy to use. Convenient. All in one place.</p>

      <!-- Search Box -->
      <div class="bg-white rounded-lg shadow-md p-3 flex flex-col md:flex-row items-center space-y-2 md:space-y-0 md:space-x-2">
        <form method="GET" action="{{ route('client.findingapartment') }}" class="w-full flex flex-col md:flex-row items-center space-y-2 md:space-y-0 md:space-x-2">
          <select name="location" class="w-full md:w-1/2 border px-3 py-2 rounded focus:outline-none text-black">
            <option value="ALL PART OF GINGOOG CITY">ALL PART OF GINGOOG CITY</option>
            @foreach($locations as $location)
              <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                {{ $location }}
              </option>
            @endforeach
          </select>
          <select name="rental_type" class="w-full md:w-1/2 border px-3 py-2 rounded focus:outline-none text-black">
            <option value="ALL RENTAL TYPE">ALL RENTAL TYPE</option>
            @foreach($rentalTypes as $rentalType)
              <option value="{{ $rentalType }}" {{ request('rental_type') == $rentalType ? 'selected' : '' }}>
                {{ $rentalType }}
              </option>
            @endforeach
          </select>
          <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">Search</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Explore Neighborhoods -->
  <section class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-2xl font-bold mb-2">Explore our neighborhoods</h2>
    <p class="text-gray-600 mb-6">
      @if(request('location') || request('rental_type'))
        Showing {{ $properties->count() }} properties 
        @if(request('location'))
          in <span class="text-black">{{ request('location') }}</span>
        @endif
        @if(request('rental_type'))
          for <span class="text-black">{{ request('rental_type') }}</span>
        @endif
      @else
        Browse our list of condos, apartments, houses and rooms for rent from these locations:
      @endif
    </p>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @forelse($properties as $property)
        <!-- Property Card -->
        <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition-shadow cursor-pointer property-card" 
             onclick="window.location.href='{{ route('client.findingapartment', ['location' => $property->location, 'rental_type' => 'ALL RENTAL TYPE']) }}'">
          @if($property->images && count(json_decode($property->images, true)) > 0)
            @php
              $images = json_decode($property->images, true);
              // Handle escaped slashes in image paths
              if (is_array($images)) {
                  $images = array_map(function($img) {
                      return is_string($img) ? str_replace('\\/', '/', $img) : $img;
                  }, $images);
              }
              $firstImage = $images[0];
            @endphp
            <img src="{{ asset($firstImage) }}"
                 alt="{{ $property->apartment }}" class="w-full h-48 object-cover">
          @else
            <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80"
                 alt="{{ $property->apartment }}" class="w-full h-48 object-cover">
          @endif
          <div class="p-4">
            <h3 class="font-semibold text-gray-800">
              {{ $property->apartment }} — <span class="text-blue-600">{{ $property->location }}</span>
            </h3>
            <!-- Add a link to finding apartment page with filters -->
            <a href="{{ route('client.findingapartment', ['location' => $property->location, 'rental_type' => 'ALL RENTAL TYPE']) }}" 
               class="mt-2 inline-block text-green-600 hover:text-green-800 text-sm">
              View Properties in {{ $property->location }}
            </a>
          </div>
        </div>
      @empty
        @if(request('location') || request('rental_type'))
          <div class="col-span-3 text-center py-12">
            <div class="text-gray-500">
              <svg class="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <h3 class="text-lg font-medium text-gray-900 mb-2">No properties found</h3>
              <p class="text-gray-500">Try adjusting your search criteria or browse all available properties.</p>
              <a href="/" class="mt-4 inline-block bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">View All Properties</a>
            </div>
          </div>
        @else
          <!-- Default content when no search is performed -->
          <div class="bg-white shadow rounded-lg overflow-hidden">
            <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80"
                 alt="Sample Property" class="w-full h-48 object-cover">
            <div class="p-4">
              <h3 class="font-semibold text-gray-800">Sample Property — <span class="text-blue-600">Sample Location</span></h3>
              <p class="text-sm text-gray-600 mt-2">Use the search above to find properties</p>
              <!-- Add a link to finding apartment page -->
              <a href="{{ route('client.findingapartment') }}" 
                 class="mt-2 inline-block text-green-600 hover:text-green-800 text-sm">
                Browse All Properties
              </a>
            </div>
          </div>
        @endif
      @endforelse
    </div>
  </section>

<!-- Barangays Section -->
<section class="bg-lime-200 py-12">
  <div class="max-w-6xl mx-auto text-center">
    <h2 class="text-xl font-bold mb-6">Explore homes in Gingoog City Barangays</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-gray-800 font-medium">
      <p>Agay-ayan</p>
      <p>Alagatan</p>
      <p>Anakan</p>
      <p>Bagubad</p>
      <p>Bakidbakid</p>
      <p>Bal-ason</p>
      <p>Bantaawan</p>
      <p>Binakalan</p>
      <p>Capitulangan</p>
      <p>Daan-Lungsod</p>
      <p>Dinawehan</p>
      <p>Eureka</p>
    </div>
  </div>
</section>


  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-12">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 text-center md:text-left">
      
      <div>
        <h4 class="font-bold mb-3">GET THE LATEST</h4>
        <p class="mb-2">Follow on Instagram</p>
        <span class="text-3xl">📸</span>
      </div>

      <div>
        <h4 class="font-bold mb-3">KEEP IN TOUCH</h4>
        <p class="mb-2">Like on Facebook</p>
        <span class="text-3xl">📘</span>
      </div>

      <div>
        <h4 class="font-bold mb-3">WHAT'S NEW?</h4>
        <p class="mb-2">Read our Blog</p>
        <span class="text-3xl">✍️</span>
      </div>

      <div>
        <h4 class="font-bold mb-3">ABOUT US</h4>
        <p class="mb-2">Why we exist</p>
        <span class="text-3xl">ℹ️</span>
      </div>

    </div>
    <div class="text-center text-sm text-gray-400 mt-10">
      © 2025 RentPad. All rights reserved. | <a href="#" class="hover:underline">About</a> | 
      <a href="#" class="hover:underline">Terms & Conditions</a> | 
      <a href="#" class="hover:underline">Privacy Policy</a> | 
      <a href="#" class="hover:underline">Cookies Policy</a>
    </div>
  </footer>


</body>
</html>