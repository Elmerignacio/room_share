<aside class="w-64 bg-white shadow-xl border-r border-gray-200 hidden md:block">
    <div class="p-6 flex items-center space-x-3 border-b border-gray-100">
        <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-teal-600 rounded-lg flex items-center justify-center text-white font-bold shadow-md hover:shadow-lg transition-shadow duration-200">
            🏠
        </div>
        <span class="text-xl font-bold text-gray-800 tracking-tight">ROOM SHARE</span>
    </div>

    <nav class="mt-8 space-y-1 px-4">
        <!-- Dashboard -->
        <a href="/owner/dashboard"
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
           {{ request()->is('owner/dashboard') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="material-icons text-xl {{ request()->is('owner/dashboard') ? 'text-teal-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors duration-200">dashboard</span>
            <span class="ml-4 font-medium">Dashboard</span>
        </a>

        <!-- My Properties -->
        <a href="/owner/properties"
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
           {{ request()->is('owner/properties') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="material-icons text-xl {{ request()->is('owner/properties') ? 'text-teal-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors duration-200">home_work</span>
            <span class="ml-4 font-medium">My Apartment</span>
        </a>

        <!-- Bookings -->
        <a href="/owner/bookings"
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
           {{ request()->is('owner/bookings') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="material-icons text-xl {{ request()->is('owner/bookings') ? 'text-teal-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors duration-200">event</span>
            <span class="ml-4 font-medium">Bookings</span>
            <!-- Notification badge for new bookings -->
            @if(isset($notificationCount) && $notificationCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold animate-pulse">
                    {{ $notificationCount > 99 ? '99+' : $notificationCount }}
                </span>
            @endif
        </a>

        <!-- Rentals -->
        <a href="/owner/rentals"
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
           {{ request()->is('owner/rentals') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="material-icons text-xl {{ request()->is('owner/rentals') ? 'text-teal-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors duration-200">assignment</span>
            <span class="ml-4 font-medium">Rentals</span>
        </a>

        <!-- Reports -->
        <a href="/owner/reports"
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
           {{ request()->is('owner/reports') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="material-icons text-xl {{ request()->is('owner/reports') ? 'text-teal-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors duration-200">analytics</span>
            <span class="ml-4 font-medium">Reports</span>
        </a>

        <!-- GCash Payments -->
        <a href="{{ route('owner.gcash.payments') }}"
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
           {{ request()->is('owner/gcash-payments') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="material-icons text-xl {{ request()->is('owner/gcash-payments') ? 'text-teal-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors duration-200">account_balance_wallet</span>
            <span class="ml-4 font-medium">GCash Payments</span>
        </a>

        <!-- Messages -->
        <a href="{{ route('owner.chat') }}"
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group relative
           {{ request()->is('owner/chat') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="material-icons text-xl {{ request()->is('owner/chat') ? 'text-teal-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors duration-200">message</span>
            <span class="ml-4 font-medium">Messages</span>
            
            <!-- Dynamic Notification badge with debugging -->
            @if(isset($ownerUnreadCount))
                @if($ownerUnreadCount > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold animate-pulse relative group/badge cursor-pointer"
                          title="{{ $ownerUnreadCount }} unread message{{ $ownerUnreadCount > 1 ? 's' : '' }}">
                        {{ $ownerUnreadCount > 99 ? '99+' : $ownerUnreadCount }}
                        <!-- Tooltip Popup -->
                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-2 bg-gray-900 text-white text-xs rounded-lg opacity-0 invisible group-hover/badge:opacity-100 group-hover/badge:visible transition-all duration-200 whitespace-nowrap z-50">
                            {{ $ownerUnreadCount }} unread message{{ $ownerUnreadCount > 1 ? 's' : '' }} from Admin
                            <!-- Arrow -->
                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
                        </div>
                    </span>
                @else
                    <!-- Debug: Show gray badge when count is 0 -->
                    <span class="ml-auto bg-gray-400 text-white text-xs rounded-full px-2 py-1 font-semibold"
                          title="No unread messages">0</span>
                @endif
            @else
                <!-- Debug: Show red badge when variable is not set -->
                <span class="ml-auto bg-red-600 text-white text-xs rounded-full px-2 py-1 font-semibold"
                      title="Variable not set">no data</span>
            @endif
        </a>

        <!-- Account Settings -->
        <a href="{{ route('owner.userdetails') }}"
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
           {{ request()->is('owner/userdetails') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="material-icons text-xl {{ request()->is('owner/userdetails') ? 'text-teal-600' : 'text-gray-400 group-hover:text-teal-500' }} transition-colors duration-200">account_circle</span>
            <span class="ml-4 font-medium">Account Settings</span>
        </a>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" 
                class="w-full flex items-center px-4 py-3 text-gray-600 hover:bg-red-50 hover:text-red-600 rounded-lg transition-all duration-200 group">
                <span class="material-icons text-xl text-gray-400 group-hover:text-red-500 transition-colors duration-200">logout</span>
                <span class="ml-4 font-medium">Logout</span>
            </button>
        </form>

    </nav>
</aside>