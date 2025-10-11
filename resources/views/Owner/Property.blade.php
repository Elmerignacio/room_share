<x-layout />
<x-Owner.sidebar />

<meta name="csrf-token" content="{{ csrf_token() }}">

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white">

  <x-header :user-data="$userData" />

  <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 mt-6">
    <div>
       <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
            My Properties
        </h1>
      <p class="text-gray-400 mt-2">Manage all your apartment listings</p>
    </div>
    <div class="flex items-center space-x-2 mt-4 md:mt-0">
      <button onclick="openAddProperties()" 
        class="bg-gradient-to-r from-cyan-600/30 to-blue-600/30 hover:from-cyan-500/40 hover:to-blue-500/40 border border-cyan-500/30 text-cyan-300 px-4 py-2 rounded-lg transition-all duration-300 hover:scale-[1.02] flex items-center">
        <span class="material-icons text-lg">add</span> <span class="ml-2">Add New Property</span>
      </button>
    </div>
  </div>

  <x-Owner.addproperties-modal />

  <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 space-y-2 md:space-y-0">
    <div class="relative w-full md:w-1/2">
      <input type="text" placeholder="Search properties..."
             class="w-full bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-lg px-4 py-2 focus:ring focus:ring-cyan-500/30 focus:border-cyan-500/50 text-white placeholder-gray-400">
      <span class="absolute right-3 top-2.5 material-icons text-gray-400">search</span>
    </div>
    <button class="flex items-center bg-gray-800/50 backdrop-blur-lg border border-gray-700 px-4 py-2 rounded-lg hover:bg-gray-700/50 transition-all duration-300 hover:border-cyan-500/30">
      <span class="material-icons text-cyan-400 mr-2">filter_list</span> <span class="text-cyan-300">Filters</span>
    </button>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($properties as $property)
      <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl shadow-xl overflow-hidden relative hover:scale-[1.02] transition-all duration-300 property-card">
        @php
          // Ensure images is an array
          $images = is_array($property->images) ? $property->images : (is_string($property->images) ? json_decode($property->images, true) : []);
          if (!is_array($images)) {
            $images = [];
          }
        @endphp
        @if(!empty($images) && count($images) > 0)
          <div class="swiper mySwiper w-full h-60 rounded-lg overflow-hidden relative group" data-property-id="{{ $property->property_id }}">
            <div class="swiper-wrapper">
              @foreach($images as $image)
                <div class="swiper-slide flex items-center justify-center bg-gray-700/30">
                  <img src="{{ asset($image) }}"
                       class="h-full w-full object-cover transition-transform duration-300 lazy-image"
                       alt="{{ $property->apartment }}"
                       loading="lazy">
                </div>
              @endforeach
            </div>
            
            <!-- Enhanced pagination with better visibility -->
            <div class="swiper-pagination !bottom-4 !z-10"></div>
            
            <!-- Image count indicator and status display -->
            @if(count($images) > 1)
              <div class="absolute top-3 left-3 bg-black/50 backdrop-blur-sm text-white px-2 py-1 rounded-md text-xs font-medium z-10 border border-gray-600">
                {{ count($images) }} photos
              </div>
            @endif
            
            <!-- Status indicator -->
            @if($property->status)
              <div class="absolute top-3 right-3 
                  @if($property->status == 'Active') bg-teal-600/30 border border-teal-500/30 text-teal-300
                  @elseif($property->status == 'Inactive') bg-gray-400/30 border border-gray-500/30 text-gray-300
                  @elseif($property->status == 'Pending') bg-red-600/30 border border-red-500/30 text-red-300
                  @elseif($property->status == 'available') bg-blue-500/30 border border-blue-500/30 text-blue-300
                  @endif
                  text-white text-xs px-3 py-1 rounded-full font-medium z-10 backdrop-blur-sm">
                  {{ $property->status }}
              </div>
            @endif
          </div>
        @else
          <div class="h-60 flex items-center justify-center text-gray-400 bg-gray-700/30 rounded-lg">
            <div class="text-center">
              <svg class="w-12 h-12 mx-auto mb-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <p class="text-sm font-medium text-gray-400">No Images</p>
            </div>
          </div>
        @endif

        <div class="p-4">
          <h3 class="font-semibold text-lg text-white">{{ $property->apartment }}</h3>
          <ul class="space-y-2 text-sm text-gray-300 mt-3">
            <li class="flex items-center gap-2">📍 {{ $property->location }}</li>
            <li class="flex items-center gap-2">📝 {{ $property->rental_type ?? 'Not specified' }}</li>
            <li class="flex items-center gap-2">🏠 {{ $property->property_type }}</li>
            <li class="flex items-center gap-2">🛏️ {{ $property->bedrooms }} bedrooms</li>
            <li class="flex items-center gap-2">🛁 {{ $property->bathrooms }} bathrooms</li>
            <li class="flex items-center gap-2">📐 {{ $property->area }} square meter</li>
            <li class="flex items-center gap-2">
              💰 
              @if(isset($property->rental_type) && $property->rental_type === 'Daily rentals')
                ₱{{ number_format($property->price / 30, 2) }}/night
              @else
                ₱{{ number_format($property->price, 2) }}/mo
              @endif
            </li>
          </ul>

          <div class="flex mt-4 space-x-2">
            {{-- View Button --}}
            <button class="flex-1 border border-gray-700 rounded-lg px-3 py-2 text-sm hover:bg-gray-700/50 transition-all duration-300 hover:border-cyan-500/30 viewBtn"
              data-id="{{ $property->property_id }}"
              data-owner_name="{{ $property->owner_name }}"
              data-rental_type="{{ $property->rental_type ?? '' }}"
              data-property_type="{{ $property->property_type }}"
              data-apartment="{{ $property->apartment }}"
              data-description="{{ $property->description }}"
              data-location="{{ $property->location }}"
              data-price="{{ $property->price }}"
              data-bedrooms="{{ $property->bedrooms }}"
              data-bathrooms="{{ $property->bathrooms }}"
              data-area="{{ $property->area }}"
              data-status="{{ $property->status }}"
              data-latitude="{{ $property->latitude }}"
              data-longitude="{{ $property->longitude }}"
              data-images='@json($images)'>
              <span class="text-cyan-300">View</span>
            </button>

            <button class="flex-1 border border-gray-700 rounded-lg px-3 py-2 text-sm hover:bg-gray-700/50 transition-all duration-300 hover:border-orange-500/30 propertyEditBtn"
              data-id="{{ $property->property_id }}"
              data-owner_name="{{ $property->owner_name }}"
              data-rental_type="{{ $property->rental_type ?? '' }}"
              data-property_type="{{ $property->property_type }}"
              data-apartment="{{ $property->apartment }}"
              data-description="{{ $property->description }}"
              data-location="{{ $property->location }}"
              data-price="{{ $property->price }}"
              data-bedrooms="{{ $property->bedrooms }}"
              data-bathrooms="{{ $property->bathrooms }}"
              data-area="{{ $property->area }}"
              data-status="{{ $property->status }}"
              data-latitude="{{ $property->latitude }}"
              data-longitude="{{ $property->longitude }}"
              data-images='@json($images)'>
              <span class="text-orange-300">Edit</span>
            </button>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  
  <!-- Pagination Links -->
  @if($properties->hasPages())
    <div class="mt-8 flex justify-center">
      <div class="inline-flex items-center space-x-1 bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-lg px-4 py-2">
        {{-- Previous Page Link --}}
        @if ($properties->onFirstPage())
          <span class="px-3 py-1 text-gray-500 cursor-not-allowed">&laquo;</span>
        @else
          <a href="{{ $properties->previousPageUrl() }}" class="px-3 py-1 text-cyan-300 hover:text-cyan-100 transition-colors">&laquo;</a>
        @endif

        {{-- Pagination Elements --}}
        @for ($i = 1; $i <= $properties->lastPage(); $i++)
          @if ($i == $properties->currentPage())
            <span class="px-3 py-1 bg-cyan-600/30 text-cyan-300 rounded">{{ $i }}</span>
          @else
            <a href="{{ $properties->url($i) }}" class="px-3 py-1 text-gray-300 hover:text-cyan-300 transition-colors">{{ $i }}</a>
          @endif
        @endfor

        {{-- Next Page Link --}}
        @if ($properties->hasMorePages())
          <a href="{{ $properties->nextPageUrl() }}" class="px-3 py-1 text-cyan-300 hover:text-cyan-100 transition-colors">&raquo;</a>
        @else
          <span class="px-3 py-1 text-gray-500 cursor-not-allowed">&raquo;</span>
        @endif
      </div>
    </div>
  @endif
</main>

<x-Owner.showproperties-modal />

<x-Owner.editproperties-modal />

{{-- JS Fix --}}
<script>
// Store initialized Swipers
const initializedSwipers = new Map();

// Function to initialize Swiper for a specific element
function initializeSwiper(swiperEl) {
  const propertyId = swiperEl.dataset.propertyId;
  
  // Check if already initialized
  if (initializedSwipers.has(propertyId)) {
    return initializedSwipers.get(propertyId);
  }
  
  const slides = swiperEl.querySelectorAll(".swiper-slide").length;
  
  // Create Swiper instance with enhanced autoplay settings
  const swiper = new Swiper(swiperEl, {
    loop: slides > 1,
    autoplay: slides > 1 ? {
      delay: 3000, // 3 seconds delay for better viewing
      disableOnInteraction: false, // Continue autoplay after user interaction
      pauseOnMouseEnter: true, // Pause when hovering
      reverseDirection: false
    } : false,
    effect: 'slide', // Smooth slide transition
    speed: 600, // Transition speed
    pagination: {
      el: swiperEl.querySelector(".swiper-pagination"),
      clickable: true,
      dynamicBullets: true,
      dynamicMainBullets: 3
    },
    // Enhanced touch and mouse interactions
    touchRatio: 1,
    touchAngle: 45,
    grabCursor: true,
    // Smooth transitions
    watchSlidesProgress: true,
    watchSlidesVisibility: true,
  });
  
  // Ensure autoplay resumes after mouse interaction
  if (slides > 1) {
    swiperEl.addEventListener('mouseenter', () => {
      swiper.autoplay.stop();
    });
    
    swiperEl.addEventListener('mouseleave', () => {
      swiper.autoplay.start();
    });
  }
  
  // Store reference
  initializedSwipers.set(propertyId, swiper);
  return swiper;
}

// Initialize visible Swipers only
function initializeVisibleSwipers() {
  const swipers = document.querySelectorAll(".mySwiper");
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        initializeSwiper(entry.target);
        // No need to observe anymore after initialization
        observer.unobserve(entry.target);
      }
    });
  }, {
    rootMargin: "50px" // Load slightly before coming into view
  });
  
  swipers.forEach(swiper => {
    observer.observe(swiper);
  });
}

// Add error handling to all images
function addImageErrorHandling() {
  // Add error handling to existing images
  document.querySelectorAll('img').forEach(img => {
    img.addEventListener('error', function() {
      // Set a placeholder image or hide the image
      this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=';
      this.classList.add('bg-gray-700');
    });
  });
}

// Check if variables are already declared
if (typeof window.currentPropertyId === 'undefined') {
  window.currentPropertyId = null;
}

if (typeof window.currentImages === 'undefined') {
  window.currentImages = [];
}

// Open Add More Images Modal
function openAddMoreImagesModal(button) {
  window.currentPropertyId = button.dataset.propertyId;
  const apartmentName = button.dataset.apartment;
  
  // Safely parse images data
  try {
    window.currentImages = JSON.parse(button.dataset.currentImages || '[]');
  } catch (e) {
    console.error('Error parsing images data:', e);
    window.currentImages = [];
  }
  
  // Set property name
  document.getElementById('modalPropertyName').textContent = apartmentName;
  
  // Show current images
  displayCurrentImages();
  
  // Reset new images input
  document.getElementById('newImagesInput').value = '';
  document.getElementById('newImagesPreview').classList.add('hidden');
  document.getElementById('uploadNewImagesBtn').disabled = true;
  
  // Show modal
  document.getElementById('addMoreImagesModal').classList.remove('hidden');
}

// Close Add More Images Modal
function closeAddMoreImagesModal() {
  const modal = document.getElementById('addMoreImagesModal');
  if (modal) {
    modal.classList.add('hidden');
  }
  window.currentPropertyId = null;
  window.currentImages = [];
}

// Display current images
function displayCurrentImages() {
  const container = document.getElementById('currentImagesPreview');
  if (!container) return;
  
  container.innerHTML = '';
  
  if (window.currentImages.length === 0) {
    container.innerHTML = '<p class="text-gray-500 text-sm col-span-3 text-center">No images yet</p>';
    return;
  }
  
  const baseUrl = '/uploads/';
  window.currentImages.forEach((image, index) => {
    // Handle both cases - with and without 'uploads/' prefix
    let imageUrl;
    if (typeof image === 'string') {
      if (image.startsWith('uploads/')) {
        // Already has uploads prefix
        imageUrl = baseUrl + image;
      } else {
        // Add uploads prefix
        imageUrl = baseUrl + 'uploads/' + image;
      }
    } else {
      // Handle object format
      imageUrl = baseUrl + (image.path || image.url || JSON.stringify(image));
    }
    
    console.log("Add more images - Base URL:", baseUrl);
    console.log("Add more images - Image path:", image);
    console.log("Add more images - Generated URL:", imageUrl);
    const div = document.createElement('div');
    div.className = 'relative group';
    div.innerHTML = `
      <img src="${imageUrl}" alt="Image ${index + 1}" 
           class="w-full h-16 object-cover rounded border">
        <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded flex items-center justify-center">
          <span class="text-white text-xs">#${index + 1}</span>
        </div>
      `;
      container.appendChild(div);
    });
  }

// Handle new images selection
function handleNewImagesSelection() {
  const inputElement = document.getElementById('newImagesInput');
  if (!inputElement) return;
  
  inputElement.addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    const uploadBtn = document.getElementById('uploadNewImagesBtn');
    const previewContainer = document.getElementById('newImagesPreview');
    const gridContainer = document.getElementById('newImagesGrid');
    
    if (!uploadBtn || !previewContainer || !gridContainer) return;
    
    if (files.length === 0) {
      previewContainer.classList.add('hidden');
      uploadBtn.disabled = true;
      return;
    }
    
    // Show preview section
    previewContainer.classList.remove('hidden');
    uploadBtn.disabled = false;
    
    // Clear previous previews
    gridContainer.innerHTML = '';
    
    files.forEach((file, index) => {
      const reader = new FileReader();
      reader.onload = function(e) {
        const div = document.createElement('div');
        div.className = 'relative group';
        div.innerHTML = `
          <img src="${e.target.result}" alt="New Image ${index + 1}" 
               class="w-full h-16 object-cover rounded border">
          <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded flex items-center justify-center">
            <span class="text-white text-xs">New #${index + 1}</span>
          </div>
        `;
        gridContainer.appendChild(div);
      };
      reader.readAsDataURL(file);
    });
  });
}

// Upload new images
function handleUploadNewImages() {
  const uploadBtn = document.getElementById('uploadNewImagesBtn');
  if (!uploadBtn) return;
  
  uploadBtn.addEventListener('click', function() {
    const filesInput = document.getElementById('newImagesInput');
    if (!filesInput) return;
    
    const files = filesInput.files;
    
    if (!files.length || !window.currentPropertyId) {
      alert('Please select images and property.');
      return;
    }
    
    // Disable button during upload
    this.disabled = true;
    this.textContent = 'Uploading...';
    
    const formData = new FormData();
    
    // Add all selected files
    Array.from(files).forEach((file, index) => {
      formData.append(`new_images[${index}]`, file);
    });
    
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    if (!csrfTokenMeta) {
      console.error('CSRF token not found');
      this.disabled = false;
      this.textContent = 'Add Images';
      return;
    }
    
    formData.append('property_id', window.currentPropertyId);
    formData.append('_token', csrfTokenMeta.getAttribute('content'));
    
    fetch('/add-more-images', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(`Successfully added ${files.length} image(s)!`);
        closeAddMoreImagesModal();
        // Reload page to show new images
        location.reload();
      } else {
        alert('Error: ' + (data.message || 'Failed to add images'));
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Network error occurred while uploading images.');
    })
    .finally(() => {
      // Re-enable button
      this.disabled = false;
      this.textContent = 'Add Images';
    });
  });
}

// Initialize when DOM is loaded
document.addEventListener("DOMContentLoaded", function() {
  initializeVisibleSwipers();
  addImageErrorHandling();

  // View Button Listener
  document.querySelectorAll(".viewBtn").forEach(btn => {
    btn.addEventListener("click", () => {
      console.log("View data:", btn.dataset);
    });
  });

  // Edit Button Listener
  document.querySelectorAll(".propertyEditBtn").forEach(btn => {
    btn.addEventListener("click", () => {
      console.log("Edit data:", btn.dataset);
    });
  });
  
  // Add More Images Button Listener
  document.querySelectorAll(".addMoreImagesBtn").forEach(btn => {
    btn.addEventListener("click", () => {
      openAddMoreImagesModal(btn);
    });
  });
  
  // Initialize image handling functions
  handleNewImagesSelection();
  handleUploadNewImages();
});
</script>