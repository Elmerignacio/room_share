<div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-2xl p-6 shadow-sm">
  <div class="flex items-center mb-6">
    <div class="bg-blue-100 p-3 rounded-xl mr-4">
      <i class="fas fa-mobile-alt text-blue-600 text-2xl"></i>
    </div>
    <div>
      <h4 class="text-xl font-bold text-gray-800">
        @if(isset($isOwnerView) && $isOwnerView)
          Your GCash Information for Receiving Payments
        @else
          GCash Payment Instructions
        @endif
      </h4>
      <p class="text-gray-600 text-sm">
        @if(isset($isOwnerView) && $isOwnerView)
          Share these details with your clients for payments
        @else
          Follow these steps to complete your payment
        @endif
      </p>
    </div>
  </div>
  
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- GCash Account Details -->
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
      <h5 class="font-bold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-user-circle text-blue-500 mr-2"></i>
        GCash Account Details
      </h5>
      
      <div class="space-y-4">
        <div class="flex items-start">
          <div class="bg-blue-100 p-2 rounded-lg mr-3 mt-1">
            <i class="fas fa-user text-blue-600"></i>
          </div>
          <div>
            <p class="text-xs text-gray-500 uppercase tracking-wide">Account Name</p>
            <p class="font-semibold text-gray-800">{{ $gcash_account_name ?? 'Not provided' }}</p>
          </div>
        </div>
        
        <div class="flex items-start">
          <div class="bg-blue-100 p-2 rounded-lg mr-3 mt-1">
            <i class="fas fa-hashtag text-blue-600"></i>
          </div>
          <div>
            <p class="text-xs text-gray-500 uppercase tracking-wide">Mobile Number</p>
            <p class="font-semibold text-gray-800">{{ $gcash_account_number ?? 'Not provided' }}</p>
          </div>
        </div>
      </div>
      
      @if(isset($showReferenceField) && $showReferenceField)
      <div class="mt-6 pt-4 border-t border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">Payment Reference</p>
        <div class="flex">
          <input type="text" id="paymentReference" name="payment_reference" class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter GCash reference number">
          <button type="button" class="bg-gray-200 hover:bg-gray-300 px-4 rounded-r-lg text-gray-700 transition-colors" onclick="copyToClipboard('paymentReference')">
            <i class="fas fa-copy"></i>
          </button>
        </div>
      </div>
      @endif
    </div>
    
    <!-- GCash QR Code -->
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
      <h5 class="font-bold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-qrcode text-blue-500 mr-2"></i>
        @if(isset($isOwnerView) && $isOwnerView)
          Your QR Code
        @else
          Scan to Pay
        @endif
      </h5>
      
      <div class="flex flex-col items-center">
        @if(isset($gcash_qr_code) && $gcash_qr_code)
          <div class="relative group">
            <img src="{{ $gcash_qr_code }}" alt="GCash QR Code" class="w-64 h-64 object-contain p-2 bg-white border-2 border-gray-200 rounded-xl shadow-md">
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 rounded-xl transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
              <button onclick="downloadQRCode('{{ $gcash_qr_code }}')" class="bg-white rounded-full p-3 shadow-lg transform scale-90 group-hover:scale-100 transition-transform duration-300">
                <i class="fas fa-download text-blue-600"></i>
              </button>
            </div>
          </div>
          <p class="text-gray-600 text-center mt-4">
            @if(isset($isOwnerView) && $isOwnerView)
              Share this QR code with clients for payments
            @else
              Scan this QR code with your GCash app to pay
            @endif
          </p>
          <button onclick="downloadQRCode('{{ $gcash_qr_code }}')" class="mt-3 text-blue-600 hover:text-blue-800 font-medium flex items-center">
            <i class="fas fa-download mr-2"></i> Download QR Code
          </button>
        @else
          <div class="bg-gray-100 border-2 border-dashed border-gray-300 rounded-xl w-64 h-64 flex items-center justify-center">
            <div class="text-center p-4">
              <i class="fas fa-qrcode text-gray-400 text-4xl mb-3"></i>
              <p class="text-gray-500 text-sm">No QR code available</p>
            </div>
          </div>
          <p class="text-gray-500 text-center mt-4">
            @if(isset($isOwnerView) && $isOwnerView)
              You haven't uploaded a GCash QR code yet
            @else
              Owner has not uploaded a GCash QR code
            @endif
          </p>
        @endif
      </div>
    </div>
  </div>
  
  <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
    <div class="flex">
      <i class="fas fa-exclamation-circle text-yellow-600 mt-0.5 mr-3"></i>
      <div>
        <p class="font-semibold text-yellow-800 mb-1">
          @if(isset($isOwnerView) && $isOwnerView)
            Important Information for Receiving Payments
          @else
            Important Payment Instructions
          @endif
        </p>
        <p class="text-sm text-yellow-700">
          @if(isset($showReferenceField) && $showReferenceField)
            After making the payment, please save the GCash reference number and enter it above. The owner will verify your payment using this reference.
          @elseif(isset($isOwnerView) && $isOwnerView)
            When clients make payments to you, they will provide a reference number. Use this number to verify their payments in the section below.
          @else
            Please save the GCash reference number after making your payment. You'll need to provide it to the client for verification.
          @endif
        </p>
      </div>
    </div>
  </div>
</div>

<script>
function copyToClipboard(elementId) {
  const element = document.getElementById(elementId);
  element.select();
  document.execCommand('copy');
  
  // Show feedback
  const originalText = element.value;
  element.value = 'Copied!';
  setTimeout(() => {
    element.value = originalText;
  }, 2000);
}

function downloadQRCode(qrCodeUrl) {
  // Create a temporary link element
  const link = document.createElement('a');
  link.href = qrCodeUrl;
  link.download = 'gcash-qr-code.png';
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}
</script>