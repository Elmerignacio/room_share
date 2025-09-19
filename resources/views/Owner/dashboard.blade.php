<x-layout />
<x-Owner.sidebar />

<main class="flex-1 p-6 overflow-y-auto">

    <x-header :user-data="$userData" />

    <!-- Title -->
    <div class="mt-6">
    @if(session('user_name'))
        <h2 class="text-xl font-bold">Welcome, {{ session('user_name') }}</h2>
    @else
        <h2 class="text-xl font-bold">Welcome, Guest</h2>
    @endif

        <p class="text-gray-500">Manage your properties and tenants</p>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-gray-500">Total Properties</h3>
            <p class="text-2xl font-bold">{{ $totalProperties }}</p>
            <span class="text-sm text-teal-600">
                +{{ $newThisMonth }} this month
            </span>
        </div>

        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-gray-500">Active Bookings</h3>
            <p class="text-2xl font-bold">{{ $activeBookings }}</p>
            <span class="text-sm text-teal-600">+{{ $bookingsThisWeek }} this week</span>
        </div>
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-gray-500">Monthly Revenue</h3>
            <p class="text-2xl font-bold">₱{{ number_format($monthlyRevenue, 2) }}</p>
            <span class="text-sm @if($revenueChange >= 0) text-teal-600 @else text-red-600 @endif">
                @if($revenueChange >= 0)+@endif{{ $revenueChange }}% from last month
            </span>
        </div>
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-gray-500">Total Tenants</h3>
            <p class="text-2xl font-bold">{{ $totalTenants }}</p>
            <span class="text-sm text-teal-600">+{{ $tenantsThisMonth }} this month</span>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white shadow-md p-4 rounded-lg mt-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4">
            <h3 class="text-lg font-semibold">Quick Actions</h3>
            <button class="mt-2 md:mt-0 bg-teal-600 text-white px-4 py-2 rounded-md hover:bg-teal-700">
                + Add Property
            </button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <button class="border p-4 rounded hover:bg-gray-50">🏘️ Manage Properties</button>
            <button class="border p-4 rounded hover:bg-gray-50">📅 View Bookings</button>
            <button class="border p-4 rounded hover:bg-gray-50">👥 Message Tenants</button>
        </div>
    </div>

    <!-- Properties -->
    <div class="flex justify-between items-center mt-8 mb-4">
        <h3 class="text-lg font-semibold">Your Properties</h3>
        <button class="text-teal-600 text-sm">View All</button>
    </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($properties as $property)
          <div class="bg-white rounded-lg shadow-md overflow-hidden relative">

            @if($property->status)
              <span class="absolute top-3 right-3 
                  @if($property->status == 'Active') bg-teal-600
                  @elseif($property->status == 'Inactive') bg-gray-400
                  @elseif($property->status == 'Pending') bg-red-600
                  @else bg-blue-500 @endif
                  text-white text-xs px-2 py-1 rounded-full">
                  {{ $property->status }}
              </span>
            @endif

            @php
                // Handle images - they are stored as JSON arrays in the database
                $images = [];
                if ($property->images) {
                    $images = is_string($property->images) ? json_decode($property->images, true) : $property->images;
                    if (!is_array($images)) {
                        $images = [];
                    }
                }
                // Get the first image if available
                $firstImage = !empty($images) ? $images[0] : null;
            @endphp

            @if($firstImage)
              <div class="h-40 flex items-center justify-center bg-gray-100">
                @php
                    // Handle image path construction
                    $imageUrl = '';
                    if (is_string($firstImage)) {
                        if (str_starts_with($firstImage, 'http')) {
                            // Already a full URL
                            $imageUrl = $firstImage;
                        } else if (str_starts_with($firstImage, 'uploads/')) {
                            // Has uploads prefix
                            $imageUrl = asset($firstImage);
                        } else {
                            // No uploads prefix, add it
                            $imageUrl = asset('uploads/' . $firstImage);
                        }
                    } else {
                        // Handle object format
                        $imageUrl = $firstImage['url'] ?? $firstImage['path'] ?? asset('uploads/default-property-image.jpg');
                    }
                @endphp
                <img src="{{ $imageUrl }}" class="h-full w-full object-cover" alt="{{ $property->apartment }}">
              </div>
            @else
              <div class="h-40 flex items-center justify-center text-gray-400 bg-gray-100">
                <img src="{{ asset('uploads/default-property-image.jpg') }}" class="h-full w-full object-cover" alt="Default Property Image">
              </div>
            @endif
            <div class="p-4">
                <h3 class="font-semibold">{{ $property->apartment }}</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center gap-2">📍 {{ $property->location }}</li>
                    <li class="flex items-center gap-2">🛏️ {{ $property->bedrooms }} bedrooms</li>
                    <li class="flex items-center gap-2">🛁 {{$property->bathrooms}} bathrooms</li>
                    <li class="flex items-center gap-2">📐 {{ $property->area }} square meter</li>
                    <li class="flex items-center gap-2">💰 
                      @php
                        // Provide a default value if rental_type is not set
                        $rentalType = property_exists($property, 'rental_type') && isset($property->rental_type) ? $property->rental_type : 'Not specified';
                      @endphp
                      @if($rentalType === 'Daily rentals')
                        ₱{{ number_format($property->price / 30, 2) }}/night
                      @else
                        ₱{{ number_format($property->price, 2) }}/mo
                      @endif
                    </li>
                </ul>
            </div>
          </div>
        @endforeach
    </div>
</main>