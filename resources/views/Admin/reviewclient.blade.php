<x-layout />
<x-admin.sidebar />

<main class="flex-1 p-6 overflow-y-auto">
    <x-header />

    <div class="bg-white rounded-xl shadow p-6 mt-6">
        <h2 class="text-xl font-semibold mb-4">Booking Review (Static Example)</h2>

        <form class="space-y-4">

            <!-- Personal Information -->
            <h3 class="text-lg font-semibold mb-2">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-1">Full Name</label>
                    <input type="text" value="John Doe" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Email</label>
                    <input type="email" value="john@example.com" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Phone</label>
                    <input type="text" value="09123456789" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Date of Birth</label>
                    <input type="date" value="1990-01-01" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
            </div>

            <!-- Apartment Details -->
            <h3 class="text-lg font-semibold mb-2 pt-4">Apartment Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-1">Apartment Selected</label>
                    <input type="text" value="Modern Downtown Loft" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Lease Start Date</label>
                    <input type="date" value="2025-09-01" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Lease End Date</label>
                    <input type="date" value="2026-08-31" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Number of Tenants</label>
                    <input type="number" value="2" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
            </div>

            <!-- Identification -->
            <h3 class="text-lg font-semibold mb-2 pt-4">Identification</h3>
            <div>
                <label class="block text-gray-700 mb-1">Valid ID</label>
                <img id="idImage" src="{{ asset('uploads/1756468344_angkol.jpg') }}" 
                     alt="Valid ID" 
                     class="w-64 h-auto border rounded-md cursor-pointer"/>
            </div>
    
            <!-- Payment Information -->
            <h3 class="text-lg font-semibold mb-2 pt-4">Payment Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-1">Initial Deposit / Down Payment</label>
                    <input type="text" value="$500" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Payment Method</label>
                    <input type="text" value="Bank Transfer" readonly
                        class="w-full border rounded-md p-2 bg-gray-100"/>
                </div>
            </div>

            <!-- Booking Status -->
            <div class="pt-4">
                <label class="block text-gray-700 mb-1">Booking Status</label>
                <select class="w-full border rounded-md p-2 focus:ring-2 focus:ring-teal-500">
                    <option>Pending</option>
                    <option>Approved</option>
                    <option>Rejected</option>
                </select>
            </div>

            <!-- Admin Actions -->
            <div class="flex space-x-4 pt-4">
                <button type="button" class="bg-teal-500 text-white px-4 py-2 rounded-md hover:bg-teal-600">
                    Update Status
                </button>
                <button type="button" class="border px-4 py-2 rounded-md hover:bg-gray-100">
                    Cancel
                </button>
            </div>

        </form>
    </div>
</main>

<!-- Lightbox Overlay -->
<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50">
    <img id="lightboxImg" src="" class="max-h-[90%] max-w-[90%] rounded-md shadow-lg"/>
</div>

<script>
    const idImage = document.getElementById('idImage');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');

    idImage.addEventListener('click', () => {
        lightboxImg.src = idImage.src;
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
    });

    lightbox.addEventListener('click', () => {
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
    });
</script>
