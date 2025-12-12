<!-- Edit Profile Modal -->
<div id="editProfileModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex justify-center items-center z-50 p-4 hidden transition-all duration-300 overflow-y-auto">
  <div class="bg-gradient-to-br from-white to-gray-50 w-full max-w-md md:max-w-2xl rounded-3xl shadow-2xl overflow-hidden relative border border-gray-100 transform transition-all duration-300 scale-95 hover:scale-100 my-8 max-h-[90vh] overflow-y-auto">
    
    <!-- Modal Header -->
    <div class="p-6 md:p-8 border-b border-gray-200">
      <div class="flex justify-between items-center">
        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Edit Profile</h2>
        <button onclick="closeEditProfileModal()" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
    </div>
    
    <!-- Modal Body -->
    <div class="p-6 md:p-8">
      <form id="editProfileForm" class="space-y-6">
        <!-- Profile Photo -->
        <div class="flex flex-col items-center">
          <div class="relative">
            <div id="profileImagePreview" class="w-24 h-24 rounded-full bg-gray-200 border-2 border-dashed flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <input type="file" id="profileImageInput" class="hidden" accept="image/*">
            <button type="button" onclick="document.getElementById('profileImageInput').click()" class="absolute bottom-0 right-0 bg-blue-500 rounded-full p-1 text-white hover:bg-blue-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
              </svg>
            </button>
          </div>
          <p class="text-sm text-gray-500 mt-2">Click to change photo</p>
        </div>
        
        <!-- Personal Information -->
        <div>
          <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
              <input type="text" id="editFirstName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
              <input type="text" id="editLastName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
          </div>
        </div>
        
        <!-- Contact Information -->
        <div>
          <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
              <input type="email" id="editEmail" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" readonly>
              <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
              <input type="tel" id="editPhone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
          </div>
        </div>
        
        <!-- Preferences -->
        <div>
          <h3 class="text-lg font-medium text-gray-900 mb-4">Preferences</h3>
          <div class="space-y-3">
            <div class="flex items-start">
              <div class="flex items-center h-5">
                <input id="editNotifications" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
              </div>
              <div class="ml-3 text-sm">
                <label for="editNotifications" class="font-medium text-gray-700">Property Notifications</label>
                <p class="text-gray-500">Receive alerts for new properties matching your preferences</p>
              </div>
            </div>
            <div class="flex items-start">
              <div class="flex items-center h-5">
                <input id="editOffers" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
              </div>
              <div class="ml-3 text-sm">
                <label for="editOffers" class="font-medium text-gray-700">Special Offers</label>
                <p class="text-gray-500">Get notified about rental promotions and discounts</p>
              </div>
            </div>
            <div class="flex items-start">
              <div class="flex items-center h-5">
                <input id="editNewsletter" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
              </div>
              <div class="ml-3 text-sm">
                <label for="editNewsletter" class="font-medium text-gray-700">Newsletter</label>
                <p class="text-gray-500">Receive helpful articles and blog posts</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
          <button type="button" onclick="closeEditProfileModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
            Cancel
          </button>
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  // Function to open the edit profile modal
  function openEditProfileModal() {
    // Get user data from the page
    const userData = window.userData || {};
    
    // Populate form fields with current user data
    document.getElementById('editFirstName').value = userData.firstName || '';
    document.getElementById('editLastName').value = userData.lastName || '';
    document.getElementById('editEmail').value = userData.email || '';
    document.getElementById('editPhone').value = userData.phone || '';
    
    // Set checkbox values
    document.getElementById('editNotifications').checked = userData.notifications !== undefined ? userData.notifications : true;
    document.getElementById('editOffers').checked = userData.offers || false;
    document.getElementById('editNewsletter').checked = userData.newsletter !== undefined ? userData.newsletter : true;
    
    // Show the modal
    document.getElementById('editProfileModal').classList.remove('hidden');
  }
  
  // Function to close the edit profile modal
  function closeEditProfileModal() {
    document.getElementById('editProfileModal').classList.add('hidden');
  }
  
  // Handle profile image preview
  document.getElementById('profileImageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const preview = document.getElementById('profileImagePreview');
        preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full rounded-full object-cover">`;
      }
      reader.readAsDataURL(file);
    }
  });

  // Handle form submission
  document.getElementById('editProfileForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Create FormData object to handle file uploads
    const formData = new FormData();
    
    // Add form fields to FormData
    formData.append('firstName', document.getElementById('editFirstName').value);
    formData.append('lastName', document.getElementById('editLastName').value);
    formData.append('email', document.getElementById('editEmail').value);
    formData.append('phone', document.getElementById('editPhone').value);
    formData.append('notifications', document.getElementById('editNotifications').checked);
    formData.append('offers', document.getElementById('editOffers').checked);
    formData.append('newsletter', document.getElementById('editNewsletter').checked);
    
    // Add profile picture if selected
    const profileImageInput = document.getElementById('profileImageInput');
    if (profileImageInput.files[0]) {
        formData.append('profile_picture', profileImageInput.files[0]);
    }

    // Send data to server
    fetch('/client/account/update', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      },
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Update the user data in the page
        window.userData.firstName = document.getElementById('editFirstName').value;
        window.userData.lastName = document.getElementById('editLastName').value;
        window.userData.phone = document.getElementById('editPhone').value;
        window.userData.notifications = document.getElementById('editNotifications').checked;
        window.userData.offers = document.getElementById('editOffers').checked;
        window.userData.newsletter = document.getElementById('editNewsletter').checked;
        
        // Update the display name in the header
        const nameElement = document.querySelector('.text-green-600');
        if (nameElement) {
          nameElement.textContent = document.getElementById('editFirstName').value + ' ' + document.getElementById('editLastName').value;
        }
        
        // Update profile picture if it was changed
        if (data.avatar) {
          window.userData.avatar = data.avatar;
          // Update the profile picture in the account view
          const profileImg = document.querySelector('.rounded-xl.object-cover');
          if (profileImg) {
            profileImg.src = data.avatar;
          }
        }
        
        // Show success message
        alert(data.message);
        closeEditProfileModal();
        
        // Reload the page to reflect changes
        location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred while updating your profile. Please try again.');
    });
  });
  
  // Close modal when clicking outside
  document.getElementById('editProfileModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeEditProfileModal();
    }
  });
</script>