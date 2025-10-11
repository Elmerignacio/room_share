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
        <a href="/admin/dashboard"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('admin/dashboard') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/dashboard') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">dashboard</span>
            <span id="dashboardText" class="ml-4 font-medium">Dashboard</span>
        </a>

        <!-- Apartments -->
        <a href="/admin/apartment"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('admin/apartment') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/apartment') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">apartment</span>
            <span id="apartmentsText" class="ml-4 font-medium">Apartments</span>
        </a>

        <!-- Bookings -->
        <a href="/admin/bookings"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('admin/bookings') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/bookings') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">book_online</span>
            <span id="bookingsText" class="ml-4 font-medium">Bookings</span>
        </a>

        <!-- Rentals -->
        <a href="/admin/rentals"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('admin/rentals') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/rentals') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">assignment</span>
            <span id="rentalsText" class="ml-4 font-medium">Rentals</span>
        </a>

        <!-- Messages/Chat -->
        <a href="{{ route('admin.chat') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('admin/chat') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/chat') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">message</span>
            <span id="messagesText" class="ml-4 font-medium">Messages</span>
            
            <!-- Dynamic Notification badge -->
            @if(isset($adminUnreadCount) && $adminUnreadCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $adminUnreadCount > 99 ? '99+' : $adminUnreadCount }}
                </span>
            @endif
        </a>

        <!-- Account Settings -->
        <a href="{{ route('admin.userdetails') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('admin/userdetails') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/userdetails') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">account_circle</span>
            <span id="accountText" class="ml-4 font-medium">Account Settings</span>
        </a>

        <!-- Reports -->
        <a href="/admin/reports"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('admin/reports') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/reports') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">bar_chart</span>
            <span id="reportsText" class="ml-4 font-medium">Reports</span>
        </a>

             <!-- Users -->
        <a href="{{ route('admin.users') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('admin/users') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/users') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">people</span>
            <span id="usersText" class="ml-4 font-medium">Users</span>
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
        const menuTexts = document.querySelectorAll('[id$="Text"]');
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
    const menuTexts = document.querySelectorAll('[id$="Text"]');
    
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