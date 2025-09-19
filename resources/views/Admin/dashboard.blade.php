
<x-layout />
<x-admin.sidebar />
    


 
<main class="flex-1 p-6 overflow-y-auto">

        <x-header />
     
      <div class="mt-6">
         @if(session('user_name'))
            <h2 class="text-xl font-bold">Welcome, {{ session('user_name') }}</h2>
        @else
            <h2 class="text-xl font-bold">Welcome, Guest</h2>
        @endif

        <p class="text-gray-500">Overview of your rental management system</p>
      </div>

      <!-- Stats Section -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
       <div class="bg-white shadow-md p-4 rounded-lg">
          <h3 class="text-gray-500">Total Properties</h3>
          <p class="text-2xl font-bold">{{ $totalProperties }}</p>
          <span class="text-sm bg-gray-100 px-2 py-1 rounded">{{ $availableProperties }} available</span>
      </div>

        <div class="bg-white shadow-md p-4 rounded-lg">
          <h3 class="text-gray-500">Pending Requests</h3>
          <p class="text-2xl font-bold">{{ $pendingProperties }}</p>
          <span class="text-sm {{ $pendingProperties > 0 ? 'text-orange-600' : 'text-green-600' }}">{{ $pendingProperties > 0 ? 'Requires attention' : 'All caught up!' }}</span>
        </div>
        <div class="bg-white shadow-md p-4 rounded-lg">
          <h3 class="text-gray-500">New This Month</h3>
          <p class="text-2xl font-bold">{{ $newThisMonth }}</p>
          <span class="text-sm text-green-600">Property requests</span>
        </div>
        <div class="bg-white shadow-md p-4 rounded-lg">
          <h3 class="text-gray-500">Available Properties</h3>
          <p class="text-2xl font-bold">{{ $availableProperties }}</p>
          <span class="text-sm text-blue-600">Ready for rent</span>
        </div>
      </div>

      <!-- Recent Activity + Quick Actions -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
        
        <!-- Recent Activity -->
        <div class="bg-white shadow-md p-4 rounded-lg">
          <h3 class="font-bold mb-4">Recent Activity</h3>
          @if($recentActivities && count($recentActivities) > 0)
            <ul class="space-y-3">
              @foreach($recentActivities as $activity)
                <li class="flex justify-between items-center {{ !$loop->last ? 'border-b pb-2' : '' }}">
                  <div class="flex items-center space-x-3">
                    <!-- Activity Icon -->
                    <div class="flex-shrink-0">
                      @if($activity->action_type === 'property_approved')
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                          <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                          </svg>
                        </div>
                      @elseif($activity->action_type === 'property_rejected')
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                          <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                          </svg>
                        </div>
                      @elseif($activity->action_type === 'user_created')
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                          <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                          </svg>
                        </div>
                      @else
                        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                          <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                          </svg>
                        </div>
                      @endif
                    </div>
                    
                    <!-- Activity Details -->
                    <div>
                      @if($activity->action_type === 'property_approved')
                        <span class="text-green-600 font-semibold">Property Approved</span>
                        <p class="text-sm text-gray-500">{{ $activity->target_name }} by {{ $activity->admin_name }}</p>
                      @elseif($activity->action_type === 'property_rejected')
                        <span class="text-red-600 font-semibold">Property Rejected</span>
                        <p class="text-sm text-gray-500">{{ $activity->target_name }} by {{ $activity->admin_name }}</p>
                      @elseif($activity->action_type === 'user_created')
                        <span class="text-blue-600 font-semibold">New User Created</span>
                        <p class="text-sm text-gray-500">{{ $activity->target_name }} by {{ $activity->admin_name }}</p>
                      @else
                        <span class="text-gray-700 font-semibold">{{ ucfirst(str_replace('_', ' ', $activity->action_type)) }}</span>
                        <p class="text-sm text-gray-500">{{ $activity->description }}</p>
                      @endif
                    </div>
                  </div>
                  
                  <!-- Time Ago -->
                  <span class="text-sm text-gray-400">
                    {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                  </span>
                </li>
              @endforeach
            </ul>
          @else
            <div class="text-center py-8">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
              <h3 class="mt-2 text-sm font-medium text-gray-900">No Recent Activity</h3>
              <p class="mt-1 text-sm text-gray-500">Admin activities will appear here when actions are performed.</p>
            </div>
          @endif
        </div>

        <!-- Quick Actions -->
        <div class="bg-white shadow-md p-4 rounded-lg">
          <h3 class="font-bold mb-4">Quick Actions</h3>
          <div class="space-y-3">
            <button class="w-full bg-teal-50 hover:bg-teal-100 text-teal-600 py-2 rounded-lg text-left px-4">Add New Apartment</button>
            <button class="w-full bg-teal-50 hover:bg-teal-100 text-teal-600 py-2 rounded-lg text-left px-4">Add New Tenant</button>
            <button class="w-full bg-teal-50 hover:bg-teal-100 text-teal-600 py-2 rounded-lg text-left px-4">Create Rental Contract</button>
          </div>
        </div>
      </div>
    </main>





