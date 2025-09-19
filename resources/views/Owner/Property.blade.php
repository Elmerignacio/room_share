<x-layout />
<x-Owner.sidebar />

<meta name="csrf-token" content="{{ csrf_token() }}">

<main class="flex-1 p-6 md:p-10 overflow-y-auto">

  <x-header :user-data="$userData" />

  <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 mt-6">
    <div>
      <h1 class="text-2xl font-bold">My Properties</h1>
      <p class="text-gray-500">Manage all your apartment listings</p>
    </div>
    <div class="flex items-center space-x-2 mt-4 md:mt-0">
      <button onclick="openAddProperties()" 
        class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md flex items-center">
        ➕ <span class="ml-1">Add New Property</span>
      </button>
    </div>
  </div>

  <x-Owner.addproperties-modal />

  <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 space-y-2 md:space-y-0">
    <input type="text" placeholder="Search properties..."
           class="w-full md:w-1/2 border rounded-md px-4 py-2 focus:ring focus:ring-teal-200">
    <button class="flex items-center border px-4 py-2 rounded-md hover:bg-gray-50">
      ⚙️ <span class="ml-1">Filters</span>
    </button>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($properties as $property)
      <div class="bg-white rounded-lg shadow-md overflow-hidden relative">

        @if(!empty($property->images) && count($property->images) > 0)
          <div class="swiper mySwiper w-full h-60 rounded-lg overflow-hidden relative group">
            <div class="swiper-wrapper">
              @foreach($property->images as $image)
                <div class="swiper-slide flex items-center justify-center bg-gray-100">
                  <img src="{{ asset($image) }}"
                       class="h-full w-full object-cover transition-transform duration-300"
                       alt="{{ $property->apartment }}">
                </div>
              @endforeach
            </div>
            
            <!-- Enhanced pagination with better visibility -->
            <div class="swiper-pagination !bottom-4 !z-10"></div>
            
            <!-- Image count indicator and status display -->
            @if(count($property->images) > 1)
              <div class="absolute top-3 left-3 bg-black bg-opacity-60 text-white px-2 py-1 rounded-md text-xs font-medium z-10">
                {{ count($property->images) }} photos
              </div>
            @endif
            
            <!-- Status indicator -->
            @if($property->status)
              <div class="absolute top-3 right-3 
                  @if($property->status == 'Active') bg-teal-600
                  @elseif($property->status == 'Inactive') bg-gray-400
                  @elseif($property->status == 'Pending') bg-red-600
                  @elseif($property->status == 'available') bg-blue-500
                  @endif
                  text-white text-xs px-2 py-1 rounded-md font-medium z-10">
                  {{ $property->status }}
              </div>
            @endif
          </div>
        @else
          <div class="h-60 flex items-center justify-center text-gray-400 bg-gray-100 rounded-lg">
            <div class="text-center">
              <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <p class="text-sm font-medium">No Images</p>
            </div>
          </div>
        @endif

        <div class="p-4">
          <h3 class="font-semibold">{{ $property->apartment }}</h3>
          <ul class="space-y-2 text-sm text-gray-600">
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

          <div class="flex mt-3 space-x-2">
            {{-- View Button --}}
            <button class="flex-1 border rounded px-3 py-1 text-sm hover:bg-gray-50 viewBtn"
              data-id="{{ $property->id }}"
              data-email="{{ $property->email }}"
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
              data-images='@json($property->images)'>
              View
            </button>

            <button class="flex-1 border rounded px-3 py-1 text-sm hover:bg-gray-50 propertyEditBtn"
              data-id="{{ $property->id }}"
              data-email="{{ $property->email }}"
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
              data-images='@json($property->images)'>
              Edit
            </button>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</main>

<x-Owner.showproperties-modal />

@foreach($properties as $property)
  <x-Owner.editproperties-modal :property="$property" :images="$property->images" />
@endforeach

{{-- JS Fix --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
  // Enhanced Swiper per property with better autoplay
  document.querySelectorAll(".mySwiper").forEach(swiperEl => {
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
  });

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
});

// Global variables for add more images
let currentPropertyId = null;
let currentImages = [];

// Open Add More Images Modal
function openAddMoreImagesModal(button) {
  currentPropertyId = button.dataset.propertyId;
  const apartmentName = button.dataset.apartment;
  currentImages = JSON.parse(button.dataset.currentImages || '[]');
  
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
  document.getElementById('addMoreImagesModal').classList.add('hidden');
  currentPropertyId = null;
  currentImages = [];
}

// Display current images
function displayCurrentImages() {
  const container = document.getElementById('currentImagesPreview');
  container.innerHTML = '';
  
  if (currentImages.length === 0) {
    container.innerHTML = '<p class="text-gray-500 text-sm col-span-3 text-center">No images yet</p>';
    return;
  }
  
  const baseUrl = '/uploads/';
  currentImages.forEach((image, index) => {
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
document.getElementById('newImagesInput').addEventListener('change', function(e) {
  const files = Array.from(e.target.files);
  const uploadBtn = document.getElementById('uploadNewImagesBtn');
  const previewContainer = document.getElementById('newImagesPreview');
  const gridContainer = document.getElementById('newImagesGrid');
  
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

// Upload new images
document.getElementById('uploadNewImagesBtn').addEventListener('click', function() {
  const files = document.getElementById('newImagesInput').files;
  
  if (!files.length || !currentPropertyId) {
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
  
  formData.append('property_id', currentPropertyId);
  formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
  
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
</script>
