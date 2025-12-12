<aside id="sidebar" class="w-64 bg-gray-900 text-gray-300 shadow-2xl border-r border-gray-800 hidden md:block transition-all duration-300 ease-in-out">
   <div class="p-5 flex items-center justify-center border-b border-gray-800">
        <img src="/logo/logo2.png" alt="Logo" class="w-30 h-30 ounded-lg shadow-lg">
    </div>

    <nav class="mt-6 space-y-1 px-3">
        <!-- Dashboard -->
        <a href="/owner/dashboard"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/dashboard') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/dashboard') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">dashboard</span>
            <span id="dashboardText" class="ml-4 font-medium">Dashboard</span>
        </a>

        <!-- My Properties -->
        <a href="/owner/properties" id="propertiesLink"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/properties') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/properties') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">home_work</span>
            <span id="propertiesText" class="ml-4 font-medium">My Apartment</span>
            @if(isset($approvedAvailablePropertiesCount) && $approvedAvailablePropertiesCount > 0)
                <span id="propertiesBadge" class="ml-auto bg-green-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold animate-pulse">
                    {{ $approvedAvailablePropertiesCount }}
                </span>
            @endif
        </a>

        <!-- Bookings / Applications -->
        <a href="/landlord/application"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('landlord/application') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('landlord/application') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">event</span>
            <span id="bookingsText" class="ml-4 font-medium">Applications</span>
            @if(isset($combinedLandlordApplicationCount) && $combinedLandlordApplicationCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $combinedLandlordApplicationCount > 99 ? '99+' : $combinedLandlordApplicationCount }}
                </span>
            @endif
        </a>

        <!-- Rentals -->
        <a href="/owner/rentals"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/rentals') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/rentals') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">assignment</span>
            <span id="rentalsText" class="ml-4 font-medium">Rentals</span>
        </a>

        <!-- Request Visit -->
        <a href="/owner/requestvisit"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('owner/requestvisit') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/requestvisit') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">person_search</span>
            <span id="requestVisitText" class="ml-4 font-medium">Request Visit</span>
            @if(isset($forLandlordReviewVisitRequestCount) && $forLandlordReviewVisitRequestCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $forLandlordReviewVisitRequestCount > 99 ? '99+' : $forLandlordReviewVisitRequestCount }}
                </span>
            @endif
        </a>

        <!-- GCash Payments -->
        <a href="{{ route('owner.gcash.payments') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/gcash-payments') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/gcash-payments') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">account_balance_wallet</span>
            <span id="paymentsText" class="ml-4 font-medium">GCash Payments</span>
            @if(isset($landlordConfirmationPaymentCount) && $landlordConfirmationPaymentCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $landlordConfirmationPaymentCount > 99 ? '99+' : $landlordConfirmationPaymentCount }}
                </span>
            @endif
        </a>

            <!-- Report Problem -->
        <a href="{{ route('owner.reportproblem') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/reportproblem') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/reportproblem') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">report_problem</span>
            <span id="reportProblemText" class="ml-4 font-medium">Report List</span>
            @if(isset($pendingReportCount) && $pendingReportCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $pendingReportCount > 99 ? '99+' : $pendingReportCount }}
                </span>
            @endif
        </a>

 
        <!-- Messages -->
        <a href="{{ route('owner.chat') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('owner/chat') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/chat') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">message</span>
            <span id="messagesText" class="ml-4 font-medium">Messages</span>
            
            @if(isset($ownerUnreadCount) && $ownerUnreadCount > 0)
                <span id="messagesBadge" class="ml-auto bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold animate-pulse absolute right-3">
                    {{ $ownerUnreadCount > 99 ? '99+' : $ownerUnreadCount }}
                </span>
            @endif
        </a>

        <!-- Account Settings -->
        <a href="{{ route('owner.userdetails') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/userdetails') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/userdetails') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">account_circle</span>
            <span id="accountText" class="ml-4 font-medium">Account Settings</span>
        </a>

        <!-- Reports -->
        <a href="/owner/reports"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/reports') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/reports') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">analytics</span>
            <span id="reportsText" class="ml-4 font-medium">Reports</span>
        </a>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST" class="mt-8">
            @csrf
            <button type="submit" 
                class="w-full flex items-center px-4 py-3 text-gray-400 hover:bg-red-900/30 hover:text-red-400 rounded-xl transition-all duration-300 group">
                <span class="material-icons text-xl text-gray-500 group-hover:text-red-400 transition-colors duration-200">logout</span>
                <span id="logoutText" class="ml-4 font-medium">Logout</span>
            </button>
        </form>
    </nav>
</aside>

<script>
(function() {
    const isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isSidebarCollapsed) {
        const sidebar = document.getElementById('sidebar');
        const menuTexts = document.querySelectorAll('[id$="Text"]:not([id$="Badge"])');
        const toggleBtn = document.getElementById('toggleSidebar');
        if (sidebar && menuTexts.length > 0 && toggleBtn) {
            sidebar.classList.remove('w-64');
            sidebar.classList.add('w-20');
            menuTexts.forEach(text => text.classList.add('hidden'));
            toggleBtn.innerHTML = '<span class="material-icons">chevron_right</span>';
        }
    }
})();

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const menuTexts = document.querySelectorAll('[id$="Text"]:not([id$="Badge"])');
    
    toggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (sidebar.classList.contains('w-64')) {
            collapseSidebar();
            localStorage.setItem('sidebarCollapsed', 'true');
        } else {
            expandSidebar();
            localStorage.setItem('sidebarCollapsed', 'false');
        }
    });
    
    function collapseSidebar() {
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-20');
        menuTexts.forEach(text => text.classList.add('hidden'));
        toggleBtn.innerHTML = '<span class="material-icons">chevron_right</span>';
    }
    
    function expandSidebar() {
        sidebar.classList.remove('w-20');
        sidebar.classList.add('w-64');
        menuTexts.forEach(text => text.classList.remove('hidden'));
        toggleBtn.innerHTML = '<span class="material-icons">chevron_left</span>';
    }
    
    // Add click handler for properties link to dismiss notification badge
    // Only when actually navigating to the properties page
    const propertiesLink = document.getElementById('propertiesLink');
    const propertiesBadge = document.getElementById('propertiesBadge');
    
    if (propertiesLink && propertiesBadge) {
        propertiesLink.addEventListener('click', function(e) {
            // Check if we're actually navigating to the properties page (not from the properties page itself)
            const currentPath = window.location.pathname;
            const targetPath = this.getAttribute('href');
            
            // Only hide the badge if we're navigating FROM a different page TO the properties page
            if (currentPath !== targetPath) {
                // Hide the badge immediately
                propertiesBadge.style.display = 'none';
                
                // Send request to server to mark as viewed
                fetch('/dismiss-property-notification', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        action: 'dismiss_property_notification',
                        mark_as_viewed: true
                    })
                }).catch(error => {
                    console.log('Notification dismissal request failed:', error);
                });
            }
        });
    }
});
</script>