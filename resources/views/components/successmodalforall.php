
<div id="successModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-lg text-center">
    
    <div class="flex justify-center mb-4">
      <div class="bg-green-100 text-green-600 w-14 h-14 flex items-center justify-center rounded-full">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
    </div>

    <h2 id="successTitle" class="text-xl font-bold text-gray-800 mb-2">Success</h2>
    <p id="successMessage" class="text-gray-600 mb-6">Action completed successfully.<p>

    <button onclick="closeSuccessModal()" 
            class="w-full py-2.5 bg-teal-700 hover:bg-teal-800 text-white font-medium rounded-lg transition">
      OK
    </button>
  </div>
</div>

<script>
  function closeSuccessModal() {
    document.getElementById('successModal').classList.add('hidden');
    window.location.href = window.location.href; 
  }
</script>


<!-- <div id="confirmModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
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
</div> -->