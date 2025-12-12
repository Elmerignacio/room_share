<aside id="sidebar" class="w-64 bg-gray-900 text-gray-300 shadow-2xl border-r border-gray-800 hidden md:block transition-all duration-300 ease-in-out">
    <div class="p-5 flex items-center justify-center border-b border-gray-800">
        <img src="/logo/logo2.png" alt="Logo" class="w-30 h-30 ounded-lg shadow-lg">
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
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('admin/apartment') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/apartment') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">apartment</span>
            <span id="apartmentsText" class="ml-4 font-medium">Apartments</span>
            
            @if(isset($adminPendingPropertyCount) && $adminPendingPropertyCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $adminPendingPropertyCount > 99 ? '99+' : $adminPendingPropertyCount }}
                </span>
            @endif
        </a>

        <!-- Applications -->
        <a href="/admin/application"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('admin/application') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/application') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">book_online</span>
            <span id="applicationsText" class="ml-4 font-medium">Applications</span>
            
            @if(isset($adminPendingApplicationCount) && $adminPendingApplicationCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $adminPendingApplicationCount > 99 ? '99+' : $adminPendingApplicationCount }}
                </span>
            @endif
        </a>

        <!-- Request Visit -->
        <a href="/admin/requestvisit"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('admin/requestvisit') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/requestvisit') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">person_search</span>
            <span id="requestVisitText" class="ml-4 font-medium">Request Visit</span>
            
            @if(isset($adminPendingVisitRequestCount) && $adminPendingVisitRequestCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $adminPendingVisitRequestCount > 99 ? '99+' : $adminPendingVisitRequestCount }}
                </span>
            @endif
        </a>

        <!-- GCash Payment -->
        <a href="/admin/payment"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('admin/payment') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/payment') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">payments</span>
            <span id="paymentText" class="ml-4 font-medium">Gcash Payment</span>
            @if(isset($adminPendingPaymentCount) && $adminPendingPaymentCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $adminPendingPaymentCount > 99 ? '99+' : $adminPendingPaymentCount }}
                </span>
            @endif
        </a>

        <!-- Rentals -->
        <a href="/admin/rentals"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group
           {{ request()->is('admin/rentals') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/rentals') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">assignment</span>
            <span id="rentalsText" class="ml-4 font-medium">Rentals</span>
        </a>

        <!-- Messages -->
        <a href="{{ route('admin.chat') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group relative
           {{ request()->is('admin/chat') ? 'bg-gradient-to-r from-cyan-600/30 to-blue-600/30 text-cyan-300 border-l-4 border-cyan-500' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-200' }}">
            <span class="material-icons text-xl {{ request()->is('admin/chat') ? 'text-cyan-400' : 'text-gray-500 group-hover:text-cyan-400' }} transition-colors duration-200">message</span>
            <span id="messagesText" class="ml-4 font-medium">Messages</span>
            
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
            @if(isset($adminPendingUserCount) && $adminPendingUserCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse">
                    {{ $adminPendingUserCount > 99 ? '99+' : $adminPendingUserCount }}
                </span>
            @endif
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