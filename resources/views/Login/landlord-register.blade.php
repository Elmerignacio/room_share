<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord Registration</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-4xl font-bold text-gray-800 mb-3">Landlord Registration</h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Join our platform and start managing your properties with ease. Please provide all required information to verify your identity and property ownership.</p>
            </div>
            
            <!-- Success Message -->
            @if(session('registration_success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        alert("{{ session('success_message') }}");
                        // Redirect to login page after showing the alert
                        setTimeout(function() {
                            window.location.href = "{{ route('login') }}";
                        }, 1000);
                    });
                </script>
            @endif
            
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex justify-between relative">
                    <div class="absolute top-1/2 left-0 right-0 h-1 bg-gray-200 -z-10 transform -translate-y-1/2"></div>
                    <div id="progress-bar" class="absolute top-1/2 left-0 h-1 bg-blue-500 -z-10 transform -translate-y-1/2 w-1/6"></div>
                    
                    <div class="flex flex-col items-center">
                        <div id="step1-indicator" class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center mb-2">
                            <i class="fas fa-user"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Personal</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div id="step2-indicator" class="w-8 h-8 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center mb-2">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-500">Identity</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div id="step3-indicator" class="w-8 h-8 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center mb-2">
                            <i class="fas fa-home"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-500">Ownership</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div id="step4-indicator" class="w-8 h-8 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center mb-2">
                            <i class="fas fa-building"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-500">Business</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div id="step5-indicator" class="w-8 h-8 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center mb-2">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-500">Payout</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div id="step6-indicator" class="w-8 h-8 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center mb-2">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-500">Confirm</span>
                    </div>
                </div>
            </div>
            
            <!-- Registration Form -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-1 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
                
                <form class="p-8" enctype="multipart/form-data" method="POST" action="{{ route('landlord.register.store') }}">
                    @csrf
                    <!-- Step 1: Personal Information -->
                    <div id="step1" class="step mb-10">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">1. Personal Information</h2>
                                <p class="text-gray-600">These are required para ma-verify nga legit ang landlord.</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="full_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Enter your full name" required>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="you@example.com" required>
                                <!-- Email validation message container -->
                                <div id="email-validation-message" class="mt-1 text-sm"></div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Phone Number (GCash-ready number) <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone_number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="0912 345 6789" required>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Password <span class="text-red-500">*</span></label>
                                <input type="password" id="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Create a strong password" required>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Confirm Password <span class="text-red-500">*</span></label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Confirm your password" required>
                                <!-- Password confirmation message -->
                                <div id="password-confirmation-message" class="mt-1 text-sm"></div>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Profile Picture (optional)</label>
                                <div class="flex items-center">
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="profile-picture">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <p class="text-gray-600">Drag & drop your profile picture here or <span class="text-blue-500">browse files</span></p>
                                        <p class="text-sm text-gray-500 mt-1">JPG, PNG, or GIF (Max 5MB)</p>
                                        <input type="file" id="profile-picture" name="profile_picture" class="hidden" accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end mt-8">
                            <button type="button" onclick="nextStep(1)" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold py-3 px-8 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                Next <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Step 2: Identity Verification -->
                    <div id="step2" class="step mb-10 hidden">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">2. Identity Verification</h2>
                                <p class="text-gray-600">Ginapangayo ug documents para dili ma-scam ang tenants.</p>
                            </div>
                        </div>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Valid ID (Upload) <span class="text-red-500">*</span></label>
                                <select name="valid_id_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300">
                                    <option value="">Select ID Type</option>
                                    <option value="UMID">UMID</option>
                                    <option value="Driver's License">Driver's License</option>
                                    <option value="Passport">Passport</option>
                                    <option value="PhilID">PhilID</option>
                                </select>
                                
                                <div class="mt-4">
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="valid-id">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <p class="text-gray-600">Drag & drop your valid ID here or <span class="text-blue-500">browse files</span></p>
                                        <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                                        <input type="file" id="valid-id" name="valid_id_document" class="hidden" accept="image/*,application/pdf">
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Selfie with ID (Live photo / upload) <span class="text-red-500">*</span></label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="selfie-id">
                                    <i class="fas fa-camera text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600">Capture or upload your selfie with ID or <span class="text-blue-500">browse files</span></p>
                                    <p class="text-sm text-gray-500 mt-1">JPG, PNG (Max 5MB)</p>
                                    <input type="file" id="selfie-id" name="selfie_with_id" class="hidden" accept="image/*">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Proof of Billing (optional but recommended)</label>
                                <p class="text-gray-600 text-sm mb-2">To verify address</p>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="proof-billing">
                                    <i class="fas fa-file-invoice text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600">Drag & drop your proof of billing here or <span class="text-blue-500">browse files</span></p>
                                    <p class="text-sm text-gray-500 mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                                    <input type="file" id="proof-billing" name="proof_of_billing" class="hidden" accept="image/*,application/pdf">
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-8">
                            <button type="button" onclick="prevStep(2)" class="bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-lg hover:bg-gray-400 transition duration-300">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <button type="button" onclick="nextStep(2)" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold py-3 px-8 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                Next <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Step 3: Property Ownership Verification -->
                    <div id="step3" class="step mb-10 hidden">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                <i class="fas fa-home"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">3. Property Ownership Verification</h2>
                                <p class="text-gray-600">Para mapamatud-an nga ang landlord kay legit owner or authorized representative.</p>
                            </div>
                        </div>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Choose Ownership Type: <span class="text-red-500">*</span></label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <label class="border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-400 transition duration-300 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                                        <div class="flex items-start">
                                            <input type="radio" name="ownership_type" value="owner" class="mt-1 text-blue-600">
                                            <div class="ml-3">
                                                <span class="block font-medium text-gray-800">Property Owner</span>
                                                <span class="text-sm text-gray-600">I am the legal owner of the property</span>
                                            </div>
                                        </div>
                                    </label>
                                    
                                    <label class="border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-400 transition duration-300 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                                        <div class="flex items-start">
                                            <input type="radio" name="ownership_type" value="manager" class="mt-1 text-blue-600">
                                            <div class="ml-3">
                                                <span class="block font-medium text-gray-800">Property Manager / Caretaker</span>
                                                <span class="text-sm text-gray-600">I manage the property on behalf of the owner</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Upload at least one document: <span class="text-red-500">*</span></label>
                                
                                <div class="space-y-4 mt-4">
                                    <div>
                                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="land-title">
                                            <i class="fas fa-file-contract text-2xl text-gray-400 mb-1"></i>
                                            <p class="text-gray-600">Land Title / Tax Declaration</p>
                                            <p class="text-sm text-gray-500 mt-1">Drag & drop or <span class="text-blue-500">browse files</span></p>
                                            <input type="file" id="land-title" name="land_title_document" class="hidden" accept="image/*,application/pdf">
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="lease-authority">
                                            <i class="fas fa-file-signature text-2xl text-gray-400 mb-1"></i>
                                            <p class="text-gray-600">Lease/Authority to Lease (if manager)</p>
                                            <p class="text-sm text-gray-500 mt-1">Drag & drop or <span class="text-blue-500">browse files</span></p>
                                            <input type="file" id="lease-authority" name="lease_authority_document" class="hidden" accept="image/*,application/pdf">
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="business-permit">
                                            <i class="fas fa-file-invoice-dollar text-2xl text-gray-400 mb-1"></i>
                                            <p class="text-gray-600">Business Permit (if registered)</p>
                                            <p class="text-sm text-gray-500 mt-1">Drag & drop or <span class="text-blue-500">browse files</span></p>
                                            <input type="file" id="business-permit" name="business_permit_document" class="hidden" accept="image/*,application/pdf">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-8">
                            <button type="button" onclick="prevStep(3)" class="bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-lg hover:bg-gray-400 transition duration-300">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <button type="button" onclick="nextStep(3)" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold py-3 px-8 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                Next <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Step 4: Landlord Business Details -->
                    <div id="step4" class="step mb-10 hidden">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">4. Landlord Business Details</h2>
                                <p class="text-gray-600">Kung multiple units or negosyo ang ilang apartment:</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Business Name (optional)</label>
                                <input type="text" name="business_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Enter business name">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">TIN Number (optional)</label>
                                <input type="text" name="tin_number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Enter TIN number">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Number of Rental Units <span class="text-red-500">*</span></label>
                                <input type="number" name="number_of_rental_units" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="How many units do you manage?" min="1">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Primary Property Location (City/Barangay) <span class="text-red-500">*</span></label>
                                <input type="text" name="primary_property_location" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Enter city and barangay">
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-8">
                            <button type="button" onclick="prevStep(4)" class="bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-lg hover:bg-gray-400 transition duration-300">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <button type="button" onclick="nextStep(4)" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold py-3 px-8 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                Next <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Step 5: Payout / Withdrawal Details -->
                    <div id="step5" class="step mb-10 hidden">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">5. Payout / Withdrawal Details</h2>
                                <p class="text-gray-600">Para maka-withdraw ang landlord sa rent nga muagi sa system.</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">GCash Name <span class="text-red-500">*</span></label>
                                <input type="text" name="gcash_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="Enter your GCash registered name" required>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">GCash Number <span class="text-red-500">*</span></label>
                                <input type="tel" name="gcash_number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" placeholder="0912 345 6789" required>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">GCash QR Code (optional)</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 w-full text-center cursor-pointer hover:border-blue-400 transition duration-300 file-upload-area" data-target="gcash-qr">
                                    <i class="fas fa-qrcode text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600">Drag & drop your GCash QR code here or <span class="text-blue-500">browse files</span></p>
                                    <p class="text-sm text-gray-500 mt-1">JPG, PNG, or GIF (Max 5MB)</p>
                                    <input type="file" id="gcash-qr" name="gcash_qr_code" class="hidden" accept="image/*">
                                </div>
                            </div>
                            
                            <div>
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex">
                                        <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-2"></i>
                                        <p class="text-blue-800 text-sm">Admin deducts commission before sending payout.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-8">
                            <button type="button" onclick="prevStep(5)" class="bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-lg hover:bg-gray-400 transition duration-300">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <button type="button" onclick="nextStep(5)" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold py-3 px-8 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                Next <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Step 6: Confirmation -->
                    <div id="step6" class="step mb-8 hidden">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">6. Confirmation</h2>
                            </div>
                        </div>
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                            <div class="flex">
                                <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-2"></i>
                                <p class="text-blue-800">By submitting this form, you confirm that all information provided is true and correct to the best of your knowledge.</p>
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-8">
                            <button type="button" onclick="prevStep(6)" class="bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-lg hover:bg-gray-400 transition duration-300">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 text-white font-bold py-3 px-8 rounded-lg hover:from-green-600 hover:to-green-700 transition duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                <i class="fas fa-check-circle mr-2"></i> Submit Registration
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Footer -->
            <div class="text-center mt-8 text-gray-600">
                <p>Already have an account? <a href="/login" class="text-blue-500 hover:underline font-medium">Sign in</a></p>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize with step 1 visible
        document.addEventListener('DOMContentLoaded', function() {
            showStep(1);
            
            // Set up file upload areas
            setupFileUploadAreas();
            
            // Add email validation
            const emailInput = document.getElementById('email');
            const emailValidationMessage = document.getElementById('email-validation-message');
            
            if (emailInput) {
                emailInput.addEventListener('blur', function() {
                    checkEmailExists(this.value);
                });
            }
            
            // Add password confirmation validation
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const passwordConfirmationMessage = document.getElementById('password-confirmation-message');
            
            if (passwordInput && passwordConfirmationInput) {
                passwordConfirmationInput.addEventListener('input', function() {
                    validatePasswordConfirmation();
                });
                
                passwordInput.addEventListener('input', function() {
                    validatePasswordConfirmation();
                });
            }
        });
        
        // Function to check if email already exists
        function checkEmailExists(email) {
            const emailValidationMessage = document.getElementById('email-validation-message');
            const emailInput = document.getElementById('email');
            
            if (!emailValidationMessage || !emailInput) return true;
            
            // Clear previous validation
            emailValidationMessage.textContent = '';
            emailInput.classList.remove('border-red-500', 'border-green-500');
            
            // If email is empty, don't validate
            if (!email) {
                return true;
            }
            
            // Make AJAX request to check if email exists
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/check-email', true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.exists) {
                                emailValidationMessage.textContent = 'This email address is already registered. Please use a different email or login.';
                                emailValidationMessage.className = 'mt-1 text-sm text-red-500';
                                emailInput.classList.add('border-red-500');
                                emailInput.classList.remove('border-green-500');
                            } else {
                                emailValidationMessage.textContent = 'Email address is available.';
                                emailValidationMessage.className = 'mt-1 text-sm text-green-500';
                                emailInput.classList.remove('border-red-500');
                                emailInput.classList.add('border-green-500');
                            }
                        } catch (e) {
                            // In case of parsing error, show a generic message
                            emailValidationMessage.textContent = 'Unable to verify email address. Please try again.';
                            emailValidationMessage.className = 'mt-1 text-sm text-yellow-500';
                        }
                    } else {
                        // In case of error, show a generic message
                        emailValidationMessage.textContent = 'Unable to verify email address. Please try again.';
                        emailValidationMessage.className = 'mt-1 text-sm text-yellow-500';
                    }
                }
            };
            
            xhr.send(JSON.stringify({ email: email }));
            
            // Return true for now, actual validation will happen asynchronously
            return true;
        }
        
        // Function to validate password confirmation
        function validatePasswordConfirmation() {
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const passwordConfirmationMessage = document.getElementById('password-confirmation-message');
            
            if (!passwordInput || !passwordConfirmationInput || !passwordConfirmationMessage) return true;
            
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmationInput.value;
            
            // Reset classes
            passwordConfirmationInput.classList.remove('border-red-500', 'border-green-500');
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    passwordConfirmationMessage.textContent = 'Passwords match.';
                    passwordConfirmationMessage.className = 'mt-1 text-sm text-green-500';
                    passwordConfirmationInput.classList.add('border-green-500');
                    return true;
                } else {
                    passwordConfirmationMessage.textContent = 'Passwords do not match.';
                    passwordConfirmationMessage.className = 'mt-1 text-sm text-red-500';
                    passwordConfirmationInput.classList.add('border-red-500');
                    return false;
                }
            } else if (password.length > 0) {
                // If password is entered but confirmation is empty
                passwordConfirmationMessage.textContent = 'Please confirm your password.';
                passwordConfirmationMessage.className = 'mt-1 text-sm text-red-500';
                passwordConfirmationInput.classList.add('border-red-500');
                return false;
            } else {
                // Both fields are empty
                passwordConfirmationMessage.textContent = '';
                return true;
            }
        }
        
        // Enhanced nextStep function with validation
        function nextStep(currentStep) {
            if (currentStep === 1) {
                // Validate email and password before moving to step 2
                const emailInput = document.getElementById('email');
                const passwordInput = document.getElementById('password');
                const passwordConfirmationInput = document.getElementById('password_confirmation');
                
                if (emailInput && passwordInput && passwordConfirmationInput) {
                    // Check if required fields are filled
                    const isEmailFilled = emailInput.value.trim() !== '';
                    const isPasswordFilled = passwordInput.value.trim() !== '';
                    const isPasswordConfirmationFilled = passwordConfirmationInput.value.trim() !== '';
                    
                    // If any required field is empty, don't proceed
                    if (!isEmailFilled || !isPasswordFilled || !isPasswordConfirmationFilled) {
                        alert('Please fill in all required fields.');
                        return;
                    }
                    
                    // Validate email format
                    if (!validateEmailFormat(emailInput.value)) {
                        alert('Please enter a valid email address.');
                        return;
                    }
                    
                    // Validate password confirmation
                    if (!validatePasswordConfirmation()) {
                        alert('Passwords do not match.');
                        return;
                    }
                }
            }
            
            if (currentStep < 6) {
                showStep(currentStep + 1);
            }
        }
        
        // Function to validate email format
        function validateEmailFormat(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Show a specific step
        function showStep(stepNumber) {
            // Hide all steps
            document.querySelectorAll('.step').forEach(step => {
                step.classList.add('hidden');
            });
            
            // Show the requested step
            document.getElementById('step' + stepNumber).classList.remove('hidden');
            
            // Update progress bar
            const progressBar = document.getElementById('progress-bar');
            progressBar.style.width = ((stepNumber - 1) * 20) + '%';
            
            // Update step indicators
            for (let i = 1; i <= 6; i++) {
                const indicator = document.getElementById('step' + i + '-indicator');
                if (i <= stepNumber) {
                    indicator.classList.remove('bg-gray-300', 'text-gray-500');
                    indicator.classList.add('bg-blue-500', 'text-white');
                } else {
                    indicator.classList.remove('bg-blue-500', 'text-white');
                    indicator.classList.add('bg-gray-300', 'text-gray-500');
                }
            }
        }
        
        // Move to the previous step
        function prevStep(currentStep) {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        }
        
        // Set up file upload areas
        function setupFileUploadAreas() {
            // Get all file upload areas
            const fileUploadAreas = document.querySelectorAll('.file-upload-area');
            
            fileUploadAreas.forEach(area => {
                const targetId = area.getAttribute('data-target');
                const fileInput = document.getElementById(targetId);
                
                // Click on the area triggers the file input
                area.addEventListener('click', () => {
                    fileInput.click();
                });
                
                // Handle file selection
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const fileName = this.files[0].name;
                        const fileSize = (this.files[0].size / (1024 * 1024)).toFixed(2); // in MB
                        
                        // Create a new div to display file info without replacing the input
                        let fileInfo = document.createElement('div');
                        fileInfo.className = 'file-info';
                        fileInfo.innerHTML = '<i class="fas fa-file-alt text-3xl text-blue-500 mb-2"></i>' +
                            '<p class="text-gray-700 font-medium">' + fileName + '</p>' +
                            '<p class="text-sm text-gray-500 mt-1">' + fileSize + ' MB</p>' +
                            '<p class="text-blue-500 text-sm mt-2">Click to change file</p>';
                        
                        // Remove any existing file info
                        const existingFileInfo = area.querySelector('.file-info');
                        if (existingFileInfo) {
                            area.removeChild(existingFileInfo);
                        }
                        
                        // Add the new file info
                        area.insertBefore(fileInfo, fileInput);
                    }
                });
                
                // Handle drag and drop
                area.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    area.classList.add('border-blue-500', 'bg-blue-50');
                });
                
                area.addEventListener('dragleave', () => {
                    area.classList.remove('border-blue-500', 'bg-blue-50');
                });
                
                area.addEventListener('drop', (e) => {
                    e.preventDefault();
                    area.classList.remove('border-blue-500', 'bg-blue-50');
                    
                    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                        fileInput.files = e.dataTransfer.files;
                        
                        const fileName = e.dataTransfer.files[0].name;
                        const fileSize = (e.dataTransfer.files[0].size / (1024 * 1024)).toFixed(2); // in MB
                        
                        // Create a new div to display file info without replacing the input
                        let fileInfo = document.createElement('div');
                        fileInfo.className = 'file-info';
                        fileInfo.innerHTML = '<i class="fas fa-file-alt text-3xl text-blue-500 mb-2"></i>' +
                            '<p class="text-gray-700 font-medium">' + fileName + '</p>' +
                            '<p class="text-sm text-gray-500 mt-1">' + fileSize + ' MB</p>' +
                            '<p class="text-blue-500 text-sm mt-2">Click to change file</p>';
                        
                        // Remove any existing file info
                        const existingFileInfo = area.querySelector('.file-info');
                        if (existingFileInfo) {
                            area.removeChild(existingFileInfo);
                        }
                        
                        // Add the new file info
                        area.insertBefore(fileInfo, fileInput);
                    }
                });
            });
        }
    </script>
</body>
</html>