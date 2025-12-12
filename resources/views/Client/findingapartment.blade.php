<x-layout />

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<div class="flex min-h-screen">
  <!-- Sidebar -->
  <aside class="w-80 bg-white shadow-md p-4">
    <form id="filterForm" method="GET" action="{{ route('client.findingapartment') }}">
      <h2 class="text-lg font-semibold mb-4">Location</h2>
      <select name="location" class="w-full border rounded p-2 mb-4">
        <option value="ALL PART OF GINGOOG CITY" {{ request('location') == 'ALL PART OF GINGOOG CITY' ? 'selected' : '' }}>ALL PART OF GINGOOG CITY</option>
        @foreach($locations as $loc)
          <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
        @endforeach
      </select>

      <div>
        <div id="propertyMap" class="w-full h-64 border rounded-md mb-2"></div>
      </div>

      <h2 class="text-lg font-semibold mb-4">Rental Term</h2>
      <select name="rental_type" class="w-full border rounded p-2 mb-4">
        <option value="ALL RENTAL TYPE" {{ request('rental_type') == 'ALL RENTAL TYPE' ? 'selected' : '' }}>ALL RENTAL TYPE</option>
        @foreach($rentalTypes as $type)
          <option value="{{ $type }}" {{ request('rental_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
        @endforeach
      </select>

      <h2 class="text-lg font-semibold mb-2">Property Type</h2>
      <div class="mb-4 space-y-1">
        @foreach($propertyTypes as $type)
          <label class="flex items-center space-x-2">
            <input type="radio" name="property_type" value="{{ $type }}" {{ request('property_type') == $type ? 'checked' : '' }}>
            <span>{{ $type }}</span>
          </label>
        @endforeach
      </div>

      <h2 class="text-lg font-semibold mb-2">Bedrooms</h2>
      <div class="flex space-x-2 mb-4">
        <input type="number" name="min_bedrooms" placeholder="Min" value="{{ request('min_bedrooms') }}" class="w-1/2 border rounded p-2">
        <input type="number" name="max_bedrooms" placeholder="Max" value="{{ request('max_bedrooms') }}" class="w-1/2 border rounded p-2">
      </div>

      <h2 class="text-lg font-semibold mb-2">Rental Rate</h2>
      <div class="flex space-x-2 mb-4">
        <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" class="w-1/2 border rounded p-2">
        <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" class="w-1/2 border rounded p-2">
      </div>
      
      <!-- Add sort option -->
      @if(request('latitude') && request('longitude'))
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
          <select name="sort" class="w-full border rounded p-2">
            <option value="created_at" {{ request('sort') !== 'distance' ? 'selected' : '' }}>Most Recent</option>
            <option value="distance" {{ request('sort') === 'distance' ? 'selected' : '' }}>Distance</option>
            <option value="price_asc">Price (Low to High)</option>
            <option value="price_desc">Price (High to Low)</option>
          </select>
        </div>
      @endif

      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded">Search</button>
    </form>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6 overflow-y-auto">

  
    <nav class="text-sm text-gray-500 mb-2">
      <a href="{{ route('landing') }}" class="text-blue-500 hover:underline">Home</a> > 
      <a href="{{ route('client.findingapartment') }}" class="text-blue-500 hover:underline">Find Apartment</a> >
      @if(request('location') && request('location') !== 'ALL PART OF GINGOOG CITY')
        <span>{{ request('location') }}</span>
      @elseif(request('rental_type') && request('rental_type') !== 'ALL RENTAL TYPE')
        <span>{{ request('rental_type') }}</span>
      @elseif(request('property_type'))
        <span>{{ request('property_type') }}</span>
      @else
        <span>Search Results</span>
      @endif
    </nav>
    
    <h1 class="text-xl font-semibold mb-4">
      {{ $properties->count() }} 
      @if(request('rental_type') && request('rental_type') !== 'ALL RENTAL TYPE')
        {{ strtolower(request('rental_type')) }} 
      @else
        rental 
      @endif
      in 
      @if(request('location') && request('location') !== 'ALL PART OF GINGOOG CITY')
        <span class="text-green-700">{{ request('location') }}</span>
      @else
        <span class="text-green-700">All Locations</span>
      @endif
    </h1>

    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @forelse($properties as $property)
        <div class="bg-white rounded-lg shadow border p-2 property-card cursor-pointer" 
             data-latitude="{{ $property->latitude }}" 
             data-longitude="{{ $property->longitude }}"
             data-property-id="{{ $property->property_id }}"
             data-location="{{ $property->location }}"
             data-rental-type="{{ $property->rental_type }}"
             data-property-url="{{ route('client.booking', ['property_id' => $property->property_id]) }}">
          @php
            $images = json_decode($property->images, true);
            // Handle escaped slashes in image paths
            if (is_array($images)) {
                $images = array_map(function($img) {
                    return is_string($img) ? str_replace('\\/', '/', $img) : $img;
                }, $images);
            }
            $imageUrl = $images && is_array($images) && isset($images[0]) 
                ? asset($images[0]) 
                : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjIwMCIgeT0iMTI1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==';
          @endphp
          <img src="{{ $imageUrl }}" class="rounded-md w-full h-48 object-cover">
          <h2 class="text-sm font-semibold mt-2">{{ $property->apartment }}</h2>
          <div class="flex justify-between text-sm mt-1">
            <span>{{ $property->area }} sqm</span>
            <span class="font-bold">
              @if($property->rental_type === 'Daily rentals')
                ₱{{ number_format($property->price / 30, 2) }} <span class="text-xs font-normal">/Night</span>
              @else
                ₱{{ number_format($property->price, 2) }} <span class="text-xs font-normal">/Month</span>
              @endif
            </span>
          </div>
          <!-- Display distance if available -->
          @if(isset($property->distance))
            <div class="text-xs text-gray-500 mt-1">
              Distance: {{ $property->distance }} km
            </div>
          @endif
        </div>
      @empty
        <div class="col-span-3 text-center py-8">
          <p class="text-gray-500">No properties found matching your criteria.</p>
        </div>
      @endforelse
    </div>
  </main>
</div>

<style>
  .property-card {
    transition: all 0.3s ease;
    cursor: pointer;
  }
  
  .property-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Set bounds for Gingoog City
  const gingoogBounds = [[8.75, 125.03], [8.96, 125.15]];
  
  // Initialize map with restricted bounds and specific settings
  const propertyMap = L.map('propertyMap', {
    maxBounds: gingoogBounds,
    maxBoundsViscosity: 1.0,
    dragging: true,           // Allow dragging/panning
    touchZoom: true,          // Enable touch zoom
    scrollWheelZoom: true,    // Enable scroll wheel zoom
    doubleClickZoom: true,    // Enable double click zoom
    boxZoom: true             // Enable box zoom
  }).setView([8.85, 125.09], 13); // Default to Gingoog City center

  // Add OpenStreetMap tiles
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(propertyMap);

  // Create markers array to store all property markers
  const propertyMarkers = [];
  let activeMarker = null;
  
  // Custom icon for highlighted marker
  const highlightedIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
  });
  
  // Default icon
  const defaultIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
  });
  
  // Add property markers to the map
  const properties = <?php echo json_encode($properties); ?>;
  properties.forEach(function(property) {
    const marker = L.marker([property.latitude, property.longitude], { 
      draggable: false,
      title: property.apartment,
      icon: defaultIcon
    }).addTo(propertyMap);
    
    // Format price based on rental type
    let priceDisplay;
    if (property.rental_type === 'Daily rentals') {
      const dailyRate = (parseFloat(property.price) / 30).toFixed(2);
      priceDisplay = "₱" + dailyRate + "/night";
    } else {
      priceDisplay = "₱" + parseFloat(property.price).toFixed(2) + "/mo";
    }
    
    marker.bindPopup(
      "<b>" + property.apartment + "</b><br>" +
      priceDisplay + "<br>" +
      property.location
    );
    
    // Store property ID in marker for reference
    marker.propertyId = property.property_id;
    
    propertyMarkers.push(marker);
  });
  
  // After adding all markers, adjust the map view to fit all markers
  if (propertyMarkers.length > 0) {
    const group = new L.featureGroup(propertyMarkers);
    propertyMap.fitBounds(group.getBounds().pad(0.1)); // Add some padding
    
    // Limit the zoom level to prevent excessive zooming out
    const zoom = propertyMap.getZoom();
    if (zoom > 15) { // If zoom level is too high (too zoomed in)
      propertyMap.setZoom(15);
    } else if (zoom < 10) { // If zoom level is too low (too zoomed out)
      propertyMap.setZoom(10);
    }
  }
  
  // Handle property card clicks to navigate to booking page
  document.querySelectorAll('.property-card').forEach(card => {
    // Add click event to navigate to booking page
    card.addEventListener('click', function() {
      const propertyUrl = this.dataset.propertyUrl;
      if (propertyUrl) {
        window.location.href = propertyUrl;
      }
    });
    
    // Add hover event to show location on map
    card.addEventListener('mouseenter', function() {
      const lat = parseFloat(this.dataset.latitude);
      const lng = parseFloat(this.dataset.longitude);
      const propertyId = this.dataset.propertyId;
      
      // Remove highlight from all cards
      document.querySelectorAll('.property-card').forEach(c => {
        c.classList.remove('border-2', 'border-blue-500');
      });
      
      // Add highlight to hovered card
      this.classList.add('border-2', 'border-blue-500');
      
      // Reset previously active marker
      if (activeMarker) {
        activeMarker.setIcon(defaultIcon);
      }
      
      // Find and highlight the corresponding marker
      const marker = propertyMarkers.find(m => m.propertyId == propertyId);
      if (marker) {
        marker.setIcon(highlightedIcon);
        activeMarker = marker;
        
        // Open popup for the highlighted marker
        marker.openPopup();
      }
      
      // Center map on property location without zooming
      propertyMap.setView([lat, lng]);
    });
  });
});
</script>