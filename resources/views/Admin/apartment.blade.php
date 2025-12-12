<x-layout />
<x-admin.sidebar />

<main id="mainContent" class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white transition-all duration-300 ease-in-out">
    <x-header />

    @if(isset($highlightProperty))
    <div class="mt-4 mb-6 bg-gradient-to-r from-yellow-900/50 to-orange-900/50 border-l-4 border-yellow-500 p-4 rounded-xl shadow-lg backdrop-blur-sm">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <span class="text-2xl">🔔</span>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-bold bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 to-orange-400">
                    New Property Request Alert!
                </h3>
                <p class="text-sm text-gray-300 mt-1">
                    You've been directed here from a notification. The property "<strong class="text-yellow-300">{{ $highlightProperty }}</strong>" is highlighted below and requires your review.
                </p>
            </div>
            <div class="ml-auto">
                <button onclick="this.parentElement.parentElement.parentElement.style.display='none'" 
                        class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    @endif

    <div class="mt-6">
        <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500 flex items-center gap-2">
            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2H10a2 2 0 01-2-2V5z"></path>
            </svg>
            Apartment Management
        </h2>
        <p class="text-gray-400 mt-2 flex items-center gap-1">
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Manage your property listings
        </p>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mt-6 mb-6 gap-4">
        <div class="relative w-full md:w-80">
            <div class="absolute left-3 top-3 text-cyan-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" placeholder="Search apartments..."
                class="w-full pl-10 pr-4 py-3 bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent text-white placeholder-gray-500 transition-all duration-300"/>
        </div>

    </div>

    <div class="bg-gray-800/50 backdrop-blur-lg rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-full">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Landlord</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Apartment</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Location</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Rental Type</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Property Type</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Date</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Price</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Bedrooms</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Bathrooms</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Area</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Status</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap text-xs">Image</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/50">
                    @foreach($properties as $property)
                    <tr class="propertyRow cursor-pointer hover:bg-gray-700/30 transition-all duration-200
                        {{ isset($highlightProperty) && $highlightProperty === $property->apartment ? 'bg-yellow-900/20 border-l-4 border-l-yellow-500' : '' }}"
                        data-property_id="{{ $property->property_id }}"
                        data-rental_type="{{ $property->rental_type ?? '' }}"
                        data-property_type="{{ $property->property_type }}"
                        data-owner_name="{{ $property->owner_name }}"
                        data-apartment="{{ $property->apartment }}"
                        data-location="{{ $property->location }}"
                        data-available_date="{{ $property->available_date }}"
                        data-price="{{ $property->price }}"
                        data-bedrooms="{{ $property->bedrooms }}"
                        data-bathrooms="{{ $property->bathrooms }}"
                        data-area="{{ $property->area }}"
                        data-status="{{ $property->status }}"
                        @php
                            $images = is_string($property->images) ? json_decode($property->images, true) : $property->images;
                            // Ensure we're working with an array of image paths with proper handling for both old and new storage locations
                            if (is_array($images)) {
                                // Handle image paths for both old and new storage locations
                                $images = array_map(function($img) {
                                    $imgPath = is_string($img) ? $img : (isset($img['path']) ? $img['path'] : (string)$img);
                                    // Handle different path scenarios:
                                    // 1. If it's already a full URL, use as is
                                    if (filter_var($imgPath, FILTER_VALIDATE_URL)) {
                                        return $imgPath;
                                    }
                                    // 2. If it has 'storage/landlord_properties/' prefix, use as is with asset helper
                                    elseif (str_starts_with($imgPath, 'storage/landlord_properties/')) {
                                        return $imgPath;
                                    }
                                    // 3. If it has 'uploads/' prefix, use as is with asset helper (backward compatibility)
                                    elseif (str_starts_with($imgPath, 'uploads/')) {
                                        return $imgPath;
                                    }
                                    // 4. If it doesn't have either prefix, assume it's in the new location
                                    else {
                                        return 'storage/landlord_properties/' . $imgPath;
                                    }
                                }, $images);
                            }
                            $firstImage = is_array($images) && !empty($images) ? $images[0] : null;
                        @endphp
                        data-image="{{ $firstImage ? asset($firstImage) : '' }}"
                        data-images='@json($images)'>
                        
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="text-sm">
                                    {{ $property->owner_name }}
                                    @if(isset($highlightProperty) && $highlightProperty === $property->apartment)
                                        <span class="ml-1 text-xs bg-gradient-to-r from-yellow-500 to-orange-500 text-white px-1 py-0.5 rounded-full animate-pulse">
                                            🔔
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-medium whitespace-nowrap text-sm">{{ $property->apartment }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $property->location }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                            {{ $property->rental_type ?? 'Not specified' }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                            {{ $property->property_type }}
                        </td>
                        <td class="px-4 py-3 text-gray-400 whitespace-nowrap text-sm">{{ $property->available_date }}</td>
                        <td class="px-4 py-3 font-medium whitespace-nowrap text-sm">
                            @if(isset($property->rental_type) && $property->rental_type === 'Daily rentals')
                                <span class="text-green-400">₱{{ number_format($property->price / 30, 2) }}</span><span class="text-gray-500 text-xs">/night</span>
                            @else
                                <span class="text-green-400">₱{{ number_format($property->price, 2) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $property->bedrooms }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $property->bathrooms }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $property->area }} sqft</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if($property->status == 'Pending')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-900/50 text-red-300">Pending</span>
                            @elseif($property->status == 'Available')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-900/50 text-green-300">Available</span>
                            @elseif($property->status == 'Occupied')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-700 text-gray-300">Occupied</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-900/50 text-blue-300">{{ $property->status }}</span>
                            @endif
                        </td>     
                        <td class="px-4 py-3 whitespace-nowrap">      
                            @php
                                $images = is_string($property->images) ? json_decode($property->images, true) : $property->images;
                                // Ensure we're working with an array of image paths with proper handling for both old and new storage locations
                                if (is_array($images)) {
                                    // Handle image paths for both old and new storage locations
                                    $images = array_map(function($img) {
                                        $imgPath = is_string($img) ? $img : (isset($img['path']) ? $img['path'] : (string)$img);
                                        // Remove any escaped slashes that might be in the database
                                        $imgPath = str_replace('\\/', '/', $imgPath);
                                        // Handle different path scenarios:
                                        // 1. If it's already a full URL, use as is
                                        if (filter_var($imgPath, FILTER_VALIDATE_URL)) {
                                            return $imgPath;
                                        }
                                        // 2. If it has 'storage/landlord_properties/' prefix, use as is with asset helper
                                        elseif (str_starts_with($imgPath, 'storage/landlord_properties/')) {
                                            return $imgPath;
                                        }
                                        // 3. If it has 'uploads/' prefix, use as is with asset helper (backward compatibility)
                                        elseif (str_starts_with($imgPath, 'uploads/')) {
                                            return $imgPath;
                                        }
                                        // 4. If it doesn't have either prefix, assume it's in the new location
                                        else {
                                            return 'storage/landlord_properties/' . $imgPath;
                                        }
                                    }, $images);
                                }
                            @endphp
                            
                            @if(is_array($images) && !empty($images))
                                @if(count($images) == 1)
                                    {{-- Single image display --}}
                                    <img src="{{ asset($images[0]) }}" 
                                         class="w-12 h-12 object-cover rounded-lg"
                                         alt="{{ $property->apartment }}">
                                @else
                                    {{-- Multiple images displayed like playing cards --}}
                                    <div class="relative w-12 h-12">
                                        @for($i = 0; $i < min(3, count($images)); $i++)
                                            <div class="absolute w-10 h-10 rounded-md border-2 border-gray-800 shadow-lg overflow-hidden"
                                                 style="top: <?php echo $i * 1; ?>px; left: <?php echo $i * 1; ?>px; z-index: <?php echo 10-$i; ?>; transform: rotate(<?php echo $i * 3; ?>deg);">
                                                <img src="{{ asset($images[$i]) }}" 
                                                     class="w-full h-full object-cover"
                                                     alt="{{ $property->apartment }} Image {{ $i+1 }}">
                                            </div>
                                        @endfor
                                    </div>
                                @endif
                            @else
                                {{-- Default placeholder when no images --}}
                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjUwIiB5PSI1MCIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE0IiBmaWxsPSIjOUNBM0FGIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4=" 
                                     class="w-12 h-12 object-cover rounded-lg"
                                     alt="No image">
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>

<x-admin.approveproperties-modal />

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Property highlighting functionality
    const highlightBanner = document.querySelector('.bg-gradient-to-r.from-yellow-900\\/50.to-orange-900\\/50');
    if (highlightBanner) {
        const strongTag = highlightBanner.querySelector('strong');
        if (strongTag) {
            const highlightedPropertyName = strongTag.textContent;
            const highlightedRow = document.querySelector('.propertyRow[data-apartment="' + highlightedPropertyName + '"]');
            
            if (highlightedRow) {
                // Scroll to the highlighted property
                setTimeout(() => {
                    highlightedRow.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                    
                    // Add a temporary glow effect
                    highlightedRow.style.boxShadow = '0 0 20px rgba(255, 193, 7, 0.8)';
                    highlightedRow.style.borderRadius = '0.5rem';
                    
                    // Remove the glow after 3 seconds
                    setTimeout(() => {
                        highlightedRow.style.boxShadow = '';
                        highlightedRow.style.borderRadius = '';
                    }, 3000);
                    
                    // Auto-click to open the modal after a short delay
                    setTimeout(() => {
                        const modal = document.querySelector('#approveModal');
                        if (modal) {
                            highlightedRow.click();
                        }
                    }, 1500);
                }, 500);
            }
        }
    }
});
</script>