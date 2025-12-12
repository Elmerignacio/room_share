<x-layout />
<x-Owner.sidebar />

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white">
    <x-header :user-data="$userData" />
    
    <!-- Title -->
    <div class="mt-6">
        @if(session('user_name'))
                <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
                Welcome, {{ session('user_name') }}
                </h1>

    
        @else
            <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">
                Welcome, Guest
            </h2>
        @endif
        <p class="text-gray-400 mt-2">Manage your properties and tenants</p>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-cyan-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Properties</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">{{ $totalProperties }}</p>
                </div>
                <div class="p-3 rounded-lg bg-cyan-500/10">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-cyan-300 bg-gray-700/50 px-3 py-1 rounded-full">+{{ $newThisMonth }} this month</span>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-orange-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Active Bookings</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-orange-400 to-red-500">{{ $activeBookings }}</p>
                </div>
                <div class="p-3 rounded-lg bg-orange-500/10">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-orange-300 bg-gray-700/50 px-3 py-1 rounded-full">+{{ $bookingsThisWeek }} this week</span>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-green-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Monthly Revenue</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">₱{{ number_format($monthlyRevenue, 2) }}</p>
                </div>
                <div class="p-3 rounded-lg bg-green-500/10">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm {{ $revenueChange >= 0 ? 'text-green-300' : 'text-red-300' }} bg-gray-700/50 px-3 py-1 rounded-full">
                    @if($revenueChange >= 0)+@endif{{ $revenueChange }}% from last month
                </span>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-blue-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Tenants</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-500">{{ $totalTenants }}</p>
                </div>
                <div class="p-3 rounded-lg bg-blue-500/10">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-blue-300 bg-gray-700/50 px-3 py-1 rounded-full">+{{ $tenantsThisMonth }} this month</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl mt-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-5">
            <h3 class="font-bold text-lg bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Quick Actions</h3>
            <button class="mt-2 md:mt-0 bg-gradient-to-r from-cyan-600/30 to-blue-600/30 hover:from-cyan-500/40 hover:to-blue-500/40 border border-cyan-500/30 text-cyan-300 px-4 py-2 rounded-lg transition-all duration-300 hover:scale-[1.02]">
                + Add Property
            </button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <button class="border border-gray-700 p-4 rounded-lg hover:bg-gray-700/50 transition-all duration-300 hover:border-cyan-500/30 flex flex-col items-center">
                <span class="text-2xl mb-2">🏘️</span>
                <span class="text-cyan-300">Manage Properties</span>
            </button>
            <button class="border border-gray-700 p-4 rounded-lg hover:bg-gray-700/50 transition-all duration-300 hover:border-orange-500/30 flex flex-col items-center">
                <span class="text-2xl mb-2">📅</span>
                <span class="text-orange-300">View Bookings</span>
            </button>
            <button class="border border-gray-700 p-4 rounded-lg hover:bg-gray-700/50 transition-all duration-300 hover:border-green-500/30 flex flex-col items-center">
                <span class="text-2xl mb-2">👥</span>
                <span class="text-green-300">Message Tenants</span>
            </button>
        </div>
    </div>

    <!-- Properties -->
    <div class="flex justify-between items-center mt-8 mb-4">
        <h3 class="text-lg font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Your Properties</h3>
        <button class="text-cyan-400 text-sm hover:text-cyan-300 transition-colors">View All</button>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($properties as $property)
            <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl shadow-xl overflow-hidden relative hover:scale-[1.02] transition-all duration-300">
                @if($property->status)
                    <span class="absolute top-3 right-3 
                        @if($property->status == 'Active') bg-teal-600/30 border border-teal-500/30 text-teal-300
                        @elseif($property->status == 'Inactive') bg-gray-400/30 border border-gray-500/30 text-gray-300
                        @elseif($property->status == 'Pending') bg-red-600/30 border border-red-500/30 text-red-300
                        @else bg-blue-500/30 border border-blue-500/30 text-blue-300 @endif
                        text-xs px-3 py-1 rounded-full backdrop-blur-sm">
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
                    <div class="h-40 flex items-center justify-center bg-gray-700/30">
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
                    <div class="h-40 flex items-center justify-center text-gray-400 bg-gray-700/30">
                        <img src="{{ asset('uploads/default-property-image.jpg') }}" class="h-full w-full object-cover" alt="Default Property Image">
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-lg text-white">{{ $property->apartment }}</h3>
                    <ul class="space-y-2 text-sm text-gray-300 mt-3">
                        <li class="flex items-center gap-2">📍 {{ $property->location }}</li>
                        <li class="flex items-center gap-2">🛏️ {{ $property->bedrooms }} bedrooms</li>
                        <li class="flex items-center gap-2">🛁 {{ $property->bathrooms }} bathrooms</li>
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