<!-- Navbar -->
  <header class="w-full bg-white shadow-sm">
  <div class="max-w-7xl mx-auto flex justify-between items-center px-4 py-3">
    <!-- Logo -->
    <div class="flex items-center space-x-2">
      <a href="{{ route('landing') }}">
        <span class="text-green-600 font-bold text-2xl">Room Share</span>
      </a>
    </div>

    <!-- Search Bar -->
    <div class="hidden md:flex flex-1 max-w-lg mx-6">
      <form method="GET" action="/" class="flex w-full">
        <input type="text" name="search" placeholder="Search for a place" value="{{ request('search') }}"
          class="w-full border rounded-l px-4 py-2 focus:outline-none">
        <button type="submit" class="bg-gray-200 border rounded-r px-4">🔍</button>
      </form>
    </div>

    <!-- Links -->
    <div class="flex items-center space-x-4 text-sm">
      <a href="#" class="hover:text-green-600">Support</a>
      <a href="#" class="hover:text-green-600">Post for free</a>
      <button class="bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500">
        Help me find a place
      </button>

        @if(isset($user) && is_array($user) && isset($user['id']) && $user['id'])
          <!-- ✅ If logged in -->
          <div class="flex items-center space-x-3">
              <!-- User Avatar -->
              @if(isset($user['avatar']) && $user['avatar'])
                <img src="{{ $user['avatar'] }}" alt="Profile Photo" class="w-8 h-8 rounded-full object-cover">
              @else
                <div class="bg-gray-200 border-2 border-dashed rounded-full w-8 h-8 flex items-center justify-center text-gray-500">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
              @endif

              <span class="text-gray-700 font-medium">
                <span class="text-green-600">{{ $user['name'] ?? '' }}</span>
              </span>

              @if(isset($user['role']) && strtolower($user['role']) === 'landlord')
                  <a href="/owner/dashboard" class="hover:text-green-600 font-semibold">Dashboard</a>
              @elseif(isset($user['role']) && (strtolower($user['role']) === 'admin' || strtolower($user['role']) === 'admin_support'))
                  <a href="/admin/dashboard" class="hover:text-green-600 font-semibold">Admin Panel</a>
              @endif

              <!-- Account link for clients -->
              @if(isset($user['role']) && strtolower($user['role']) === 'client')
                  <a href="{{ route('client.account') }}" class="hover:text-green-600 font-semibold relative">
                      Account
                      @if(isset($pendingRentalRequestsCount) && $pendingRentalRequestsCount > 0)
                          <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                              {{ $pendingRentalRequestsCount }}
                          </span>
                      @endif
                  </a>
              @endif

              <form action="{{ route('logout') }}" method="POST" class="inline">
                  @csrf
                  <button type="submit" 
                          class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                      Logout
                  </button>
              </form>
          </div>
        @else
          <a href="/login" class="hover:text-green-600 font-semibold">Login</a>
        @endif
    </div>
  </div>

  <!-- Mobile Search -->
  <div class="md:hidden px-4 pb-3">
    <form method="GET" action="/">
      <input type="text" name="search" placeholder="Search for a place" value="{{ request('search') }}"
        class="w-full border rounded px-4 py-2 focus:outline-none">
    </form>
  </div>
</header>