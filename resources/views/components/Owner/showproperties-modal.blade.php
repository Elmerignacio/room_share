<div id="apartmentModal" class="fixed inset-0 bg-black/80 backdrop-blur-xl flex justify-center items-center z-50 p-4 hidden transition-all duration-300 overflow-y-auto" data-asset-path="{{ asset('') }}">
  <div class="bg-gradient-to-br from-gray-900 to-gray-800 w-full max-w-md md:max-w-4xl lg:max-w-5xl rounded-3xl shadow-2xl overflow-hidden relative border border-cyan-500/30 transform transition-all duration-300 scale-95 hover:scale-100 my-8 max-h-[90vh] overflow-y-auto backdrop-blur-lg">

    <!-- Enhanced Header Image Gallery -->
    <div class="relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent z-10"></div>
      
      <!-- Image Gallery Container -->
      <div id="modalImageGallery" class="relative">
        <!-- Main Image Display -->
        <div id="modalMainImageContainer" class="relative group">
          <img id="modalImage" src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=" alt="Property Image" 
               class="w-full h-56 md:h-80 lg:h-96 object-cover transition-transform duration-700 hover:scale-110">
          
          <!-- Navigation Arrows -->
          <button id="prevImageBtn" 
                  class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/50 hover:bg-black/70 text-cyan-400 rounded-full p-3 transition-all duration-300 z-20 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.5)] border border-cyan-500/30">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </button>
          
          <button id="nextImageBtn" 
                  class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/50 hover:bg-black/70 text-cyan-400 rounded-full p-3 transition-all duration-300 z-20 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.5)] border border-cyan-500/30">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </button>
          
          <!-- Image Counter -->
          <div id="imageCounter" 
               class="absolute bottom-4 left-4 bg-black/60 text-cyan-400 px-4 py-2 rounded-full text-sm font-bold backdrop-blur-sm z-20 opacity-0 group-hover:opacity-100 border border-cyan-500/30 shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
            <span id="currentImageIndex">1</span> / <span id="totalImages">1</span>
          </div>
        </div>
        
        <!-- Thumbnail Strip -->
        <div id="thumbnailStrip" class="absolute bottom-0 left-0 right-0 p-4 opacity-0 pointer-events-none transition-all duration-500 group-hover:opacity-100 group-hover:pointer-events-auto backdrop-blur-md bg-black/30">
          <div class="flex space-x-3 overflow-x-auto scrollbar-hide py-2">
            <!-- Thumbnails will be populated by JavaScript -->
          </div>
        </div>
      </div>
      
      <!-- No Images Placeholder -->
      <div id="noImagesPlaceholder" class="hidden w-full h-56 md:h-80 lg:h-96 bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center border border-dashed border-cyan-500/30">
        <div class="text-center text-gray-400">
          <svg class="w-20 h-20 mx-auto mb-3 text-cyan-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
          <p class="text-xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent">No Images Available</p>
          <p class="text-sm mt-1">This property doesn't have any images yet</p>
        </div>
      </div>
    </div>

    <!-- Enhanced Content -->
    <div class="p-6 md:p-8 lg:p-10">
      <!-- Enhanced Title + Status -->
      <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6">
        <h2 id="modalName" class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-cyan-400 via-blue-400 to-indigo-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]"></h2>
        <span id="modalStatus" class="px-5 py-2.5 rounded-2xl text-sm md:text-base font-bold shadow-lg border border-cyan-500/30 backdrop-blur-sm"></span>
      </div>

      <!-- Enhanced Property Status -->
      <p class="text-sm text-gray-400 mb-6 flex items-center gap-2">
        <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Contact admin for assistance.
      </p>

      <!-- Enhanced Property Details & Rental Info -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8 mb-8">
        <!-- Enhanced Property Details -->
        <div class="lg:col-span-2">
          <h3 class="flex items-center gap-3 text-xl md:text-2xl font-bold text-gray-200 mb-5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_15px_3px_rgba(56,189,248,0.3)]">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
            </div>
            Property Details
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-gray-800/50 to-gray-800/30 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.2)] transition-all duration-300 backdrop-blur-sm">
              <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-[0_0_10px_2px_rgba(16,185,129,0.3)]">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide font-bold">Location</div>
                <span id="modalLocation" class="font-bold text-gray-200 text-lg"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-gray-800/50 to-gray-800/30 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.2)] transition-all duration-300 backdrop-blur-sm">
              <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-[0_0_10px_2px_rgba(59,130,246,0.3)]">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide font-bold">Rental Type</div>
                <span id="modalRental_Type" class="font-bold text-gray-200 text-lg"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-gray-800/50 to-gray-800/30 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.2)] transition-all duration-300 backdrop-blur-sm">
              <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-[0_0_10px_2px_rgba(168,85,247,0.3)]">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide font-bold">Property Type</div>
                <span id="modalProperty_Type" class="font-bold text-gray-200 text-lg"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-gray-800/50 to-gray-800/30 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.2)] transition-all duration-300 backdrop-blur-sm">
              <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-[0_0_10px_2px_rgba(56,189,248,0.3)]">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide font-bold">Bedrooms</div>
                <span id="modalBedrooms" class="font-bold text-gray-200 text-lg"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-gray-800/50 to-gray-800/30 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.2)] transition-all duration-300 backdrop-blur-sm">
              <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-[0_0_10px_2px_rgba(251,146,60,0.3)]">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide font-bold">Bathrooms</div>
                <span id="modalBathrooms" class="font-bold text-gray-200 text-lg"></span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-gray-800/50 to-gray-800/30 rounded-2xl border border-cyan-500/20 hover:border-cyan-400/40 hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.2)] transition-all duration-300 backdrop-blur-sm">
              <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-[0_0_10px_2px_rgba(234,179,8,0.3)]">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5m5 5l-5-5m5 5v-4m0 4h-4"></path>
                </svg>
              </div>
              <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide font-bold">Area</div>
                <span id="modalArea" class="font-bold text-gray-200 text-lg"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Enhanced Rental Info -->
        <div class="lg:col-span-1">
          <div class="bg-gradient-to-br from-gray-800/50 to-gray-800/30 p-7 md:p-8 rounded-3xl text-center border border-cyan-500/20 h-full flex flex-col justify-center backdrop-blur-sm hover:shadow-[0_0_20px_5px_rgba(56,189,248,0.2)] transition-all duration-300">
            <div class="w-20 h-20 md:w-24 md:h-24 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-[0_0_20px_5px_rgba(56,189,248,0.3)]">
              <svg class="w-10 h-10 md:w-12 md:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
              </svg>
            </div>
            <h3 class="text-xl md:text-2xl font-bold text-gray-200 mb-4">Rental Rate</h3>
            <p id="modalPrice" class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent mb-3 drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]"></p>
            <p id="modalPriceType" class="text-sm text-gray-400 font-medium">Per Month</p>
          </div>
        </div>
      </div>

      <!-- Enhanced Description -->
      <div class="mb-8">
        <div class="bg-gradient-to-r from-gray-800/50 to-gray-800/30 p-7 md:p-8 rounded-3xl border border-cyan-500/20 backdrop-blur-sm">
          <h3 class="flex items-center gap-3 text-xl md:text-2xl font-bold text-gray-200 mb-5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_15px_3px_rgba(56,189,248,0.3)]">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            Property Description
          </h3>
          <p id="modalDescription" class="text-sm md:text-base text-gray-300 leading-relaxed"></p>
        </div>
      </div>

      <!-- Enhanced Need Assistance -->
      <div class="border-t border-gray-700 pt-7">
        <div class="bg-gradient-to-r from-gray-800/50 to-gray-800/30 p-7 md:p-8 rounded-3xl border border-cyan-500/20 backdrop-blur-sm">
          <h3 class="flex items-center gap-3 text-xl md:text-2xl font-bold text-gray-200 mb-4">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_15px_3px_rgba(56,189,248,0.3)]">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 109.75 9.75A9.75 9.75 0 0012 2.25z"></path>
              </svg>
            </div>
            Need Assistance?
          </h3>
          <p class="text-sm md:text-base text-gray-400 mb-7">
            Contact admin if you have any concern.
          </p>
          <div class="flex flex-col sm:flex-row gap-4">
            <button onclick="closeshowproperties()" 
                    class="flex-1 flex items-center justify-center gap-3 px-7 py-4 bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 text-gray-200 font-bold rounded-2xl transition-all duration-300 hover:scale-105 hover:shadow-lg border border-gray-600 hover:border-cyan-400/40 hover:shadow-[0_0_15px_3px_rgba(56,189,248,0.2)]">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
              Close
            </button>
            <button id="contactAdminBtn" class="flex-1 flex items-center justify-center gap-3 px-7 py-4 bg-gradient-to-r from-cyan-600 to-blue-700 hover:from-cyan-500 hover:to-blue-600 text-white font-bold rounded-2xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl border border-cyan-500/50 hover:shadow-[0_0_20px_5px_rgba(56,189,248,0.4)]">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
              </svg>
              Contact Admin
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
  
  /* Custom scrollbar for thumbnails */
  #thumbnailStrip .overflow-x-auto::-webkit-scrollbar {
    height: 6px;
  }
  
  #thumbnailStrip .overflow-x-auto::-webkit-scrollbar-track {
    background: rgba(56, 189, 248, 0.1);
    border-radius: 10px;
  }
  
  #thumbnailStrip .overflow-x-auto::-webkit-scrollbar-thumb {
    background: rgba(56, 189, 248, 0.5);
    border-radius: 10px;
  }
  
  #thumbnailStrip .overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: rgba(56, 189, 248, 0.8);
  }
  
  #apartmentModal {
    scrollbar-width: thin;
    scrollbar-color: rgba(156, 163, 175, 0.5) transparent;
  }
  
  #apartmentModal::-webkit-scrollbar {
    width: 8px;
  }
  
  #apartmentModal::-webkit-scrollbar-track {
    background: transparent;
  }
  
  #apartmentModal::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.5);
    border-radius: 10px;
    border: 2px solid transparent;
  }
  
  #apartmentModal::-webkit-scrollbar-thumb:hover {
    background-color: rgba(156, 163, 175, 0.8);
  }
  
  #apartmentModal .bg-gradient-to-br {
    scrollbar-width: thin;
    scrollbar-color: rgba(156, 163, 175, 0.5) transparent;
  }
  
  #apartmentModal .bg-gradient-to-br::-webkit-scrollbar {
    width: 6px;
  }
  
  #apartmentModal .bg-gradient-to-br::-webkit-scrollbar-track {
    background: transparent;
  }
  
  #apartmentModal .bg-gradient-to-br::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.4);
    border-radius: 8px;
  }
  
  #apartmentModal .bg-gradient-to-br::-webkit-scrollbar-thumb:hover {
    background-color: rgba(156, 163, 175, 0.6);
  }
</style>

<script>
  const modal = document.getElementById('apartmentModal');
  const modalImage = document.getElementById('modalImage');
  const modalName = document.getElementById('modalName');
  const modalLocation = document.getElementById('modalLocation');
  const modalRental_Type = document.getElementById('modalRental_Type');
  const modalProperty_Type = document.getElementById('modalProperty_Type');
  const modalPrice = document.getElementById('modalPrice');
  const modalStatus = document.getElementById('modalStatus');
  const modalDescription = document.getElementById('modalDescription');
  const modalBedrooms = document.getElementById('modalBedrooms');
  const modalBathrooms = document.getElementById('modalBathrooms');
  const modalArea = document.getElementById('modalArea');
  const modalAvailableDate = document.getElementById('modalAvailableDate');
  
  // Image gallery elements
  const modalImageGallery = document.getElementById('modalImageGallery');
  const modalMainImageContainer = document.getElementById('modalMainImageContainer');
  const noImagesPlaceholder = document.getElementById('noImagesPlaceholder');
  const prevImageBtn = document.getElementById('prevImageBtn');
  const nextImageBtn = document.getElementById('nextImageBtn');
  const imageCounter = document.getElementById('imageCounter');
  const currentImageIndex = document.getElementById('currentImageIndex');
  const totalImages = document.getElementById('totalImages');
  const thumbnailStrip = document.getElementById('thumbnailStrip');
  
  let currentImages = [];
  let currentImageIdx = 0;

  // Initialize image gallery
  function initImageGallery(images) {
    currentImages = images || [];
    currentImageIdx = 0;
    
    // Ensure we have a proper array of images
    if (!Array.isArray(currentImages)) {
      if (typeof currentImages === 'string') {
        try {
          currentImages = JSON.parse(currentImages);
        } catch (e) {
          console.error('Error parsing images JSON:', e);
          currentImages = [];
        }
      } else {
        currentImages = [];
      }
    }
    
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
    // Images may or may not have the 'uploads/' prefix
    // If it's already a full URL, use it as is
    // Otherwise, ensure it has the correct path
    const assetPath = modal.getAttribute('data-asset-path');
    let imageUrl;
    
    if (typeof imagePath === 'string') {
      if (imagePath.startsWith('http')) {
        // Already a full URL
        imageUrl = imagePath;
      } else if (imagePath.startsWith('storage/landlord_properties/')) {
        // Has storage/landlord_properties prefix, use as is with asset path
        imageUrl = assetPath + imagePath;
      } else if (imagePath.startsWith('uploads/')) {
        // Has uploads prefix (backward compatibility), use as is with asset path
        imageUrl = assetPath + imagePath;
      } else if (imagePath !== '') {
        // No recognized prefix, assume it's in the new location
        imageUrl = assetPath + 'storage/landlord_properties/' + imagePath;
      } else {
        // Empty path, use placeholder
        imageUrl = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=";
      }
    } else if (imagePath && typeof imagePath === 'object') {
      // Handle object format
      const path = imagePath.path || imagePath.url || '';
      if (path.startsWith('http')) {
        // Already a full URL
        imageUrl = path;
      } else if (path.startsWith('storage/landlord_properties/')) {
        // Has storage/landlord_properties prefix, use as is with asset path
        imageUrl = assetPath + path;
      } else if (path.startsWith('uploads/')) {
        // Has uploads prefix (backward compatibility), use as is with asset path
        imageUrl = assetPath + path;
      } else if (path !== '') {
        // No recognized prefix, assume it's in the new location
        imageUrl = assetPath + 'storage/landlord_properties/' + path;
      } else {
        // Empty path, use placeholder
        imageUrl = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=";
      }
    } else {
      // Handle any other case
      imageUrl = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=";
    }
          
    console.log("Asset path:", assetPath);
    console.log("Image path:", imagePath);
    console.log("Generated URL:", imageUrl);
    modalImage.src = imageUrl;
    
    // Update thumbnail selection
    updateThumbnailSelection();
  }
    
  // Create thumbnail strip
  function createThumbnails() {
    const thumbnailContainer = thumbnailStrip.querySelector('.flex');
    thumbnailContainer.innerHTML = '';
    
    currentImages.forEach((image, index) => {
      // Images may or may not have the 'uploads/' prefix
      // If it's already a full URL, use it as is
      // Otherwise, ensure it has the correct path
      const assetPath = modal.getAttribute('data-asset-path');
      let imageUrl;
      
      if (typeof image === 'string') {
        if (image.startsWith('http')) {
          // Already a full URL
          imageUrl = image;
        } else if (image.startsWith('storage/landlord_properties/')) {
          // Has storage/landlord_properties prefix, use as is with asset path
          imageUrl = assetPath + image;
        } else if (image.startsWith('uploads/')) {
          // Has uploads prefix (backward compatibility), use as is with asset path
          imageUrl = assetPath + image;
        } else if (image !== '') {
          // No recognized prefix, assume it's in the new location
          imageUrl = assetPath + 'storage/landlord_properties/' + image;
        } else {
          // Empty path, use placeholder
          imageUrl = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=";
        }
      } else if (image && typeof image === 'object') {
        // Handle object format
        const path = image.path || image.url || '';
        if (path.startsWith('http')) {
          // Already a full URL
          imageUrl = path;
        } else if (path.startsWith('storage/landlord_properties/')) {
          // Has storage/landlord_properties prefix, use as is with asset path
          imageUrl = assetPath + path;
        } else if (path.startsWith('uploads/')) {
          // Has uploads prefix (backward compatibility), use as is with asset path
          imageUrl = assetPath + path;
        } else if (path !== '') {
          // No recognized prefix, assume it's in the new location
          imageUrl = assetPath + 'storage/landlord_properties/' + path;
        } else {
          // Empty path, use placeholder
          imageUrl = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=";
        }
      } else {
        // Handle any other case
        imageUrl = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjMwMCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjMwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5Q0EzQUYiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkltYWdlIE5vdCBGb3VuZDwvdGV4dD48L3N2Zz4=";
      }
        
      console.log("Thumbnail - Asset path:", assetPath);
      console.log("Thumbnail - Image path:", image);
      console.log("Thumbnail - Generated URL:", imageUrl);
      const thumbnail = document.createElement('div');
      thumbnail.className = 'flex-shrink-0 w-16 h-12 rounded-lg overflow-hidden cursor-pointer border-2 border-transparent hover:border-cyan-400 transition-all duration-300 thumbnail shadow-md';
      thumbnail.dataset.index = index;
      
      thumbnail.innerHTML = `
        <img src="${imageUrl}" alt="Thumbnail ${index + 1}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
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
        thumb.classList.add('border-cyan-400', 'scale-110', 'shadow-[0_0_10px_2px_rgba(56,189,248,0.5)]');
        thumb.classList.remove('border-transparent');
      } else {
        thumb.classList.remove('border-cyan-400', 'scale-110', 'shadow-[0_0_10px_2px_rgba(56,189,248,0.5)]');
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
      } else if (e.key === 'Escape') {
        e.preventDefault();
        closeshowproperties();
      }
    }
  });

  document.querySelectorAll('.viewBtn').forEach(button => {
    button.addEventListener('click', () => {
      console.log("Dataset:", button.dataset);
      
      // Parse images data
      let images = [];
      try {
        // Handle different image data formats
        if (button.dataset.images) {
          const imageData = button.dataset.images.trim();
          console.log("Image data raw:", imageData);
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
        
        console.log("Parsed images:", images);
        
        // Process images to ensure they are in the correct format
        // Handle both cases - with and without 'uploads/' prefix
        images = images.map(img => {
          if (typeof img === 'string') {
            // If it's already a path, return as is
            console.log("String image path:", img);
            return img;
          } else if (img && typeof img === 'object') {
            // If it's an object, extract the path
            const path = img.path || img.url || JSON.stringify(img);
            console.log("Object image path:", path);
            return path;
          }
          return img;
        });
      } catch (e) {
        console.error('Error parsing images:', e);
        images = [];
      }
      
      // Ensure we have a proper array of images
      if (!Array.isArray(images)) {
        if (typeof images === 'string') {
          try {
            images = JSON.parse(images);
          } catch (e) {
            console.error('Error parsing images JSON:', e);
            images = [];
          }
        } else {
          images = [];
        }
      }
      
      console.log("Final images array:", images);
      
      // Initialize image gallery
      initImageGallery(images);

      modalName.textContent = button.dataset.apartment || "Property Name";
      modalLocation.textContent = button.dataset.location || "Location";
      modalRental_Type.textContent = button.dataset.rental_type || "N/A";
      modalProperty_Type.textContent = button.dataset.property_type || "N/A";
      
      // Handle pricing display based on rental type
      const price = parseFloat(button.dataset.price) || 0;
      const rentalType = button.dataset.rental_type || "";
      
      if (rentalType === "Daily rentals") {
        // For daily rentals, show daily rate only
        const dailyRate = price / 30;
        modalPrice.textContent = '₱' + dailyRate.toFixed(2);
        modalPriceType.textContent = 'Per Night';
      } else {
        // For other rental types, show monthly rate
        modalPrice.textContent = '₱' + price.toFixed(2);
        modalPriceType.textContent = 'Per Month';
      }
      
      modalDescription.textContent = button.dataset.description || "No description available.";
      modalStatus.textContent = button.dataset.status || "Inactive";

      // Status color
      modalStatus.className = "px-5 py-2.5 rounded-2xl text-sm md:text-base font-bold shadow-lg border border-cyan-500/30 backdrop-blur-sm"; 
      if (modalStatus.textContent === "Pending") {
        modalStatus.classList.add("bg-gradient-to-r", "from-red-600/80", "to-red-800/80", "text-white");
      } else if (modalStatus.textContent.toLowerCase() === "available") {
        modalStatus.classList.add("bg-gradient-to-r", "from-cyan-600/80", "to-blue-700/80", "text-white");
      } else {
        modalStatus.classList.add("bg-gradient-to-r", "from-gray-600/80", "to-gray-800/80", "text-white");
      }

      modalBedrooms.textContent = (button.dataset.bedrooms || "0") + " Bedrooms";
      modalBathrooms.textContent = (button.dataset.bathrooms || "0") + " Bathrooms";
      modalArea.textContent = (button.dataset.area || "0") + " square meters";

      // Removed available_date handling as it's automatically set

      // Store current property data for Contact Admin functionality
      window.currentPropertyData = {
        name: button.dataset.apartment || "Property Name",
        location: button.dataset.location || "Location",
        rental_type: button.dataset.rental_type || "N/A",
        property_type: button.dataset.property_type || "N/A",
        price: button.dataset.price || "0",
        bedrooms: button.dataset.bedrooms || "0",
        bathrooms: button.dataset.bathrooms || "0",
        area: button.dataset.area || "0",
        status: button.dataset.status || "Inactive"
      };

      modal.classList.remove('hidden');
    });
  });

  function closeshowproperties() {
    modal.classList.add('hidden');
  }
  
  // Close modal when clicking outside
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      closeshowproperties();
    }
  });

  // Contact Admin functionality
  document.getElementById('contactAdminBtn').addEventListener('click', function() {
    if (window.currentPropertyData) {
      // Create formatted message with property details and icons
      const propertyMessage = `Hello Admin! 😊


I would like to request approval for my property: 


🏠 Property Name: ${window.currentPropertyData.name}

📍 Location: ${window.currentPropertyData.location}

💰 Monthly Rent: ₱${window.currentPropertyData.price}

🏢 Property Type: ${window.currentPropertyData.property_type}

⏰ Rental Type: ${window.currentPropertyData.rental_type}

🛏️ Bedrooms: ${window.currentPropertyData.bedrooms}

🛁 Bathrooms: ${window.currentPropertyData.bathrooms}

📐 Area: ${window.currentPropertyData.area} square meters

📊 Current Status: ${window.currentPropertyData.status}


Thank you for your time and consideration! 🙏`;
      
      // Store the message in localStorage
      localStorage.setItem('chatPrefilledMessage', propertyMessage);
      
      // Close the modal
      closeshowproperties();
      
      // Navigate to chat page
      window.location.href = '{{ route("owner.chat") }}';
    }
  });
</script>