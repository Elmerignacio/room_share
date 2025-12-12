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
        <p class="text-gray-400 mt-2">Manage your properties</p>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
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

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-green-500/30 hover:scale-[1.02]">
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
        
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-purple-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Properties Managed</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-pink-500">{{ $totalProperties }}</p>
                </div>
                <div class="p-3 rounded-lg bg-purple-500/10">
                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-purple-300 bg-gray-700/50 px-3 py-1 rounded-full">All properties active</span>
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
            <button class="border border-gray-700 p-4 rounded-lg hover:bg-gray-700/50 transition-all duration-300 hover:border-green-500/30 flex flex-col items-center">
                <span class="text-2xl mb-2">👥</span>
                <span class="text-green-300">View Tenants</span>
            </button>
            <button class="border border-gray-700 p-4 rounded-lg hover:bg-gray-700/50 transition-all duration-300 hover:border-purple-500/30 flex flex-col items-center">
                <span class="text-2xl mb-2">💬</span>
                <span class="text-purple-300">Messages</span>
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
                                // Remove any escaped slashes that might be in the database
                                $firstImage = str_replace('\\/', '/', $firstImage);
                                
                                if (str_starts_with($firstImage, 'http')) {
                                    // Already a full URL
                                    $imageUrl = $firstImage;
                                } else if (str_starts_with($firstImage, 'storage/landlord_properties/')) {
                                    // Has storage/landlord_properties prefix
                                    $imageUrl = asset($firstImage);
                                } else if (str_starts_with($firstImage, 'uploads/')) {
                                    // Has uploads prefix (backward compatibility)
                                    $imageUrl = asset($firstImage);
                                } else {
                                    // No recognized prefix, assume it's in the new location
                                    $imageUrl = asset('storage/landlord_properties/' . $firstImage);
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
                        <img src="{{ asset('storage/landlord_properties/default-property-image.jpg') }}" class="h-full w-full object-cover" alt="Default Property Image">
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