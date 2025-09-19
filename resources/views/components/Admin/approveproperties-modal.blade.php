<div id="editModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex justify-center items-center z-50 p-4 hidden transition-all duration-300 overflow-y-auto">
  <div class="bg-gradient-to-br from-white to-gray-50 w-full max-w-md md:max-w-4xl lg:max-w-5xl rounded-3xl shadow-2xl overflow-hidden relative border border-gray-100 transform transition-all duration-300 scale-95 hover:scale-100 my-8 max-h-[90vh] overflow-y-auto">

    <!-- Enhanced Header Image Gallery -->
    <div class="relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent z-10"></div>
      
      <!-- Image Gallery Container -->
      <div id="modalImageGallery" class="relative">
        <!-- Main Image Display -->
        <div id="modalMainImageContainer" class="relative">
          <img id="editModalImage" src="https://via.placeholder.com/600x300" alt="Property Image" 
               class="w-full h-56 md:h-80 lg:h-96 object-cover transition-transform duration-500 hover:scale-105">
          
          <!-- Navigation Arrows -->
          <button id="prevImageBtn" 
                  class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white rounded-full p-2 transition-all duration-300 z-20 opacity-0 pointer-events-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </button>
          
          <button id="nextImageBtn" 
                  class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white rounded-full p-2 transition-all duration-300 z-20 opacity-0 pointer-events-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </button>
          
          <!-- Image Counter -->
          <div id="imageCounter" 
               class="absolute bottom-4 left-4 bg-black/60 text-white px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm z-20 opacity-0">
            <span id="currentImageIndex">1</span> / <span id="totalImages">1</span>
          </div>
        </div>
        
        <!-- Thumbnail Strip -->
        <div id="thumbnailStrip" class="absolute bottom-0 left-0 right-0 p-4 opacity-0 pointer-events-none transition-opacity duration-300">
          <div class="flex space-x-2 overflow-x-auto scrollbar-hide">
            <!-- Thumbnails will be populated by JavaScript -->
          </div>
        </div>
      </div>
      
      <!-- No Images Placeholder -->
      <div id="noImagesPlaceholder" class="hidden w-full h-56 md:h-80 lg:h-96 bg-gray-200 flex items-center justify-center">
        <div class="text-center text-gray-500">
          <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
          <p class="text-lg font-medium">No Images Available</p>
          <p class="text-sm">This property doesn't have any images yet</p>
        </div>
      </div>
    </div>

    <!-- Enhanced Content -->
    <div class="p-6 md:p-8 lg:p-10">
      <!-- Enhanced Title + Status -->
      <div class="flex justify-between items-start mb-4">
        <h2 id="editModalName" class="text-xl md:text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent"></h2>
        <span id="editModalStatus" class="px-4 py-2 rounded-xl text-xs md:text-sm font-semibold shadow-md"></span>
      </div>

      <!-- Enhanced Property Status -->
      <p class="text-sm text-gray-600 mb-5 flex items-center gap-2">
        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Review property details and update status.
      </p>

      <!-- Enhanced Property Details & Rental Info -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8 mb-8">
        <!-- Enhanced Property Details -->
        <div class="lg:col-span-2">
          <h3 class="flex items-center gap-2 text-lg md:text-xl font-bold text-gray-800 mb-4">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            Property Details
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-emerald-50 to-white rounded-xl border border-emerald-100 hover:shadow-md transition-shadow">
              <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-500 uppercase tracking-wide font-medium">Landlord</div>
                <span id="editModalLandlord" class="font-semibold text-gray-800"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-white rounded-xl border border-blue-100 hover:shadow-md transition-shadow">
              <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-500 uppercase tracking-wide font-medium">Location</div>
                <span id="editModalLocation" class="font-semibold text-gray-800"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-purple-50 to-white rounded-xl border border-purple-100 hover:shadow-md transition-shadow">
              <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-500 uppercase tracking-wide font-medium">Rental Type</div>
                <span id="editModalRental_Type" class="font-semibold text-gray-800"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-indigo-50 to-white rounded-xl border border-indigo-100 hover:shadow-md transition-shadow">
              <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-500 uppercase tracking-wide font-medium">Property Type</div>
                <span id="editModalProperty_Type" class="font-semibold text-gray-800"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-cyan-50 to-white rounded-xl border border-cyan-100 hover:shadow-md transition-shadow">
              <div class="w-10 h-10 bg-cyan-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-500 uppercase tracking-wide font-medium">Bedrooms</div>
                <span id="editModalBedrooms" class="font-semibold text-gray-800"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-orange-50 to-white rounded-xl border border-orange-100 hover:shadow-md transition-shadow">
              <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-500 uppercase tracking-wide font-medium">Bathrooms</div>
                <span id="editModalBathrooms" class="font-semibold text-gray-800"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-yellow-50 to-white rounded-xl border border-yellow-100 hover:shadow-md transition-shadow">
              <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-500 uppercase tracking-wide font-medium">Area</div>
                <span id="editModalArea" class="font-semibold text-gray-800"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-white rounded-xl border border-green-100 hover:shadow-md transition-shadow">
              <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-500 uppercase tracking-wide font-medium">Price</div>
                <span id="editModalPrice" class="font-semibold text-gray-800"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Enhanced Rental Info -->
        <div class="lg:col-span-1">
          <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 md:p-8 rounded-2xl text-center border border-green-100 h-full flex flex-col justify-center">
            <div class="w-16 h-16 md:w-20 md:h-20 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 md:w-10 md:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
              </svg>
            </div>
            <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-3">Rental Rate</h3>
            <p id="editModalPriceDisplay" class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent mb-2"></p>
            <p id="editModalPriceType" class="text-sm text-gray-600">Per Month</p>
          </div>
        </div>
      </div>

      <!-- Enhanced Action Buttons -->
      <div class="border-t border-gray-200 pt-6">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 md:p-8 rounded-2xl border border-blue-100">
          <h3 class="flex items-center gap-2 text-lg md:text-xl font-bold text-gray-800 mb-3">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Property Status
          </h3>
          <p class="text-sm md:text-base text-gray-600 mb-6">
            Update the property status to make it available for clients or set it back to pending.
          </p>
          <div class="flex flex-col sm:flex-row gap-4">
            <input type="hidden" id="editModalId">
            <button type="button" id="closeEditModal" onclick="document.getElementById('editModal').classList.add('hidden')" 
                    class="flex-1 flex items-center justify-center gap-2 px-6 py-3 md:px-8 md:py-4 bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 text-gray-700 font-semibold rounded-xl transition-all duration-300 hover:scale-105 hover:shadow-lg">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
              Close
            </button>
            <button type="button" id="approveBtn" 
                class="flex-1 flex items-center justify-center gap-2 px-6 py-3 md:px-8 md:py-4 bg-gradient-to-r from-teal-600 to-green-600 hover:from-teal-700 hover:to-green-700 text-white font-semibold rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              Approve
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Enhanced Scrollbar Styling -->
<style>
  .scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
  
  .scrollbar-hide::-webkit-scrollbar {
    display: none;
  }
</style>

<meta name="csrf-token" content="{{ csrf_token() }}">

<x-successmodalforall/>

<div id="confirmModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-lg text-center">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Are you sure you want to continue?</h2>
    <div class="flex justify-center gap-4">
      <button id="confirmBtn"
              class="px-4 py-2 bg-teal-700 hover:bg-teal-800 text-white font-medium rounded-lg transition">
        Yes
      </button>
      <button id="cancelBtn"
              class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded-lg transition">
        Cancel
      </button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    try {
        const rows = document.querySelectorAll('.propertyRow');
        const modal = document.getElementById('editModal');
        
        // Image gallery elements
        const modalImage = document.getElementById('editModalImage');
        const modalImageGallery = document.getElementById('modalImageGallery');
        const modalMainImageContainer = document.getElementById('modalMainImageContainer');
        const noImagesPlaceholder = document.getElementById('noImagesPlaceholder');
        const prevImageBtn = document.getElementById('prevImageBtn');
        const nextImageBtn = document.getElementById('nextImageBtn');
        const imageCounter = document.getElementById('imageCounter');
        const currentImageIndex = document.getElementById('currentImageIndex');
        const totalImages = document.getElementById('totalImages');
        const thumbnailStrip = document.getElementById('thumbnailStrip');
        
        const approveBtn = document.getElementById('approveBtn');

        const confirmModal = document.getElementById('confirmModal');
        const confirmBtn = document.getElementById('confirmBtn');
        const cancelBtn = document.getElementById('cancelBtn');

        let currentImages = [];
        let currentImageIdx = 0;

        if (!modal || !modalImage || !approveBtn || !confirmModal || !confirmBtn || !cancelBtn) {
            console.log('Modal elements check: Some elements not found, modal functionality may be limited');
            return;
        }

        // Initialize image gallery
        function initImageGallery(images) {
            currentImages = images || [];
            currentImageIdx = 0;
            
            if (currentImages.length === 0) {
                // Show no images placeholder
                modalMainImageContainer.classList.add('hidden');
                noImagesPlaceholder.classList.remove('hidden');
                return;
            }
            
            // Show main image container
            modalMainImageContainer.classList.remove('hidden');
            noImagesPlaceholder.classList.add('hidden');
            
            // Update total images count
            totalImages.textContent = currentImages.length;
            
            // Show/hide navigation elements based on image count
            if (currentImages.length > 1) {
                prevImageBtn.classList.remove('opacity-0', 'pointer-events-none');
                nextImageBtn.classList.remove('opacity-0', 'pointer-events-none');
                imageCounter.classList.remove('opacity-0');
                thumbnailStrip.classList.remove('opacity-0', 'pointer-events-none');
                
                // Create thumbnails
                createThumbnails();
            } else {
                prevImageBtn.classList.add('opacity-0', 'pointer-events-none');
                nextImageBtn.classList.add('opacity-0', 'pointer-events-none');
                imageCounter.classList.add('opacity-0');
                thumbnailStrip.classList.add('opacity-0', 'pointer-events-none');
            }
            
            // Display first image
            displayImage(0);
        }
        
        // Display specific image
        function displayImage(index) {
            if (index < 0 || index >= currentImages.length) return;
            
            currentImageIdx = index;
            currentImageIndex.textContent = index + 1;
            
            const imagePath = currentImages[index];
            // Handle both string paths and array elements
            // Images are stored with 'uploads/' prefix, so we just need to prepend the asset path
            const imageUrl = typeof imagePath === 'string' 
                ? (imagePath.startsWith('http') ? imagePath : `{{ asset('') }}${imagePath}`)
                : (imagePath.url || `{{ asset('') }}${(imagePath.path || imagePath)}`);
                
            modalImage.src = imageUrl;
            
            // Update thumbnail selection
            updateThumbnailSelection();
        }
        
        // Create thumbnail strip
        function createThumbnails() {
            const thumbnailContainer = thumbnailStrip.querySelector('.flex');
            thumbnailContainer.innerHTML = '';
            
            currentImages.forEach((image, index) => {
                // Images are stored with 'uploads/' prefix, so we just need to prepend the asset path
                const imageUrl = typeof image === 'string' 
                    ? (image.startsWith('http') ? image : `{{ asset('') }}${image}`)
                    : (image.url || `{{ asset('') }}${(image.path || image)}`);
                    
                const thumbnail = document.createElement('div');
                thumbnail.className = 'flex-shrink-0 w-16 h-12 rounded-lg overflow-hidden cursor-pointer border-2 border-transparent hover:border-white transition-all duration-300 thumbnail';
                thumbnail.dataset.index = index;
                
                thumbnail.innerHTML = `
                    <img src="${imageUrl}" alt="Thumbnail ${index + 1}" class="w-full h-full object-cover">
                `;
                
                thumbnail.addEventListener('click', () => {
                    displayImage(index);
                });
                
                thumbnailContainer.appendChild(thumbnail);
            });
        }
        
        // Update thumbnail selection
        function updateThumbnailSelection() {
            const thumbnails = thumbnailStrip.querySelectorAll('.thumbnail');
            thumbnails.forEach((thumb, index) => {
                if (index === currentImageIdx) {
                    thumb.classList.add('border-white', 'scale-110');
                    thumb.classList.remove('border-transparent');
                } else {
                    thumb.classList.remove('border-white', 'scale-110');
                    thumb.classList.add('border-transparent');
                }
            });
        }
        
        // Navigation functions
        function showPreviousImage() {
            const newIndex = currentImageIdx > 0 ? currentImageIdx - 1 : currentImages.length - 1;
            displayImage(newIndex);
        }
        
        function showNextImage() {
            const newIndex = currentImageIdx < currentImages.length - 1 ? currentImageIdx + 1 : 0;
            displayImage(newIndex);
        }
        
        // Event listeners for navigation
        prevImageBtn.addEventListener('click', showPreviousImage);
        nextImageBtn.addEventListener('click', showNextImage);
        
        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (!modal.classList.contains('hidden')) {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    showPreviousImage();
                } else if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    showNextImage();
                }
            }
        });

        rows.forEach(row => {
            row.addEventListener('click', function () {
                try {
                    rows.forEach(r => r.classList.remove('bg-blue-100'));
                    this.classList.add('bg-blue-100');

                    // Parse images data
                    let images = [];
                    try {
                        // Handle different image data formats
                        if (this.dataset.images) {
                            const imageData = this.dataset.images.trim();
                            if (imageData.startsWith('[') && imageData.endsWith(']')) {
                                // JSON array
                                images = JSON.parse(imageData);
                            } else if (imageData.startsWith('{') && imageData.endsWith('}')) {
                                // JSON object
                                const imageObj = JSON.parse(imageData);
                                images = Array.isArray(imageObj) ? imageObj : [imageObj];
                            } else if (imageData !== '') {
                                // Single image path
                                images = [imageData];
                            }
                        }
                        // Fallback to image data if images is not available
                        else if (this.dataset.image) {
                            const imageData = this.dataset.image.trim();
                            if (imageData !== '') {
                                images = [imageData];
                            }
                        }
                        
                        // Process images to ensure they are in the correct format
                        // Images should already have the 'uploads/' prefix from the database
                        images = images.map(img => {
                            if (typeof img === 'string') {
                                // If it's already a path with 'uploads/' prefix, return as is
                                return img;
                            } else if (img && typeof img === 'object') {
                                // If it's an object, extract the path
                                return img.path || img.url || JSON.stringify(img);
                            }
                            return img;
                        });
                    } catch (e) {
                        console.error('Error parsing images:', e);
                        images = [];
                    }

                    // Initialize image gallery
                    initImageGallery(images);

                    document.getElementById('editModalId').value = this.dataset.id || '';
                    document.getElementById('editModalLandlord').textContent = this.dataset.owner_name || '';
                    document.getElementById('editModalName').textContent = this.dataset.apartment || '';
                    document.getElementById('editModalLocation').textContent = this.dataset.location || '';
                    document.getElementById('editModalRental_Type').textContent = this.dataset.rental_type || '';
                    document.getElementById('editModalProperty_Type').textContent = this.dataset.property_type || '';
                    
                    // Handle pricing display based on rental type
                    const price = parseFloat(this.dataset.price) || 0;
                    const rentalType = this.dataset.rental_type || "";
                    const priceTypeElement = document.getElementById('editModalPriceType');
                    
                    if (rentalType === "Daily rentals") {
                        // For daily rentals, show daily rate only
                        const dailyRate = price / 30;
                        document.getElementById('editModalPrice').textContent = '₱' + dailyRate.toFixed(2) + '/night';
                        document.getElementById('editModalPriceDisplay').textContent = '₱' + dailyRate.toFixed(2);
                        if (priceTypeElement) {
                            priceTypeElement.textContent = 'Per Night';
                        }
                    } else {
                        // For other rental types, show monthly rate
                        document.getElementById('editModalPrice').textContent = '₱' + price.toFixed(2);
                        document.getElementById('editModalPriceDisplay').textContent = '₱' + price.toFixed(2);
                        if (priceTypeElement) {
                            priceTypeElement.textContent = 'Per Month';
                        }
                    }
                    
                    document.getElementById('editModalBedrooms').textContent = this.dataset.bedrooms || '';
                    document.getElementById('editModalBathrooms').textContent = this.dataset.bathrooms || '';
                    document.getElementById('editModalArea').textContent = this.dataset.area || '';
                    document.getElementById('editModalStatus').textContent = this.dataset.status || '';

                    // Status color
                    const statusElement = document.getElementById('editModalStatus');
                    statusElement.className = "px-4 py-2 rounded-xl text-xs md:text-sm font-semibold shadow-md"; 
                    if (statusElement.textContent === "Pending") {
                        statusElement.classList.add("bg-red-600", "text-white");
                    } else if (statusElement.textContent.toLowerCase() === "available") {
                        statusElement.classList.add("bg-blue-500", "text-white");
                    } else {
                        statusElement.classList.add("bg-gray-400", "text-white");
                    }

                    // Set button state based on current status
                    if (this.dataset.status === 'available') {
                        approveBtn.innerHTML = `
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                            </svg>
                            Revoke Approval
                        `;
                        approveBtn.classList.add('bg-red-500', 'hover:bg-red-600');
                        approveBtn.classList.remove('bg-teal-700', 'hover:bg-teal-800');
                    } else {
                        approveBtn.innerHTML = `
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Approve
                        `;
                        approveBtn.classList.add('bg-teal-700', 'hover:bg-teal-800');
                        approveBtn.classList.remove('bg-red-500', 'hover:bg-red-600');
                    }

                    modal.classList.remove('hidden');
                } catch (error) {
                    console.error('Error in row click handler:', error);
                }
            });
        });

        approveBtn.addEventListener('click', function () {
            try {
                const currentStatus = document.getElementById('editModalStatus').textContent;
                let newStatus = currentStatus === 'available' ? 'Pending' : 'available';

                confirmModal.classList.remove('hidden');
                const confirmTitle = confirmModal.querySelector('h2');
                if (confirmTitle) {
                    confirmTitle.innerText = newStatus === 'available'
                        ? 'Are you sure you want to approve this property?'
                        : 'Are you sure you want to revoke approval?';
                }

                confirmBtn.onclick = function () {
                    try {
                        let id = document.getElementById('editModalId').value;

                        if (!id) {
                            console.error('No property ID found');
                            return;
                        }

                        fetch(`/properties/approve/${id}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ status: newStatus })
                        })
                        .then(res => {
                            if (!res.ok) {
                                throw new Error(`HTTP error! status: ${res.status}`);
                            }
                            return res.json();
                        })
                        .then(data => {
                            confirmModal.classList.add('hidden');
                            if (data.success) {
                                document.getElementById('editModalStatus').textContent = newStatus;

                                if (newStatus === 'available') {
                                    approveBtn.innerHTML = `
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                                        </svg>
                                        Revoke Approval
                                    `;
                                    approveBtn.classList.remove('bg-teal-600', 'hover:bg-teal-700');
                                    approveBtn.classList.add('bg-red-500', 'hover:bg-red-600');
                                } else {
                                    approveBtn.innerHTML = `
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Approve
                                    `;
                                    approveBtn.classList.add('bg-teal-700', 'hover:bg-teal-800');
                                    approveBtn.classList.remove('bg-red-500', 'hover:bg-red-600');
                                }

                                // Update status display color
                                const statusElement = document.getElementById('editModalStatus');
                                statusElement.className = "px-4 py-2 rounded-xl text-xs md:text-sm font-semibold shadow-md"; 
                                if (newStatus === "Pending") {
                                    statusElement.classList.add("bg-red-600", "text-white");
                                } else if (newStatus.toLowerCase() === "available") {
                                    statusElement.classList.add("bg-blue-500", "text-white");
                                } else {
                                    statusElement.classList.add("bg-gray-400", "text-white");
                                }

                                // Show success modal if it exists
                                const successModal = document.getElementById('successModal');
                                const successTitle = document.getElementById('successTitle');
                                const successMessage = document.getElementById('successMessage');
                                
                                if (successModal && successTitle && successMessage) {
                                    successModal.classList.remove('hidden');
                                    successTitle.innerText = newStatus === 'available'
                                        ? "Property Approved"
                                        : "Approval Revoked";
                                    successMessage.innerText = newStatus === 'available'
                                        ? "The property is now marked as Available."
                                        : "The property's approval has been revoked.";
                                } else {
                                    // Fallback notification
                                    console.log('Property status updated successfully:', newStatus);
                                }
                                
                                // Remove the automatic refresh - let user manually close the modal
                                // setTimeout(() => {
                                //     modal.classList.add('hidden');
                                //     location.reload();
                                // }, 2000);
                            } else {
                                console.error('Server error:', data.message || 'Unknown error');
                                // Show error in success modal instead of alert
                                const successModal = document.getElementById('successModal');
                                const successTitle = document.getElementById('successTitle');
                                const successMessage = document.getElementById('successMessage');
                                
                                if (successModal && successTitle && successMessage) {
                                    successModal.classList.remove('hidden');
                                    successTitle.innerText = "Error";
                                    successMessage.innerText = data.message || 'Something went wrong! Please try again.';
                                } else {
                                    console.log('Error: Something went wrong! Please try again.');
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            confirmModal.classList.add('hidden');
                            
                            // Show error in success modal instead of alert
                            const successModal = document.getElementById('successModal');
                            const successTitle = document.getElementById('successTitle');
                            const successMessage = document.getElementById('successMessage');
                            
                            if (successModal && successTitle && successMessage) {
                                successModal.classList.remove('hidden');
                                successTitle.innerText = "Connection Error";
                                successMessage.innerText = 'Network error occurred. Please check your connection and try again.';
                            } else {
                                console.log('Network error occurred. Please check your connection and try again.');
                            }
                        });
                    } catch (error) {
                        console.error('Error in confirm button handler:', error);
                        confirmModal.classList.add('hidden');
                    }
                };
            } catch (error) {
                console.error('Error in approve button handler:', error);
            }
        });

        cancelBtn.addEventListener('click', function () {
            try {
                confirmModal.classList.add('hidden');
            } catch (error) {
                console.error('Error in cancel button handler:', error);
            }
        });

        // Close modal handlers
        const closeModalBtn = document.getElementById('closeEditModal');
        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', function () {
                try {
                    modal.classList.add('hidden');
                    rows.forEach(r => r.classList.remove('bg-blue-100'));
                } catch (error) {
                    console.error('Error in close modal handler:', error);
                }
            });
        }

        // Close modal when clicking outside
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                try {
                    modal.classList.add('hidden');
                    rows.forEach(r => r.classList.remove('bg-blue-100'));
                } catch (error) {
                    console.error('Error in outside click handler:', error);
                }
            }
        });
        
    } catch (error) {
        console.error('Error initializing approval modal:', error);
    }
});
</script>