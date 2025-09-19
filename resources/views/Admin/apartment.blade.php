<x-layout />
<x-admin.sidebar />
    

  <main class="flex-1 p-6 overflow-y-auto">

    <x-header />

    @if(isset($highlightProperty))
    <div class="mt-4 mb-6 bg-gradient-to-r from-yellow-100 to-orange-100 border-l-4 border-yellow-500 p-4 rounded-lg shadow-sm">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <span class="text-2xl">🔔</span>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-medium text-yellow-800">
                    New Property Request Alert!
                </h3>
                <p class="text-sm text-yellow-700 mt-1">
                    You've been directed here from a notification. The property "<strong>{{ $highlightProperty }}</strong>" is highlighted below and requires your review.
                </p>
            </div>
            <div class="ml-auto">
                <button onclick="this.parentElement.parentElement.parentElement.style.display='none'" 
                        class="text-yellow-600 hover:text-yellow-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    @endif

    <div class="mt-6">
      <h2 class="text-xl font-bold">Apartment Management</h2>
      <p class="text-gray-500">Manage your property listings</p>
    </div>

    <div class="flex justify-end mt-4 mb-6">
      <button class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-md">
        + Add Apartment
      </button>
    </div>

    <div class="bg-white border rounded-lg shadow-sm p-4">
      <div class="mb-4">
        <input type="text" placeholder="Search apartments..."
          class="w-80 px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500"/>
      </div>

  <table class="w-full text-left border-collapse">
    <thead class="text-gray-600">
        <tr>
            <th>Landlord</th>
            <th>Apartment</th>
            <th>Location</th>
            <th>Rental type</th>
            <th>Propert type</th>
            <th>Date</th>
            <th>Price</th>
            <th>Bedrooms</th>
            <th>Bathrooms</th>
            <th>Area</th>
            <th>Status</th>
            <th>Image</th>
        </tr>
    </thead>
    <tbody>
        @foreach($apartments as $property)
        <tr class="propertyRow cursor-pointer hover:bg-gray-100
            {{ isset($highlightProperty) && $highlightProperty === $property->apartment ? 'bg-yellow-100 border-l-4 border-l-yellow-500' : '' }}"
            data-id="{{ $property->id }}"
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
                // Ensure we're working with an array of image paths with 'uploads/' prefix
                if (is_array($images)) {
                    // Make sure each image path starts with 'uploads/'
                    $images = array_map(function($img) {
                        $imgPath = is_string($img) ? $img : (isset($img['path']) ? $img['path'] : (string)$img);
                        // If the path doesn't start with 'uploads/', add it
                        if (!str_starts_with($imgPath, 'uploads/')) {
                            return 'uploads/' . $imgPath;
                        }
                        return $imgPath;
                    }, $images);
                }
                $firstImage = is_array($images) && !empty($images) ? $images[0] : null;
            @endphp
            data-image="{{ $firstImage ? asset($firstImage) : '' }}"
            data-images='@json($images)'>
            
            <td>
                {{ $property->owner_name }}
                @if(isset($highlightProperty) && $highlightProperty === $property->apartment)
                    <span class="ml-2 text-xs bg-yellow-500 text-white px-2 py-1 rounded-full animate-pulse">
                        🔔 New Request
                    </span>
                @endif
            </td>
            <td>{{ $property->apartment }}</td>
            <td>{{ $property->location }}</td>
            <td>{{ $property->rental_type ?? 'Not specified' }}</td>
            <td>{{ $property->property_type }}</td>
            <td>{{ $property->available_date }}</td>
            <td>
              @if(isset($property->rental_type) && $property->rental_type === 'Daily rentals')
                ₱{{ number_format($property->price / 30, 2) }}/night
              @else
                ₱{{ number_format($property->price, 2) }}
              @endif
            </td>
            <td>{{ $property->bedrooms }}</td>
            <td>{{ $property->bathrooms }}</td>
            <td>{{ $property->area }} sqft</td>
            <td>
              @if($property->status == 'Pending')
                  <span class="px-3 py-1 rounded-full text-white bg-red-500 text-sm">Pending</span>
              @elseif($property->status == 'Available')
                  <span class="px-3 py-1 rounded-full text-white bg-green-500 text-sm">Available</span>
              @elseif($property->status == 'Occupied')
                  <span class="px-3 py-1 rounded-full text-white bg-gray-500 text-sm">Occupied</span>
              @else
                  <span class="px-3 py-1 rounded-full text-white bg-blue-500 text-sm">{{ $property->status }}</span>
              @endif
          </td>     
            <td>      
                @php
                    $images = is_string($property->images) ? json_decode($property->images, true) : $property->images;
                    // Ensure we're working with an array of image paths with 'uploads/' prefix
                    if (is_array($images)) {
                        // Make sure each image path starts with 'uploads/'
                        $images = array_map(function($img) {
                            $imgPath = is_string($img) ? $img : (isset($img['path']) ? $img['path'] : (string)$img);
                            // If the path doesn't start with 'uploads/', add it
                            if (!str_starts_with($imgPath, 'uploads/')) {
                                return 'uploads/' . $imgPath;
                            }
                            return $imgPath;
                        }, $images);
                    }
                @endphp
                
                @if(is_array($images) && !empty($images))
                    @if(count($images) == 1)
                        {{-- Single image display --}}
                        <img src="{{ asset($images[0]) }}" 
                             class="w-16 h-16 object-cover rounded-lg"
                             alt="{{ $property->apartment }}">
                    @else
                        {{-- Multiple images displayed like playing cards --}}
                        <div class="relative w-16 h-16">
                            @for($i = 0; $i < min(4, count($images)); $i++)
                                <div class="absolute w-14 h-14 rounded-md border-2 border-white shadow-md overflow-hidden"
                                     style="top: {{ $i * 2 }}px; left: {{ $i * 2 }}px; z-index: {{ 10-$i }}; transform: rotate({{ $i * 5 }}deg);">
                                    <img src="{{ asset($images[$i]) }}" 
                                         class="w-full h-full object-cover"
                                         alt="{{ $property->apartment }} Image {{ $i+1 }}">
                                </div>
                            @endfor
                            

                        </div>
                    @endif
                @else
                    {{-- Default placeholder when no images --}}
                    <img src="https://via.placeholder.com/100" 
                         class="w-16 h-16 object-cover rounded-lg"
                         alt="No image">
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

    </div>
  </main>

  <x-admin.approveproperties-modal />

  <script>
  document.addEventListener('DOMContentLoaded', function() {
      try {
          // Check if there's a highlighted property
          @if(isset($highlightProperty))
              // Find the highlighted property row with better selector
              const highlightedRow = document.querySelector('.propertyRow[data-apartment="{{ addslashes($highlightProperty) }}"]');
              
              if (highlightedRow) {
                  console.log('Found highlighted property row:', highlightedRow);
                  
                  // Scroll to the highlighted property with smooth animation
                  setTimeout(() => {
                      try {
                          highlightedRow.scrollIntoView({ 
                              behavior: 'smooth', 
                              block: 'center' 
                          });
                          
                          // Add a temporary glow effect
                          highlightedRow.style.boxShadow = '0 0 20px rgba(255, 193, 7, 0.8)';
                          
                          // Remove the glow after 3 seconds
                          setTimeout(() => {
                              if (highlightedRow) {
                                  highlightedRow.style.boxShadow = '';
                              }
                          }, 3000);
                          
                          // Auto-click to open the modal after a short delay (only if modal exists)
                          setTimeout(() => {
                              try {
                                  const modal = document.querySelector('#approveModal');
                                  if (modal && highlightedRow) {
                                      highlightedRow.click();
                                  }
                              } catch (clickError) {
                                  console.warn('Could not auto-click highlighted row:', clickError);
                              }
                          }, 1500);
                          
                      } catch (scrollError) {
                          console.warn('Error during scroll animation:', scrollError);
                      }
                  }, 500);
              } else {
                  console.warn('Highlighted property row not found for: {{ $highlightProperty ?? "" }}');
              }
          @endif
      } catch (error) {
          console.error('Error in property highlighting script:', error);
      }
  });
  </script>

