<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex justify-center items-center hidden z-50 overflow-y-auto">
  <div class="bg-gray-800/90 backdrop-blur-lg border border-gray-700 rounded-xl shadow-2xl w-full max-w-md md:max-w-4xl lg:max-w-6xl p-6 md:p-8 lg:p-10 relative overflow-y-auto max-h-[90vh] my-8 transform transition-all duration-300 hover:shadow-3xl hover:scale-[1.01]">

<img id="editModalImage"
     src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzUwIiBoZWlnaHQ9IjE4MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMzUwIiBoZWlnaHQ9IjE4MCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjE3NSIgeT0iOTAiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iIzlDQTNBRiIgdGV4dC1hbmNob3I9Im1pZGRsZSI+SW1hZ2UgTm90IEZvdW5kPC90ZXh0Pjwvc3ZnPg=="
     class="w-full h-40 object-cover rounded-lg mb-3 cursor-pointer hover:shadow-lg hover:scale-[1.02] transform transition-all duration-300 hover:brightness-110 border border-gray-700"
     data-images='[]'>

<script>
// This event listener is handled in the main edit modal section, so we don't need a duplicate
// The duplicate was causing conflicts with image display
</script>

<div id="imageLightbox" class="fixed inset-0 bg-black bg-opacity-95 hidden z-50 flex flex-col items-center justify-center">
    <!-- Header with close button -->
    <div class="absolute top-4 left-0 right-0 flex justify-between items-center px-6 z-10">
        <div class="text-white font-medium">
            <span id="imageCounter" class="text-lg">1 / 1</span>
            <span class="text-sm opacity-75 ml-2">Use arrow keys to navigate</span>
            <div class="text-xs opacity-60 mt-1">Currently viewing image to manage</div>
        </div>
        <button id="closeLightbox" class="text-white hover:text-red-400 transition-colors duration-200">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Navigation arrows -->
    <button id="prevImage" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white hover:text-gray-300 transition-colors duration-200 bg-black bg-opacity-50 rounded-full p-3 hover:bg-opacity-75">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    
    <!-- Main image container -->
    <div class="flex-1 flex items-center justify-center px-20 py-20">
        <img id="lightboxImg" src="" class="max-h-full max-w-full object-contain rounded-lg shadow-2xl">
    </div>

    <button class="nextImage absolute right-4 top-1/2 transform -translate-y-1/2 text-white hover:text-gray-300 transition-colors duration-200 bg-black bg-opacity-50 rounded-full p-3 hover:bg-opacity-75">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>

    <!-- Bottom action panel -->
    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black to-transparent p-6">
        <div class="flex justify-center items-center space-x-3">
            <!-- Replace Image -->
            <input type="file" class="replaceImageInput hidden" accept="image/*" id="replaceImageInput-dynamic">
            <button class="replaceImageBtn bg-gradient-to-r from-cyan-600/30 to-blue-600/30 hover:from-cyan-500/40 hover:to-blue-500/40 border border-cyan-500/30 text-cyan-300 px-5 py-3 rounded-xl flex items-center space-x-2 transition-all duration-200 transform hover:scale-105 shadow-xl" 
                    id="replaceImageBtn-dynamic">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="font-medium">Replace</span>
            </button>
            
            <!-- Add More Images -->
            <input type="file" class="addMoreImagesInput hidden" accept="image/*" multiple id="addMoreImagesInput-dynamic">
            <button class="addMoreImagesBtn bg-gradient-to-r from-green-600/30 to-emerald-600/30 hover:from-green-500/40 hover:to-emerald-500/40 border border-green-500/30 text-green-300 px-5 py-3 rounded-xl flex items-center space-x-2 transition-all duration-200 transform hover:scale-105 shadow-xl" 
                    id="addMoreImagesBtn-dynamic">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m0 0H6"></path>
                </svg>
                <span class="font-medium">Add Images</span>
            </button>
            
            <!-- Delete Image -->
            <button class="deleteImageBtn bg-gradient-to-r from-red-600/30 to-orange-600/30 hover:from-red-500/40 hover:to-orange-500/40 border border-red-500/30 text-red-300 px-5 py-3 rounded-xl flex items-center space-x-2 transition-all duration-200 transform hover:scale-105 shadow-xl" 
                    id="deleteImageBtn-dynamic">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <span class="font-medium">Delete This Image</span>
            </button>
        </div>
        
        <!-- Improved image info with better styling -->
        <div class="text-center mt-4">
            <div class="inline-flex items-center space-x-4 bg-black bg-opacity-50 rounded-full px-4 py-2 text-white text-sm">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.121 2.122"></path>
                    </svg>
                    <span>Click & drag to move</span>
                </div>
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                    <span>Arrow keys to navigate</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const baseUrl = "{{ asset('') }}";

    // Store button states for each property
    const buttonStates = {};

    // Loop over all replace buttons
    document.querySelectorAll('.replaceImageBtn').forEach(btn => {
        const lightboxImg = document.getElementById('lightboxImg');

        btn.addEventListener('click', () => {
            // Get current values from global variables (updated by navigation)
            const currentPropertyId = window.currentPropertyId;
            const currentImageIndex = window.editCurrentIndex;
            
            // Safety check to ensure we're working with the correct property
            if (!currentPropertyId) {
                alert('No property selected. Please close and reopen the lightbox.');
                return;
            }
            
            const input = document.getElementById('replaceImageInput-dynamic');
            const buttonState = buttonStates[currentPropertyId] || 'select';
            
            // Check if files are already selected
            if (buttonState === 'select' && (!input.files || input.files.length === 0)) {
                // Only open file dialog if no files are selected
                input.value = '';
                input.click();
            } else if (buttonState === 'save' || (input.files && input.files.length > 0)) {
                // Process the selected file
                const file = input.files[0];
                if (!file) {
                    // If no file somehow, reset to select state
                    btn.textContent = 'Replace';
                    buttonStates[currentPropertyId] = 'select';
                    return;
                }

                const formData = new FormData();
                formData.append('image', file);
                formData.append('index', currentImageIndex);
                formData.append('property_id', currentPropertyId);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                // Show processing state
                btn.textContent = 'Saving...';
                btn.disabled = true;
                buttonStates[currentPropertyId] = 'saving';

                fetch('/update-property-image', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Handle image path correctly with proper URL construction
                        const baseUrl = "{{ asset('') }}";
                        let newImageUrl;
                        
                        if (typeof data.path === 'string') {
                            // If it's already a full URL, use as is
                            if (data.path.startsWith('http')) {
                                newImageUrl = data.path;
                            }
                            // If it has 'storage/landlord_properties/' prefix, construct URL correctly
                            else if (data.path.startsWith('storage/landlord_properties/')) {
                                newImageUrl = baseUrl + data.path;
                            }
                            // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
                            else if (data.path.startsWith('uploads/')) {
                                newImageUrl = baseUrl + data.path;
                            }
                            // If it doesn't have either prefix, assume it's in the new location
                            else {
                                newImageUrl = baseUrl + 'storage/landlord_properties/' + data.path;
                            }
                        } else {
                            // Handle object format
                            const path = data.path.path || data.path.url || JSON.stringify(data.path);
                            // If it's already a full URL, use as is
                            if (path.startsWith('http')) {
                                newImageUrl = path;
                            }
                            // If it has 'storage/landlord_properties/' prefix, construct URL correctly
                            else if (path.startsWith('storage/landlord_properties/')) {
                                newImageUrl = baseUrl + path;
                            }
                            // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
                            else if (path.startsWith('uploads/')) {
                                newImageUrl = baseUrl + path;
                            }
                            // If it doesn't have either prefix, assume it's in the new location
                            else {
                                newImageUrl = baseUrl + 'storage/landlord_properties/' + path;
                            }
                        }
                        
                        lightboxImg.src = newImageUrl;
                        window.editModalImages[currentImageIndex] = newImageUrl;
                        
                        // No alert - just console log
                        console.log('Image updated successfully');
                    } else {
                        console.error('Replace failed:', data.message || 'Failed to update image');
                    }
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                    console.error('Network error occurred while updating image.');
                })
                .finally(() => {
                    // Reset button and input state
                    btn.textContent = 'Replace';
                    btn.disabled = false;
                    input.value = '';
                    buttonStates[currentPropertyId] = 'select';
                });
            }
        });

        // File input change event - update button state when file is selected
        document.querySelectorAll('.replaceImageInput').forEach(input => {
            input.addEventListener('change', (event) => {
                const file = event.target.files[0];
                const propertyId = input.id.replace('replaceImageInput-', '') || input.dataset.propertyId;
                const replaceBtn = document.getElementById(`replaceImageBtn-${propertyId}`);
                
                if (file && replaceBtn && propertyId === window.currentPropertyId) {
                    replaceBtn.textContent = 'Save';
                    buttonStates[propertyId] = 'save';
                    
                    // Preview the image in lightbox
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const lightboxImg = document.getElementById('lightboxImg');
                        if (lightboxImg) {
                            lightboxImg.src = e.target.result;
                        }
                    }
                    reader.readAsDataURL(file);
                } else if (replaceBtn && propertyId === window.currentPropertyId) {
                    replaceBtn.textContent = 'Replace';
                    buttonStates[propertyId] = 'select';
                }
            });
        });
    });
    
    // Add More Images functionality in lightbox
    document.querySelectorAll('.addMoreImagesBtn').forEach(btn => {
        const lightboxImg = document.getElementById('lightboxImg');

        btn.addEventListener('click', () => {
            const currentPropertyId = window.currentPropertyId;
            
            // Safety check to ensure we're working with the correct property
            if (!currentPropertyId) {
                alert('No property selected. Please close and reopen the lightbox.');
                return;
            }
            
            const input = document.getElementById('addMoreImagesInput-dynamic');
            const buttonState = buttonStates[`add_${currentPropertyId}`] || 'select';
            
            // Check if files are already selected
            if (buttonState === 'select' && (!input.files || input.files.length === 0)) {
                // Only open file dialog if no files are selected
                input.value = '';
                input.click();
            } else if (buttonState === 'save' || (input.files && input.files.length > 0)) {
                // Process the selected files
                const files = input.files;
                if (!files.length) {
                    // If no files somehow, reset to select state
                    btn.textContent = 'Add Images';
                    buttonStates[`add_${currentPropertyId}`] = 'select';
                    return;
                }

                const formData = new FormData();
                Array.from(files).forEach((file, index) => {
                    formData.append(`new_images[${index}]`, file);
                });
                
                formData.append('property_id', currentPropertyId);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                // Disable button during upload
                btn.disabled = true;
                btn.textContent = 'Uploading...';
                buttonStates[`add_${currentPropertyId}`] = 'uploading';

                fetch('/add-more-images', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Update the global images array with new images
                        // Handle both cases - with and without 'uploads/' prefix
                        const baseUrl = "{{ asset('') }}";
                        const newImageUrls = data.all_images.map(img => {
                            if (typeof img === 'string') {
                                // If it's already a full URL, use as is
                                if (img.startsWith('http')) {
                                    return img;
                                }
                                // If it has 'storage/landlord_properties/' prefix, construct URL correctly
                                else if (img.startsWith('storage/landlord_properties/')) {
                                    return baseUrl + img;
                                }
                                // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
                                else if (img.startsWith('uploads/')) {
                                    return baseUrl + img;
                                }
                                // If it doesn't have either prefix, assume it's in the new location
                                else {
                                    return baseUrl + 'storage/landlord_properties/' + img;
                                }
                            } else {
                                // Handle object format
                                const path = img.path || img.url || JSON.stringify(img);
                                // If it's already a full URL, use as is
                                if (path.startsWith('http')) {
                                    return path;
                                }
                                // If it has 'storage/landlord_properties/' prefix, construct URL correctly
                                else if (path.startsWith('storage/landlord_properties/')) {
                                    return baseUrl + path;
                                }
                                // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
                                else if (path.startsWith('uploads/')) {
                                    return baseUrl + path;
                                }
                                // If it doesn't have either prefix, assume it's in the new location
                                else {
                                    return baseUrl + 'storage/landlord_properties/' + path;
                                }
                            }
                        });
                        
                        window.editModalImages = newImageUrls;
                        
                        // Update counter display
                        if (typeof window.updateImageCounter === 'function') {
                            window.updateImageCounter();
                        }
                        
                        // No alert - just console log
                        console.log('Images added successfully');
                    } else {
                        console.error('Add images failed:', data.message || 'Failed to add images');
                    }
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                    console.error('Network error occurred while adding images.');
                })
                .finally(() => {
                    // Always reset button state and input in finally block
                    btn.textContent = 'Add Images';
                    btn.disabled = false;
                    input.value = '';
                    buttonStates[`add_${currentPropertyId}`] = 'select';
                });
            }
        });

        // File input change event for adding images - update button state
        document.querySelectorAll('.addMoreImagesInput').forEach(input => {
            input.addEventListener('change', (event) => {
                const files = event.target.files;
                const propertyId = input.id.replace('addMoreImagesInput-', '') || input.dataset.propertyId;
                const addBtn = document.getElementById(`addMoreImagesBtn-${propertyId}`);
                
                if (files.length > 0 && addBtn && propertyId === window.currentPropertyId) {
                    addBtn.textContent = `Save ${files.length} Image(s)`;
                    buttonStates[`add_${propertyId}`] = 'save';
                } else if (addBtn && propertyId === window.currentPropertyId) {
                    addBtn.textContent = 'Add Images';
                    buttonStates[`add_${propertyId}`] = 'select';
                }
            });
        });
    });
    
    // Delete Image functionality in lightbox
    document.querySelectorAll('.deleteImageBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const currentPropertyId = window.currentPropertyId;
            const currentImageIndex = window.editCurrentIndex;
            
            // Safety check to ensure we're working with the correct property
            if (!currentPropertyId) {
                alert('No property selected. Please close and reopen the lightbox.');
                return;
            }
            
            // Check if there are images to delete
            if (!window.editModalImages.length) {
                alert('No images to delete.');
                return;
            }
            
            // Simple confirmation - only one popup
            if (!confirm('Are you sure you want to delete this image?')) {
                return;
            }
            
            // Check if CSRF token exists - no alert, just console log
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token meta tag not found');
                return;
            }
            
            const formData = new FormData();
            formData.append('index', currentImageIndex);
            formData.append('property_id', currentPropertyId);
            formData.append('_token', csrfToken.getAttribute('content'));

            // Disable button during deletion
            btn.disabled = true;
            btn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v4m0 12v4m8.485-8.485l-2.829 2.829M5.515 5.515L2.686 8.344M20 12h-4M8 12H4m12.728 5.657l-2.829-2.829M5.515 18.485l2.829-2.829"></path></svg><span class="ml-2">Deleting...</span>';

            fetch('/delete-property-image', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Remove the deleted image from global array
                    window.editModalImages.splice(currentImageIndex, 1);
                    
                    // If no images left, close lightbox
                    if (window.editModalImages.length === 0) {
                        document.getElementById('imageLightbox').classList.add('hidden');
                        return;
                    }
                    
                    // Adjust current index if needed
                    if (currentImageIndex >= window.editModalImages.length) {
                        window.editCurrentIndex = window.editModalImages.length - 1;
                    }
                    
                    // Update lightbox display
                    window.showLightboxImage();
                    if (typeof window.updateImageCounter === 'function') {
                        window.updateImageCounter();
                    }
                    
                    // No success alert - just console log
                    console.log('Image deleted successfully');
                } else {
                    console.error('Delete failed:', data.message || 'Failed to delete image');
                }
            })
            .catch(err => {
                console.error('Detailed fetch error:', {
                    error: err,
                    message: err.message,
                    stack: err.stack,
                    propertyId: currentPropertyId,
                    imageIndex: currentImageIndex
                });
                
                // Just console error - no alert to prevent double popups
                console.error('Delete operation failed:', err.message);
            })
            .finally(() => {
                // Re-enable button
                btn.disabled = false;
                btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg><span>Delete This Image</span>';
            });
        });
    });
});
</script>

    <h2 class="text-lg font-bold mb-3 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Edit Apartment</h2>

    <form id="editForm" class="space-y-6" enctype="multipart/form-data">
      <!-- Property Name Field -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-semibold text-cyan-300 cursor-pointer hover:text-cyan-400 transition-colors duration-300">
          <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-6m-2-2V7m-2 0H7m8 0v10M7 7h2m0 0v2m0-2h2"></path>
          </svg>
          Property Name
        </label>
        <input type="text" id="editModalName" placeholder="Enter property name" class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/20 transition-all duration-300 text-white placeholder-gray-400 hover:bg-gray-700/70">
      </div>

      <!-- Location Field -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-semibold text-emerald-300 cursor-pointer hover:text-emerald-400 transition-colors duration-300">
          <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
          </svg>
          Location (Barangay/Area)
        </label>
        <input type="text" id="editModalLocation" name="location" placeholder="Enter barangay or area"
               class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/20 transition-all duration-300 text-white placeholder-gray-400 hover:bg-gray-700/70">
      </div>

      <!-- Location Section -->
      <div class="space-y-3">
        <label class="flex items-center gap-2 text-sm font-semibold text-emerald-300 cursor-pointer hover:text-emerald-400 transition-colors duration-300">
          <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
          </svg>
          Select Location (Gingoog City Only)
        </label>
        <div id="editPropertyMap" class="w-full h-64 border border-gray-600 rounded-lg shadow-sm hover:shadow-lg transition-all duration-300 mb-2"></div>
        <input type="hidden" id="editLatitude" name="latitude">
        <input type="hidden" id="editLongitude" name="longitude">
      </div>

      <!-- Property Details Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Rental Type -->
        <div class="space-y-2">
          <label class="flex items-center gap-2 text-sm font-semibold text-blue-300 cursor-pointer hover:text-blue-400 transition-colors duration-300">
            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Rental Type
          </label>
          <select id="editModalRental_Type" name="rental_type" required class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-white cursor-pointer hover:bg-gray-700/70">
            <option value="" class="bg-gray-700">Select Rental Type</option>
            <option value="Long term rentals" class="bg-gray-700">Long term rentals</option>
            <option value="Daily rentals" class="bg-gray-700">Daily rentals</option>
          </select>
        </div>

        <!-- Property Type -->
        <div class="space-y-2">
          <label class="flex items-center gap-2 text-sm font-semibold text-purple-300 cursor-pointer hover:text-purple-400 transition-colors duration-300">
            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 21l8-8-8-8"></path>
            </svg>
            Property Type
          </label>
          <select id="editModalProperty_Type" name="property_type" required class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-purple-500 focus:ring-4 focus:ring-purple-500/20 transition-all duration-300 text-white cursor-pointer hover:bg-gray-700/70">
            <option value="Apartment" class="bg-gray-700">Apartment</option>
          </select>
        </div>
      </div>

      <!-- Financial and Property Details Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Price -->
        <div class="space-y-2">
          <label class="flex items-center gap-2 text-sm font-semibold text-green-300 cursor-pointer hover:text-green-400 transition-colors duration-300">
            <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
            </svg>
            <span id="editModalPriceLabel">Monthly Rent</span>
          </label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-green-400 font-bold text-lg">₱</span>
            <input type="number" id="editModalPrice" placeholder="Enter price" class="w-full pl-8 pr-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition-all duration-300 text-white placeholder-gray-400 hover:bg-gray-700/70">
          </div>
        </div>

        <!-- Size -->
        <div class="space-y-2">
          <label class="flex items-center gap-2 text-sm font-semibold text-orange-300 cursor-pointer hover:text-orange-400 transition-colors duration-300">
            <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
            </svg>
            Property Size
          </label>
          <div class="relative">
            <input type="number" id="editModalArea" placeholder="Enter area" class="w-full pr-12 pl-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-orange-500 focus:ring-4 focus:ring-orange-500/20 transition-all duration-300 text-white placeholder-gray-400 hover:bg-gray-700/70">
            <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-orange-400 font-semibold text-sm">sqft</span>
          </div>
        </div>
      </div>

      <!-- Room Details Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Bedrooms -->
        <div class="space-y-2">
          <label class="flex items-center gap-2 text-sm font-semibold text-indigo-300 cursor-pointer hover:text-indigo-400 transition-colors duration-300">
            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
            </svg>
            Bedrooms
          </label>
          <input type="number" id="editModalBedrooms" placeholder="Number of bedrooms" class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300 text-white placeholder-gray-400 hover:bg-gray-700/70">
        </div>

        <!-- Bathrooms -->
        <div class="space-y-2">
          <label class="flex items-center gap-2 text-sm font-semibold text-cyan-300 cursor-pointer hover:text-cyan-400 transition-colors duration-300">
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
            </svg>
            Bathrooms
          </label>
          <input type="number" id="editModalBathrooms" placeholder="Number of bathrooms" class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/20 transition-all duration-300 text-white placeholder-gray-400 hover:bg-gray-700/70">
        </div>
      </div>

      <!-- Status -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-semibold text-yellow-300 cursor-pointer hover:text-yellow-400 transition-colors duration-300">
          <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
          </svg>
          Property Status
        </label>
        <select id="editModalStatus" class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/20 transition-all duration-300 text-white opacity-60 cursor-not-allowed" disabled>
          <option class="bg-gray-700">Pending</option>
          <option class="bg-gray-700">available</option>
        </select>
      </div>

      <!-- Action Buttons -->
      <div class="flex justify-end gap-4 pt-6 border-t border-gray-700">
        <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" 
                class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-600/30 to-gray-700/30 hover:from-gray-500/40 hover:to-gray-600/40 border border-gray-600 text-gray-300 font-semibold rounded-lg transition-all duration-300 hover:scale-105">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
          Cancel
        </button>
        <button type="submit" id="editSaveBtn" class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-cyan-600/30 to-blue-600/30 hover:from-cyan-500/40 hover:to-blue-500/40 border border-cyan-500/30 text-cyan-300 font-semibold rounded-lg transition-all duration-300 hover:scale-105">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
          Save Changes
        </button>
      </div>
    </form>
  </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">


<x-successmodalforall/>

<!-- Enhanced Confirmation Modal -->
<div id="confirmModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 transition-all duration-300">
  <div class="bg-gray-800/90 backdrop-blur-lg border border-gray-700 w-full max-w-md mx-4 p-8 rounded-xl shadow-2xl text-center transform transition-all duration-300 scale-95 hover:scale-100">
    <!-- Icon -->
    <div class="w-16 h-16 bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-6 border border-amber-500/30">
      <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
      </svg>
    </div>
    
    <!-- Title and Message -->
    <h2 class="text-2xl font-bold bg-gradient-to-r from-gray-200 to-gray-400 bg-clip-text text-transparent mb-3">
      Confirm Changes
    </h2>
    <p class="text-gray-300 mb-8 leading-relaxed">
      Are you sure you want to save these property changes?
    </p>
    
    <!-- Action Buttons -->
    <div class="flex justify-center gap-4">
      <button id="confirmBtn"
              class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-cyan-600/30 to-blue-600/30 hover:from-cyan-500/40 hover:to-blue-500/40 border border-cyan-500/30 text-cyan-300 font-semibold rounded-lg transition-all duration-300 hover:scale-105">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        Yes, Save
      </button>
      <button id="cancelBtn"
              class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-600/30 to-gray-700/30 hover:from-gray-500/40 hover:to-gray-600/40 border border-gray-600 text-gray-300 font-semibold rounded-lg transition-all duration-300 hover:scale-105">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
        Cancel
      </button>
    </div>
  </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- Enhanced Scrollbar Styling for Edit Modal -->
<style>
  #editModal {
    scrollbar-width: thin;
    scrollbar-color: rgba(156, 163, 175, 0.5) transparent;
  }
  
  #editModal::-webkit-scrollbar {
    width: 8px;
  }
  
  #editModal::-webkit-scrollbar-track {
    background: transparent;
  }
  
  #editModal::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.5);
    border-radius: 10px;
    border: 2px solid transparent;
  }
  
  #editModal::-webkit-scrollbar-thumb:hover {
    background-color: rgba(156, 163, 175, 0.8);
  }
  
  #editModal .bg-gradient-to-br {
    scrollbar-width: thin;
    scrollbar-color: rgba(156, 163, 175, 0.5) transparent;
  }
  
  #editModal .bg-gradient-to-br::-webkit-scrollbar {
    width: 6px;
  }
  
  #editModal .bg-gradient-to-br::-webkit-scrollbar-track {
    background: transparent;
  }
  
  #editModal .bg-gradient-to-br::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.4);
    border-radius: 8px;
  }
  
  #editModal .bg-gradient-to-br::-webkit-scrollbar-thumb:hover {
    background-color: rgba(156, 163, 175, 0.6);
  }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('editForm');
    const saveBtn = document.getElementById('editSaveBtn');
    const modalImage = document.getElementById('editModalImage');
    const editLocationInput = document.getElementById('editModalLocation');

    const confirmModal = document.getElementById('confirmModal');
    const confirmBtn = document.getElementById('confirmBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    let editMap, editMarker, originalData = {};
    const baseUrl = "{{ asset('') }}";

    // Define updateImageCounter globally so it can be accessed from anywhere
    window.updateImageCounter = function() {
        const counter = document.getElementById('imageCounter');
        if (counter && window.editModalImages) {
            const current = window.editCurrentIndex + 1;
            const total = window.editModalImages.length;
            counter.textContent = `${current} / ${total}`;
        }
    };
    
    // Make sure the function is always available globally
    if (typeof window.updateImageCounter !== 'function') {
        console.error('updateImageCounter function is not properly defined');
    }


    // --- Utility functions ---
    function setSaveBtnState(enabled) {
        saveBtn.disabled = !enabled;
        saveBtn.classList.toggle('opacity-50', !enabled);
        saveBtn.classList.toggle('cursor-not-allowed', !enabled);
    }

    function checkFormChanges() {
        const currentData = {
            apartment: document.getElementById('editModalName').value,
            location: editLocationInput.value,
            latitude: document.getElementById('editLatitude').value,
            longitude: document.getElementById('editLongitude').value,
            price: document.getElementById('editModalPrice').value,
            rental_type: document.getElementById('editModalRental_Type').value,
            property_type: document.getElementById('editModalProperty_Type').value,
            bedrooms: document.getElementById('editModalBedrooms').value,
            bathrooms: document.getElementById('editModalBathrooms').value,
            area: document.getElementById('editModalArea').value,
            status: document.getElementById('editModalStatus').value,
        };

        let changed = false;
        for (let key in currentData) {
            if (currentData[key] != originalData[key]) {
                changed = true;
                break;
            }
        }
        setSaveBtnState(changed);
    }

    function initEditMap(lat = 8.85, lon = 125.09) {
        if (editMap) return;

        const gingoogBounds = [[8.75, 125.03],[8.96, 125.15]];
        editMap = L.map('editPropertyMap', { maxBounds: gingoogBounds, maxBoundsViscosity: 1.0 }).setView([lat, lon], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(editMap);

        editMap.on('click', function(e) {
            const { lat, lng } = e.latlng;
            if (editMarker) editMarker.setLatLng(e.latlng);
            else editMarker = L.marker(e.latlng).addTo(editMap);
            document.getElementById('editLatitude').value = lat;
            document.getElementById('editLongitude').value = lng;
            checkFormChanges();
        });
    }

    let typingTimer;
    const typingDelay = 800;
    editLocationInput.addEventListener('input', function() {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            const query = editLocationInput.value.trim();
            if (!query) return;

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query + ', Gingoog City, Misamis Oriental')}&addressdetails=1&limit=5`)
                .then(res => res.json())
                .then(data => {
                    if (!data || data.length === 0) return;
                    let found = data.find(d => d.address.city === "Gingoog" || d.address.town === "Gingoog" || d.display_name.includes("Gingoog"));
                    if (!found) found = data[0];
                    const lat = parseFloat(found.lat), lon = parseFloat(found.lon);
                    if (editMarker) editMarker.setLatLng([lat, lon]);
                    else editMarker = L.marker([lat, lon]).addTo(editMap);
                    editMap.setView([lat, lon], 15);
                    document.getElementById('editLatitude').value = lat;
                    document.getElementById('editLongitude').value = lon;
                    checkFormChanges();
                })
        }, typingDelay);
    });

    // --- Monitor form changes ---
    editForm.querySelectorAll('input, select, textarea').forEach(el => {
        if (el.type !== "file") {
            el.addEventListener('input', checkFormChanges);
            el.addEventListener('change', checkFormChanges);
        }
    });

    // --- Open edit modal ---
    document.querySelectorAll('.propertyEditBtn').forEach(button => {
        button.addEventListener('click', function () {
            const propertyId = this.dataset.id;
            const status = this.dataset.status || '';

            let images = [];
            if (this.dataset.images) {
                try {
                    // Parse the images data properly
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
                } catch(e) {
                    console.error('Error parsing images:', e);
                    images = this.dataset.images ? [this.dataset.images] : [];
                }
            }

            // Set the current property ID for the lightbox
            window.currentPropertyId = propertyId;

            // Prepare modal images with proper path handling
            // Handle both cases - with and without 'uploads/' prefix
            window.editModalImages = images.map(img => {
                if (typeof img === 'string') {
                    // If it's already a full URL, use as is
                    if (img.startsWith('http')) {
                        return img;
                    }
                    // If it has 'storage/landlord_properties/' prefix, construct URL correctly
                    else if (img.startsWith('storage/landlord_properties/')) {
                        return baseUrl + img;
                    }
                    // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
                    else if (img.startsWith('uploads/')) {
                        return baseUrl + img;
                    }
                    // If it doesn't have either prefix, assume it's in the new location
                    else {
                        return baseUrl + 'storage/landlord_properties/' + img;
                    }
                } else {
                    // Handle object format
                    const path = img.path || img.url || JSON.stringify(img);
                    // If it's already a full URL, use as is
                    if (path.startsWith('http')) {
                        return path;
                    }
                    // If it has 'storage/landlord_properties/' prefix, construct URL correctly
                    else if (path.startsWith('storage/landlord_properties/')) {
                        return baseUrl + path;
                    }
                    // If it has 'uploads/' prefix, construct URL correctly (for backward compatibility)
                    else if (path.startsWith('uploads/')) {
                        return baseUrl + path;
                    }
                    // If it doesn't have either prefix, assume it's in the new location
                    else {
                        return baseUrl + 'storage/landlord_properties/' + path;
                    }
                }
            });
            
            window.editCurrentIndex = 0;
            
            console.log('Property opened for editing:', {
                propertyId: propertyId,
                totalImages: window.editModalImages.length,
                images: window.editModalImages
            });

            modalImage.src = window.editModalImages[0] || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzUwIiBoZWlnaHQ9IjE4MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMzUwIiBoZWlnaHQ9IjE4MCIgZmlsbD0iIzQ0NCIvPjx0ZXh0IHg9IjE3NSIgeT0iOTAiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iIzlDQTNBRiIgdGV4dC1hbmNob3I9Im1pZGRsZSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+';
            modalImage.dataset.images = JSON.stringify(images);

            // Click on modal image opens lightbox
            const lightboxImg = document.getElementById('lightboxImg');
            if (lightboxImg) {
                modalImage.onclick = () => {
                    if (!window.editModalImages.length) return;
                    window.editCurrentIndex = 0; // Reset to first image when opening
                    lightboxImg.src = window.editModalImages[window.editCurrentIndex];
                    
                    // Update replace button data when lightbox opens
                    document.querySelectorAll('.replaceImageBtn').forEach(btn => {
                        btn.dataset.propertyId = propertyId;
                        btn.dataset.index = window.editCurrentIndex;
                    });
                    
                    // Update add more images button data
                    document.querySelectorAll('.addMoreImagesBtn').forEach(btn => {
                        btn.dataset.propertyId = propertyId;
                    });
                    
                    // Update delete button data
                    document.querySelectorAll('.deleteImageBtn').forEach(btn => {
                        btn.dataset.propertyId = propertyId;
                    });
                    
                    // Store current property data for lightbox operations
                    window.currentPropertyId = propertyId;
                    window.editModalImages = window.editModalImages;
                    window.editCurrentIndex = 0;
                    
                    document.getElementById('imageLightbox').classList.remove('hidden');
                    document.getElementById('editPropertyMap').classList.add('hidden');
                    
                    // Show the current image and update button states
                    if (window.showLightboxImage) {
                        window.showLightboxImage();
                    }
                    
                    // Update image counter when lightbox opens
                    if (typeof window.updateImageCounter === 'function') {
                        window.updateImageCounter();
                    }
                };
            }

            // Populate modal fields
            document.getElementById('editModalName').value = this.dataset.apartment || '';
            editLocationInput.value = this.dataset.location || '';
            
            // Handle price based on rental type
            const rentalType = this.dataset.rental_type || '';
            let price = this.dataset.price || '';
            
            // If it's a daily rental, convert monthly rate to daily rate for display
            if (rentalType === 'Daily rentals' && price) {
                price = (parseFloat(price) / 30).toFixed(2);
            }
            
            document.getElementById('editModalPrice').value = price;
            document.getElementById('editModalRental_Type').value = rentalType;
            document.getElementById('editModalProperty_Type').value = this.dataset.property_type || '';
            document.getElementById('editModalBedrooms').value = this.dataset.bedrooms || '';
            document.getElementById('editModalBathrooms').value = this.dataset.bathrooms || '';
            document.getElementById('editModalArea').value = this.dataset.area || '';
            document.getElementById('editModalStatus').value = status;

            // Update price label based on rental type
            function updateEditPriceLabel() {
                const rentalTypeSelect = document.getElementById('editModalRental_Type');
                const priceLabel = document.getElementById('editModalPriceLabel');
                const priceInput = document.getElementById('editModalPrice');
                
                const rentalType = rentalTypeSelect.value;
                if (rentalType === 'Daily rentals') {
                    priceLabel.textContent = 'Price per night';
                    // Convert displayed value from monthly to daily if there's already a value
                    const currentValue = parseFloat(priceInput.value);
                    if (!isNaN(currentValue) && currentValue > 0 && rentalTypeSelect.dataset.previousValue && rentalTypeSelect.dataset.previousValue !== 'Daily rentals') {
                        priceInput.value = (currentValue / 30).toFixed(2);
                    }
                } else {
                    priceLabel.textContent = 'Monthly Rent';
                    // Convert displayed value from daily to monthly if there's already a value
                    const currentValue = parseFloat(priceInput.value);
                    if (!isNaN(currentValue) && currentValue > 0 && rentalTypeSelect.dataset.previousValue === 'Daily rentals') {
                        priceInput.value = (currentValue * 30).toFixed(2);
                    }
                }
                // Store the previous value for reference
                rentalTypeSelect.dataset.previousValue = rentalType;
            }

            // Add event listener for rental type change in edit modal
            document.getElementById('editModalRental_Type').addEventListener('change', function() {
                updateEditPriceLabel();
            });

            const lat = this.dataset.latitude ? parseFloat(this.dataset.latitude) : 8.85;
            const lon = this.dataset.longitude ? parseFloat(this.dataset.longitude) : 125.09;

            // Set the hidden latitude and longitude fields
            document.getElementById('editLatitude').value = lat;
            document.getElementById('editLongitude').value = lon;

            setTimeout(() => {
                if (!editMap) initEditMap(lat, lon);

                if (editMarker) editMarker.setLatLng([lat, lon]);
                else editMarker = L.marker([lat, lon]).addTo(editMap);

                editMap.setView([lat, lon], 15);
                editMap.invalidateSize();

                if (['available','occupied'].includes(status.toLowerCase())) {
                    editMap.off('click'); 
                    editLocationInput.disabled = true; 
                } else {
                    editMap.on('click', function(e) {
                        const { lat, lng } = e.latlng;
                        if (editMarker) editMarker.setLatLng(e.latlng);
                        else editMarker = L.marker(e.latlng).addTo(editMap);
                        document.getElementById('editLatitude').value = lat;
                        document.getElementById('editLongitude').value = lng;
                        checkFormChanges();
                    });
                    editLocationInput.disabled = false; 
                }
            }, 300);

            editForm.dataset.id = propertyId;

            originalData = {
                apartment: document.getElementById('editModalName').value,
                location: editLocationInput.value,
                latitude: document.getElementById('editLatitude').value,
                longitude: document.getElementById('editLongitude').value,
                price: document.getElementById('editModalPrice').value,
                rental_type: document.getElementById('editModalRental_Type').value,
                property_type: document.getElementById('editModalProperty_Type').value,
                bedrooms: document.getElementById('editModalBedrooms').value,
                bathrooms: document.getElementById('editModalBathrooms').value,
                area: document.getElementById('editModalArea').value,
                status: status,
                image: null
            };

            setSaveBtnState(false);
            document.getElementById('editModal').classList.remove('hidden');
        });
    });
const lightbox = document.getElementById('imageLightbox');
if (lightbox) {
    const prevBtn = document.getElementById('prevImage');
    const nextBtn = document.querySelector('.nextImage'); // use class
    const closeBtn = document.getElementById('closeLightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const replaceBtn = document.querySelector('.replaceImageBtn');

    window.editModalImages = window.editModalImages || [];
    window.editCurrentIndex = window.editCurrentIndex || 0;
    window.currentPropertyId = window.currentPropertyId || null;

    // Make showLightboxImage globally accessible
    window.showLightboxImage = function() {
        if (!window.editModalImages.length) return;
        lightboxImg.src = window.editModalImages[window.editCurrentIndex];
        
        // Update ALL replace buttons' data attributes with current index and property ID
        document.querySelectorAll('.replaceImageBtn').forEach(btn => {
            btn.dataset.index = window.editCurrentIndex;
            btn.dataset.propertyId = window.currentPropertyId;
        });
        
        // Update image counter
        if (typeof window.updateImageCounter === 'function') {
            window.updateImageCounter();
        }

        // Console log the data every time the lightbox image changes
        console.log('Lightbox image changed:', {
            currentIndex: window.editCurrentIndex,
            totalImages: window.editModalImages.length,
            currentImageSrc: lightboxImg.src,
            propertyId: window.currentPropertyId,
            selectedImageForReplacement: window.editModalImages[window.editCurrentIndex]
        });
    };

    if (prevBtn) {
        prevBtn.onclick = () => {   
            if (!window.editModalImages.length) return;
            window.editCurrentIndex = (window.editCurrentIndex - 1 + window.editModalImages.length) % window.editModalImages.length;
            window.showLightboxImage();
        };
    }

    if (nextBtn) {
        nextBtn.onclick = () => {
            if (!window.editModalImages.length) return;
            window.editCurrentIndex = (window.editCurrentIndex + 1) % window.editModalImages.length;
            window.showLightboxImage();
        };
    }

    if (closeBtn) closeBtn.onclick = () => lightbox.classList.add('hidden');

    lightbox.addEventListener('click', e => { 
        if (e.target === lightbox) lightbox.classList.add('hidden'); 
    });
    
    // Add keyboard navigation support
    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('hidden')) {
            if (e.key === 'ArrowLeft' || e.key === 'a' || e.key === 'A') {
                e.preventDefault();
                if (prevBtn) prevBtn.click();
            } else if (e.key === 'ArrowRight' || e.key === 'd' || e.key === 'D') {
                e.preventDefault();
                if (nextBtn) nextBtn.click();
            } else if (e.key === 'Escape') {
                e.preventDefault();
                lightbox.classList.add('hidden');
            }
        }
    });
}

    // --- Save button ---
    saveBtn.addEventListener('click', function(e){
        e.preventDefault();
        if (saveBtn.disabled) return;

        confirmModal.classList.remove('hidden');
        confirmModal.querySelector('h2').innerText = "Are you sure you want to save changes?";

        confirmBtn.onclick = function() {
            confirmModal.classList.add('hidden');
            const propertyId = editForm.dataset.id;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Get the rental type and price
            const rentalType = document.getElementById('editModalRental_Type').value;
            let price = document.getElementById('editModalPrice').value;
            
            // Convert daily rate to monthly rate if rental type is "Daily rentals"
            if (rentalType === 'Daily rentals') {
                price = price * 30;
            }

            const formData = new FormData();
            formData.append('apartment', document.getElementById('editModalName').value);
            formData.append('location', document.getElementById('editModalLocation').value);
            formData.append('latitude', document.getElementById('editLatitude').value);
            formData.append('longitude', document.getElementById('editLongitude').value);
            formData.append('price', price); // Use converted price
            formData.append('rental_type', document.getElementById('editModalRental_Type').value);
            formData.append('property_type', document.getElementById('editModalProperty_Type').value);
            formData.append('bedrooms', document.getElementById('editModalBedrooms').value);
            formData.append('bathrooms', document.getElementById('editModalBathrooms').value);
            formData.append('area', document.getElementById('editModalArea').value);
            
            // Only append status if it has a value
            const statusValue = document.getElementById('editModalStatus').value;
            if (statusValue) {
                formData.append('status', statusValue);
            }
            
            formData.append('_token', csrfToken);
            
            // Log the form data for debugging
            console.log('Form data being sent:', {
                apartment: document.getElementById('editModalName').value,
                location: document.getElementById('editModalLocation').value,
                latitude: document.getElementById('editLatitude').value,
                longitude: document.getElementById('editLongitude').value,
                price: price,
                rental_type: document.getElementById('editModalRental_Type').value,
                property_type: document.getElementById('editModalProperty_Type').value,
                bedrooms: document.getElementById('editModalBedrooms').value,
                bathrooms: document.getElementById('editModalBathrooms').value,
                area: document.getElementById('editModalArea').value,
                status: statusValue
            });

            fetch(`/owner/properties/update/${propertyId}`, {
                method: 'POST',
                body: formData
            })
            .then(res => {
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                return res.json();
            })
            .then(response => {
                if(response.success){
                    document.getElementById('editModal').classList.add('hidden');

                    // Update modal and card images
                    if(response.image){
                        modalImage.src = `${baseUrl}/${response.image}`;
                        modalImage.dataset.images = JSON.stringify(response.images || [response.image]);
                        window.editModalImages = (response.images || [response.image]).map(img => `${baseUrl}/${img}`);

                        const cardImage = document.getElementById(`propertyImage${propertyId}`);
                        if(cardImage) cardImage.src = `${baseUrl}/${response.image}`;
                    }

                    document.getElementById('successModal').classList.remove('hidden');
                } else {
                    // Handle validation errors
                    if (response.errors) {
                        let errorMessages = [];
                        for (let field in response.errors) {
                            errorMessages.push(field + ': ' + response.errors[field].join(', '));
                        }
                        alert('Validation failed: ' + errorMessages.join('; '));
                        console.error('Validation errors:', response.errors);
                    } else {
                        alert('Failed to update property: ' + (response.error || 'Unknown error'));
                        console.error('Server error:', response);
                    }
                }
            })
            .catch(err => {
                console.error('Network error:', err);
                alert("Something went wrong while saving: " + err.message);
            });
        };
    });

    cancelBtn.addEventListener('click', function () {
        confirmModal.classList.add('hidden');
    });
});
</script>