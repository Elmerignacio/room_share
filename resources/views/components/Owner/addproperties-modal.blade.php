<!-- Add Property Modal -->
<div id="propertyModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4 sm:p-6">
  <div class="bg-gray-800/90 backdrop-blur-lg border border-gray-700 rounded-xl shadow-2xl w-full max-w-full sm:max-w-lg p-4 sm:p-6 overflow-y-auto max-h-full">
    
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Add New Property</h2>
      <button type="button" onclick="closeAddProperties()" class="text-gray-400 hover:text-white text-lg transition-colors">✖</button>
    </div>

    <form id="propertyForm" action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      
      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
        <input type="text" name="apartment" required class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white placeholder-gray-400">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Location (Barangay/Area)</label>
        <input type="text" id="locationInput" name="location" placeholder="Type location in Gingoog City" 
               class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white placeholder-gray-400">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Select Location (Gingoog City Only)</label>
        <div id="propertyMap" class="w-full h-64 border border-gray-600 rounded-lg mb-2"></div>
        <input type="hidden" id="latitude" name="latitude" required>
        <input type="hidden" id="longitude" name="longitude" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Rental Type</label>
        <select name="rental_type" id="rentalType" required class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white">
          <option value="" class="bg-gray-700">Select Rental Type</option>
          <option value="Long term rentals" class="bg-gray-700">Long term rentals</option>
          <option value="Daily rentals" class="bg-gray-700">Daily rentals</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Property Type</label>
        <select name="property_type" required class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white">
          <option value="Apartment" class="bg-gray-700">Apartment</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Price</label>
        <div class="relative">
          <input type="number" id="priceInput" name="price" required class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white">
          <div id="priceLabel" class="text-xs text-gray-400 mt-1">Enter price per month</div>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Bedrooms</label>
        <input type="number" name="bedrooms" required class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Bathrooms</label>
        <input type="number" name="bathrooms" required class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Area (sqft)</label>
        <input type="number" name="area" required class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white">
      </div>

     <div>
  <label class="block text-sm font-medium text-gray-300 mb-1">Property Images</label>
  <input type="file" id="imageInput" name="images[]" accept="image/*" multiple
       class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white file:mr-4 file:py-1 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-cyan-600/30 file:text-cyan-300 hover:file:bg-cyan-500/40">
  <div id="imagePreviewContainer" class="mt-3 grid grid-cols-3 gap-2"></div>
</div>


      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
        <textarea name="description" required rows="4" class="w-full bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white placeholder-gray-400" placeholder="Write a short description of the property"></textarea>
      </div>

      <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-2 pt-4">
        <button type="button" onclick="closeAddProperties()" class="px-4 py-2 border border-gray-600 rounded-lg w-full sm:w-auto text-gray-300 hover:bg-gray-700/50 transition-colors">Cancel</button>
        <button type="submit" id="submitBtn" class="bg-gradient-to-r from-cyan-600/30 to-blue-600/30 hover:from-cyan-500/40 hover:to-blue-500/40 border border-cyan-500/30 text-cyan-300 px-4 py-2 rounded-lg w-full sm:w-auto transition-all duration-300" disabled>Save</button>
      </div>

    </form>
  </div>
</div>

<!-- GCash Required Modal -->
<div id="gcashRequiredModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
  <div class="bg-gray-800/90 backdrop-blur-lg border border-gray-700 rounded-xl shadow-2xl max-w-md w-full">
    <div class="p-6">
      <div class="flex items-center justify-center w-12 h-12 mx-auto bg-yellow-500/20 rounded-full border border-yellow-500/30">
        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
      </div>
      <div class="mt-4 text-center">
        <h3 class="text-lg font-medium text-white bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 to-orange-500">GCash Required</h3>
        <div class="mt-2">
          <p class="text-sm text-gray-300">
            You must have GCash account details set up in your profile before adding properties. Clients will use your GCash information to make payments.
          </p>
        </div>
      </div>
    </div>
    <div class="bg-gray-700/50 px-6 py-3 flex justify-end space-x-3 rounded-b-xl">
      <button type="button" onclick="closeGcashModal()" class="px-4 py-2 text-sm font-medium text-gray-300 border border-gray-600 rounded-lg hover:bg-gray-700/50 transition-colors">
        Cancel
      </button>
      <a href="{{ route('owner.userdetails') }}" class="px-4 py-2 text-sm font-medium bg-gradient-to-r from-cyan-600/30 to-blue-600/30 hover:from-cyan-500/40 hover:to-blue-500/40 border border-cyan-500/30 text-cyan-300 rounded-lg transition-all duration-300">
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
    
    // Reset form state
    resetFormState();
    
    requestAnimationFrame(() => {
      initPropertyMap();
      if (map) map.invalidateSize();
    });
  }
  
  function resetFormState() {
    // Reset submit button
    const submitBtn = document.getElementById('submitBtn');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerText = 'Save';
    }
    
    // Clear image previews
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    if (imagePreviewContainer) {
      imagePreviewContainer.innerHTML = '';
    }
    
    // Reset selected images array
    selectedImages = [];
    
    // Reset form fields if needed
    const form = document.getElementById('propertyForm');
    if (form) {
      form.reset();
    }
    
    // Reset latitude and longitude to default values
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    if (latitudeInput) latitudeInput.value = '8.85';
    if (longitudeInput) longitudeInput.value = '125.09';
    
    // Reset marker
    if (marker) {
      map.removeLayer(marker);
      marker = null;
    }
  }
  
  function closeAddProperties() { 
    document.getElementById('propertyModal').classList.add('hidden'); 
    resetFormState();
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
              img.classList.add('w-full', 'h-24', 'object-cover', 'rounded-md', 'border', 'border-gray-600');

              const btn = document.createElement('button');
              btn.type = 'button';
              btn.innerText = '✖';
              btn.classList.add('absolute', 'top-1', 'right-1', 'text-white', 'bg-red-500/30', 'rounded-full', 'w-5', 'h-5', 'text-xs', 'flex', 'items-center', 'justify-center', 'border', 'border-red-500/50');
              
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
    checkFormValidity();
  });
  
  // Add event listeners to all required fields to check form validity
  const requiredFields = form.querySelectorAll('input[required], select[required], textarea[required]');
  requiredFields.forEach(field => {
    field.addEventListener('input', checkFormValidity);
    field.addEventListener('change', checkFormValidity);
  });
  
  // Function to check if all required fields are filled
  function checkFormValidity() {
    const apartment = document.querySelector('input[name="apartment"]').value;
    const location = document.querySelector('input[name="location"]').value;
    const latitude = document.querySelector('input[name="latitude"]').value;
    const longitude = document.querySelector('input[name="longitude"]').value;
    const rentalType = document.querySelector('select[name="rental_type"]').value;
    const propertyType = document.querySelector('select[name="property_type"]').value;
    const price = document.querySelector('input[name="price"]').value;
    const bedrooms = document.querySelector('input[name="bedrooms"]').value;
    const bathrooms = document.querySelector('input[name="bathrooms"]').value;
    const area = document.querySelector('input[name="area"]').value;
    
    // Enable submit button only if all required fields are filled
    // Latitude and longitude must both be present or both be absent
    const hasCoordinates = (latitude && longitude) || (!latitude && !longitude);
    
    if (apartment && location && rentalType && propertyType && price && bedrooms && bathrooms && area && hasCoordinates) {
      submitBtn.disabled = false;
    } else {
      submitBtn.disabled = true;
    }
  }
  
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
      
      // Debug: Log form data before submission
      const formData = {
          apartment: document.querySelector('input[name="apartment"]').value,
          location: document.querySelector('input[name="location"]').value,
          latitude: document.querySelector('input[name="latitude"]').value,
          longitude: document.querySelector('input[name="longitude"]').value,
          rental_type: document.querySelector('select[name="rental_type"]').value,
          property_type: document.querySelector('select[name="property_type"]').value,
          price: document.querySelector('input[name="price"]').value,
          bedrooms: document.querySelector('input[name="bedrooms"]').value,
          bathrooms: document.querySelector('input[name="bathrooms"]').value,
          area: document.querySelector('input[name="area"]').value
      };
      
      console.log('Form data before submission:', formData);
      
      // Check if coordinates are valid numbers if provided
      if (formData.latitude && isNaN(parseFloat(formData.latitude))) {
          console.error('Invalid latitude value:', formData.latitude);
      }
      if (formData.longitude && isNaN(parseFloat(formData.longitude))) {
          console.error('Invalid longitude value:', formData.longitude);
      }
      
      // Check if coordinates are properly set
      const latitude = document.querySelector('input[name="latitude"]').value;
      const longitude = document.querySelector('input[name="longitude"]').value;
      
      if ((latitude && !longitude) || (!latitude && longitude)) {
          alert('Please select a location on the map. Both latitude and longitude are required.');
          return;
      }
      
      if (!latitude && !longitude) {
          alert('Please select a location on the map before submitting.');
          return;
      }
      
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
              // Remove the event listener to prevent multiple submissions
              form.removeEventListener('submit', arguments.callee);
              // Submit the form normally
              form.submit();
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
    
    // Set default coordinates in hidden fields
    document.getElementById('latitude').value = '8.85';
    document.getElementById('longitude').value = '125.09';

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    map.on('click', function(e) {
      const { lat, lng } = e.latlng;
      if (marker) marker.setLatLng(e.latlng);
      else marker = L.marker(e.latlng).addTo(map);

      document.getElementById('latitude').value = lat.toFixed(7);
      document.getElementById('longitude').value = lng.toFixed(7);
      
      // Check form validity after location is set
      checkFormValidity();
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

          document.getElementById('latitude').value = lat.toFixed(7);
          document.getElementById('longitude').value = lon.toFixed(7);
          
          // Check form validity after location is set
          checkFormValidity();
        })
        .catch(err => console.error(err));
    }, typingDelay);
  });
</script>