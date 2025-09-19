<!-- Add Property Modal -->
<div id="propertyModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 sm:p-6">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-full sm:max-w-lg p-4 sm:p-6 overflow-y-auto max-h-full">
    
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-bold">Add New Property</h2>
      <button type="button" onclick="closeAddProperties()" class="text-gray-500 hover:text-gray-700 text-lg">✖</button>
    </div>

    <form id="propertyForm" action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      
      <div>
        <label class="block text-sm font-medium">Name</label>
        <input type="text" name="apartment" required class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
      </div>

      <div>
        <label class="block text-sm font-medium">Location (Barangay/Area)</label>
        <input type="text" id="locationInput" name="location" placeholder="Type location in Gingoog City" 
               class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
      </div>

      <div>
        <label class="block text-sm font-medium">Select Location (Gingoog City Only)</label>
        <div id="propertyMap" class="w-full h-64 border rounded-md mb-2"></div>
        <input type="hidden" id="latitude" name="latitude" required>
        <input type="hidden" id="longitude" name="longitude" required>
      </div>

      <div>
        <label class="block text-sm font-medium">Rental Type</label>
        <select name="rental_type" id="rentalType" required class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
          <option value="">Select Rental Type</option>
          <option value="Long term rentals">Long term rentals</option>
          <option value="Short term rentals">Short term rentals</option>
          <option value="Daily rentals">Daily rentals</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium">Property Type</label>
        <select name="property_type" required class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
          <option value="">Select Property Type</option>
          <option value="Apartment & Condo">Apartment & Condo</option>
          <option value="House">House</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium">Price</label>
        <div class="relative">
          <input type="number" id="priceInput" name="price" required class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
          <div id="priceLabel" class="text-xs text-gray-500 mt-1">Enter price per month</div>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium">Bedrooms</label>
        <input type="number" name="bedrooms" required class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
      </div>

      <div>
        <label class="block text-sm font-medium">Bathrooms</label>
        <input type="number" name="bathrooms" required class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
      </div>

      <div>
        <label class="block text-sm font-medium">Area (sqft)</label>
        <input type="number" name="area" required class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
      </div>

     <div>
  <label class="block text-sm font-medium">Property Images</label>
  <input type="file" id="imageInput" name="images[]" accept="image/*" multiple
       class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200">
  <div id="imagePreviewContainer" class="mt-3 grid grid-cols-3 gap-2"></div>
</div>


      <div>
        <label class="block text-sm font-medium">Description</label>
        <textarea name="description" required rows="4" class="w-full border rounded-md px-3 py-2 focus:ring focus:ring-emerald-200" placeholder="Write a short description of the property"></textarea>
      </div>

      <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-2 pt-4">
        <button type="button" onclick="closeAddProperties()" class="px-4 py-2 border rounded-md w-full sm:w-auto">Cancel</button>
        <button type="submit" id="submitBtn" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-md w-full sm:w-auto">Save</button>
      </div>

    </form>
  </div>
</div>

<!-- GCash Required Modal -->
<div id="gcashRequiredModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
  <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
    <div class="p-6">
      <div class="flex items-center justify-center w-12 h-12 mx-auto bg-yellow-100 rounded-full">
        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
      </div>
      <div class="mt-4 text-center">
        <h3 class="text-lg font-medium text-gray-900">GCash Required</h3>
        <div class="mt-2">
          <p class="text-sm text-gray-500">
            You must have GCash account details set up in your profile before adding properties. Clients will use your GCash information to make payments.
          </p>
        </div>
      </div>
    </div>
    <div class="bg-gray-50 px-6 py-3 flex justify-end space-x-3">
      <button type="button" onclick="closeGcashModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
        Cancel
      </button>
      <a href="{{ route('owner.userdetails') }}" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 border border-transparent rounded-md hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
        Set up GCash Details
      </a>
    </div>
  </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
  function openAddProperties() { 
    const modal = document.getElementById('propertyModal');
    modal.classList.remove('hidden'); 
    requestAnimationFrame(() => {
      initPropertyMap();
      if (map) map.invalidateSize();
    });
  }
  
  function closeAddProperties() { 
    document.getElementById('propertyModal').classList.add('hidden'); 
  }
  
  function closeGcashModal() {
    document.getElementById('gcashRequiredModal').classList.add('hidden');
  }

  const imageInput = document.getElementById('imageInput');
  const imagePreviewContainer = document.getElementById('imagePreviewContainer');

  let selectedImages = [];

  imageInput.addEventListener('change', function(event) {
      const files = Array.from(event.target.files);

      files.forEach(file => {
          // store in array
          selectedImages.push(file);

          const reader = new FileReader();
          reader.onload = function(e) {
              const div = document.createElement('div');
              div.classList.add('relative');

              const img = document.createElement('img');
              img.src = e.target.result;
              img.classList.add('w-full', 'h-24', 'object-cover', 'rounded-md');

              const btn = document.createElement('button');
              btn.type = 'button';
              btn.innerText = '✖';
              btn.classList.add('absolute', 'top-1', 'right-1', 'text-white', 'rounded-full', 'w-5', 'h-5', 'text-xs', 'flex', 'items-center', 'justify-center');
              
              btn.addEventListener('click', () => {
                  const index = Array.from(imagePreviewContainer.children).indexOf(div);
                  selectedImages.splice(index, 1); // remove from array
                  div.remove(); // remove preview
              });

              div.appendChild(img);
              div.appendChild(btn);
              imagePreviewContainer.appendChild(div);
          }
          reader.readAsDataURL(file);
      });

     
  });

  const form = document.getElementById('propertyForm');
  const submitBtn = document.getElementById('submitBtn');
  const rentalTypeSelect = document.getElementById('rentalType');
  const priceInput = document.getElementById('priceInput');
  const priceLabel = document.getElementById('priceLabel');
  
  // Add event listener for rental type change
  rentalTypeSelect.addEventListener('change', function() {
    updatePriceLabel();
  });
  
  // Function to update price label based on rental type
  function updatePriceLabel() {
    const rentalType = rentalTypeSelect.value;
    if (rentalType === 'Daily rentals') {
        priceLabel.textContent = 'Enter price per night';
        // Convert displayed value from monthly to daily if there's already a value
        const currentValue = parseFloat(priceInput.value);
        if (!isNaN(currentValue) && currentValue > 0) {
            priceInput.value = (currentValue / 30).toFixed(2);
        }
    } else {
        priceLabel.textContent = 'Enter price per month';
        // Convert displayed value from daily to monthly if there's already a value
        const currentValue = parseFloat(priceInput.value);
        if (!isNaN(currentValue) && currentValue > 0 && document.getElementById('rentalType').dataset.previousValue === 'Daily rentals') {
            priceInput.value = (currentValue * 30).toFixed(2);
        }
    }
    // Store the previous value for reference
    document.getElementById('rentalType').dataset.previousValue = rentalType;
  }

  form.addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Check if owner has GCash details via AJAX
      fetch('{{ route("owner.check.gcash") }}', {
          method: 'GET',
          headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
      })
      .then(response => response.json())
      .then(data => {
          if (data.success && data.has_gcash) {
              // Owner has GCash details, proceed with form submission
              submitBtn.disabled = true;
              submitBtn.innerText = 'Saving...';
              form.removeEventListener('submit', arguments.callee); // Remove this event listener
              form.submit(); // Submit the form normally
          } else {
              // Owner doesn't have GCash details, show modal
              closeAddProperties();
              document.getElementById('gcashRequiredModal').classList.remove('hidden');
          }
      })
      .catch(error => {
          console.error('Error checking GCash details:', error);
          // In case of error, still show the modal for safety
          closeAddProperties();
          document.getElementById('gcashRequiredModal').classList.remove('hidden');
      });
  });

  let map, marker;
  function initPropertyMap() {
    if (map) return;

    const gingoogBounds = [
      [8.75, 125.03],
      [8.96, 125.15]
    ];

    map = L.map('propertyMap', {
      maxBounds: gingoogBounds,
      maxBoundsViscosity: 1.0
    }).setView([8.85, 125.09], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    map.on('click', function(e) {
      const { lat, lng } = e.latlng;
      if (marker) marker.setLatLng(e.latlng);
      else marker = L.marker(e.latlng).addTo(map);

      document.getElementById('latitude').value = lat;
      document.getElementById('longitude').value = lng;
    });
  }

  let typingTimer;
  const typingDelay = 800; 
  const locationInput = document.getElementById('locationInput');

  locationInput.addEventListener('input', function() {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(() => {
      const query = locationInput.value.trim();
      if (!query) return;

      fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query + ', Gingoog City, Misamis Oriental')}&addressdetails=1&limit=5`)
        .then(res => res.json())
        .then(data => {
          if (!data || data.length === 0) return; 

          let found = data.find(d => d.address.city === "Gingoog" || d.address.town === "Gingoog" || d.display_name.includes("Gingoog"));
          if (!found) found = data[0];

          const lat = parseFloat(found.lat);
          const lon = parseFloat(found.lon);

          if (marker) marker.setLatLng([lat, lon]);
          else marker = L.marker([lat, lon]).addTo(map);

          map.setView([lat, lon], 15);

          document.getElementById('latitude').value = lat;
          document.getElementById('longitude').value = lon;
        })
        .catch(err => console.error(err));
    }, typingDelay);
  });
</script>