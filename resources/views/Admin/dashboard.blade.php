<x-layout />
<x-admin.sidebar />

<main id="mainContent" class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white ml-0 transition-all duration-300 ease-in-out">
    <x-header />
    
    <div class="mt-6">
        @if(session('user_name'))
       <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent drop-shadow-[0_0_5px_rgba(56,189,248,0.5)]">
                Welcome, {{ session('user_name') }}
       </h1>
        @else
            <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">
                Welcome, Guest
            </h2>
        @endif
        <p class="text-gray-400 mt-2">Overview of your rental management system</p>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-cyan-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Properties</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">{{ $totalProperties }}</p>
                </div>
                <div class="p-3 rounded-lg bg-cyan-500/10">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm bg-gray-700/50 px-3 py-1 rounded-full text-cyan-300">{{ $availableProperties }} available</span>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-orange-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Pending Requests</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-orange-400 to-red-500">{{ $pendingProperties }}</p>
                </div>
                <div class="p-3 rounded-lg bg-orange-500/10">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm {{ $pendingProperties > 0 ? 'text-orange-400 bg-orange-900/30' : 'text-green-400 bg-green-900/30' }} px-3 py-1 rounded-full">
                    {{ $pendingProperties > 0 ? 'Requires attention' : 'All caught up!' }}
                </span>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-green-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">New This Month</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">{{ $newThisMonth }}</p>
                </div>
                <div class="p-3 rounded-lg bg-green-500/10">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-green-300 bg-green-900/30 px-3 py-1 rounded-full">Property requests</span>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-blue-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Available Properties</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-500">{{ $availableProperties }}</p>
                </div>
                <div class="p-3 rounded-lg bg-blue-500/10">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-blue-300 bg-blue-900/30 px-3 py-1 rounded-full">Ready for rent</span>
            </div>
        </div>
    </div>

    <!-- Recent Activity + Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
        <!-- Recent Activity -->
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl">
            <div class="flex justify-between items-center mb-5">
                <h3 class="font-bold text-lg bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Recent Activity</h3>
                <span class="text-xs text-gray-500">Last 24 hours</span>
            </div>
            @if($recentActivities && count($recentActivities) > 0)
                <ul class="space-y-4">
                    @foreach($recentActivities as $activity)
                        <li class="flex justify-between items-center pb-4 {{ !$loop->last ? 'border-b border-gray-700' : '' }}">
                            <div class="flex items-center space-x-4">
                                <!-- Activity Icon -->
                                <div class="flex-shrink-0 relative">
                                    @if($activity->action_type === 'property_approved')
                                        <div class="w-10 h-10 bg-green-500/10 rounded-full flex items-center justify-center border border-green-500/30">
                                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                    @elseif($activity->action_type === 'property_rejected')
                                        <div class="w-10 h-10 bg-red-500/10 rounded-full flex items-center justify-center border border-red-500/30">
                                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </div>
                                    @elseif($activity->action_type === 'user_created')
                                        <div class="w-10 h-10 bg-blue-500/10 rounded-full flex items-center justify-center border border-blue-500/30">
                                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-10 h-10 bg-gray-500/10 rounded-full flex items-center justify-center border border-gray-500/30">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <!-- Glowing effect -->
                                    <div class="absolute inset-0 rounded-full animate-ping opacity-20 {{ $activity->action_type === 'property_approved' ? 'bg-green-400' : ($activity->action_type === 'property_rejected' ? 'bg-red-400' : ($activity->action_type === 'user_created' ? 'bg-blue-400' : 'bg-gray-400')) }}"></div>
                                </div>
                                
                                <!-- Activity Details -->
                                <div>
                                    @if($activity->action_type === 'property_approved')
                                        <span class="text-green-400 font-semibold">Property Approved</span>
                                        <p class="text-sm text-gray-300">{{ $activity->target_name }} by {{ $activity->admin_name }}</p>
                                    @elseif($activity->action_type === 'property_rejected')
                                        <span class="text-red-400 font-semibold">Property Rejected</span>
                                        <p class="text-sm text-gray-300">{{ $activity->target_name }} by {{ $activity->admin_name }}</p>
                                    @elseif($activity->action_type === 'user_created')
                                        <span class="text-blue-400 font-semibold">New User Created</span>
                                        <p class="text-sm text-gray-300">{{ $activity->target_name }} by {{ $activity->admin_name }}</p>
                                    @else
                                        <span class="text-gray-300 font-semibold">{{ ucfirst(str_replace('_', ' ', $activity->action_type)) }}</span>
                                        <p class="text-sm text-gray-400">{{ $activity->description }}</p>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Time Ago -->
                            <span class="text-sm text-gray-500 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center py-8">
                    <div class="mx-auto h-16 w-16 bg-gray-700/50 rounded-full flex items-center justify-center mb-4">
                        <svg class="h-8 w-8 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-300">No Recent Activity</h3>
                    <p class="mt-1 text-sm text-gray-500">Admin activities will appear here when actions are performed.</p>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl">
            <h3 class="font-bold text-lg mb-5 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Quick Actions</h3>
            <div class="space-y-4">
                <button class="w-full bg-gradient-to-r from-cyan-600/30 to-blue-600/30 hover:from-cyan-500/40 hover:to-blue-500/40 border border-cyan-500/30 text-cyan-300 py-3 rounded-xl text-left px-5 transition-all duration-300 hover:scale-[1.02] flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    View Apartment
                </button>
         
                <button class="w-full bg-gradient-to-r from-green-600/30 to-emerald-600/30 hover:from-green-500/40 hover:to-emerald-500/40 border border-green-500/30 text-green-300 py-3 rounded-xl text-left px-5 transition-all duration-300 hover:scale-[1.02] flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Create landlords account
                </button>
            </div>
        </div>
    </div>
</main>