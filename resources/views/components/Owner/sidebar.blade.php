<aside id="sidebar" class="w-64 bg-gray-900 text-gray-300 shadow-2xl border-r border-gray-800 hidden md:block transition-all duration-300 ease-in-out">
    <div class="p-5 flex items-center justify-between border-b border-gray-800">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-lg flex items-center justify-center text-white font-bold shadow-lg">
                🏠
            </div>
            <span id="logoText" class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500 tracking-tight">ROOM SHARE</span>
        </div>
        <button id="toggleSidebar" class="text-gray-400 hover:text-white transition-colors">
            <span class="material-icons">chevron_left</span>
        </button>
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
        <a href="/owner/properties"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/properties') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/properties') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">home_work</span>
            <span id="propertiesText" class="ml-4 font-medium">My Apartment</span>
        </a>

        <!-- Bookings -->
        <a href="/owner/bookings"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('owner/bookings') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/bookings') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">event</span>
            <span id="bookingsText" class="ml-4 font-medium">Bookings</span>
            <!-- Notification badge for new bookings - COMPLETELY REMOVED as per user request -->
        </a>

        <!-- Rentals -->
        <a href="/owner/rentals"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/rentals') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/rentals') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">assignment</span>
            <span id="rentalsText" class="ml-4 font-medium">Rentals</span>
        </a>

   

        <!-- GCash Payments -->
        <a href="{{ route('owner.gcash.payments') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('owner/gcash-payments') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/gcash-payments') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">account_balance_wallet</span>
            <span id="paymentsText" class="ml-4 font-medium">GCash Payments</span>
        </a>

        <!-- Messages -->
        <a href="{{ route('owner.chat') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('owner/chat') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('owner/chat') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">message</span>
            <span id="messagesText" class="ml-4 font-medium">Messages</span>
            
            <!-- Dynamic Notification badge -->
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
    // Apply sidebar state immediately on load to prevent flicker
    const isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    
    // Apply the state before the page fully renders
    if (isSidebarCollapsed) {
        const sidebar = document.getElementById('sidebar');
        const logoText = document.getElementById('logoText');
        const menuTexts = document.querySelectorAll('[id$="Text"]:not([id$="Badge"])');
        const toggleBtn = document.getElementById('toggleSidebar');
        
        if (sidebar && logoText && menuTexts.length > 0 && toggleBtn) {
            sidebar.classList.remove('w-64');
            sidebar.classList.add('w-20');
            logoText.classList.add('hidden');
            menuTexts.forEach(text => text.classList.add('hidden'));
            toggleBtn.innerHTML = '<span class="material-icons">chevron_right</span>';
        }
    }
})();

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const logoText = document.getElementById('logoText');
    const menuTexts = document.querySelectorAll('[id$="Text"]:not([id$="Badge"])');
    
    // Check if sidebar state is saved in localStorage
    const isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    
    // No need to apply state again here since it's done above
    
    toggleBtn.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default behavior
        e.stopPropagation(); // Stop event propagation
        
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
        logoText.classList.add('hidden');
        menuTexts.forEach(text => text.classList.add('hidden'));
        toggleBtn.innerHTML = '<span class="material-icons">chevron_right</span>';
    }
    
    function expandSidebar() {
        sidebar.classList.remove('w-20');
        sidebar.classList.add('w-64');
        logoText.classList.remove('hidden');
        menuTexts.forEach(text => text.classList.remove('hidden'));
        toggleBtn.innerHTML = '<span class="material-icons">chevron_left</span>';
    }
});
</script>