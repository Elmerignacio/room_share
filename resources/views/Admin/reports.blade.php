<x-layout />
<x-admin.sidebar />

<main class="flex-1 p-6 overflow-y-auto bg-gradient-to-br from-gray-900 to-gray-800 text-white">
    <x-header :user-data="$userData" />

    <!-- Title -->
    <div class="mt-6">
        <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500 flex items-center gap-2">
            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            Reports
        </h2>
        <p class="text-gray-400 mt-2">View detailed reports and analytics for all properties</p>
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
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-orange-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Applications</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-orange-400 to-red-500">{{ $totalApplications }}</p>
                </div>
                <div class="p-3 rounded-lg bg-orange-500/10">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-green-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Active Rentals</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">{{ $activeRentals }}</p>
                </div>
                <div class="p-3 rounded-lg bg-green-500/10">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:border-blue-500/30 hover:scale-[1.02]">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-400 text-sm">Total Revenue</h3>
                    <p class="text-3xl font-bold mt-1 bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-500">₱{{ number_format($totalRevenue, 2) }}</p>
                </div>
                <div class="p-3 rounded-lg bg-blue-500/10">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        <!-- Monthly Revenue Chart -->
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl">
            <h3 class="text-lg font-semibold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Monthly Revenue</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Property Occupancy Chart -->
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl">
            <h3 class="text-lg font-semibold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Top Property Occupancy Rates</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="occupancyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        <!-- Application Status Distribution -->
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl">
            <h3 class="text-lg font-semibold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Application Status Distribution</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Top Performing Properties -->
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl">
            <h3 class="text-lg font-semibold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Top Performing Properties</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="topPropertiesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700 rounded-xl p-5 shadow-xl mt-8">
        <h3 class="text-lg font-semibold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 to-blue-500">Recent Applications</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-800/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-cyan-400 uppercase tracking-wider">Application ID</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-cyan-400 uppercase tracking-wider">Property</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-cyan-400 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-cyan-400 uppercase tracking-wider">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-cyan-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-cyan-400 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-cyan-400 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-transparent divide-y divide-gray-700">
                    @foreach($applications->take(10) as $application)
                    <tr class="hover:bg-cyan-900/20 transition-all duration-300">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $application->application_id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">{{ $application->property_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $application->client_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $application->owner_name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($application->status == 'reserved' && $application->payment_status == 'pending payment') bg-orange-900/50 text-orange-300
                                @elseif($application->status == 'reserved' && $application->payment_status == 'paid') bg-blue-900/50 text-blue-300
                                @elseif($application->status == 'active') bg-green-900/50 text-green-300
                                @elseif($application->status == 'completed') bg-purple-900/50 text-purple-300
                                @elseif($application->status == 'cancelled') bg-red-900/50 text-red-300
                                @elseif($application->status == 'rejected') bg-red-900/50 text-red-300
                                @else bg-gray-700 text-gray-300 @endif">
                                @if($application->status == 'reserved' && $application->payment_status == 'pending payment')
                                    Pending Verification
                                @elseif($application->status == 'reserved' && $application->payment_status == 'paid')
                                    Reserved
                                @else
                                    {{ ucfirst($application->status) }}
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">₱{{ number_format($application->total_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ \Carbon\Carbon::parse($application->created_at)->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Hidden data elements for charts -->
    <div id="chart-data" class="hidden"
         data-monthly-revenue="{{ json_encode($monthlyRevenue) }}"
         data-occupancy-data="{{ json_encode($occupancyData) }}"
         data-status-distribution="{{ json_encode($statusDistribution) }}"
         data-top-properties="{{ json_encode($topProperties) }}">
    </div>
</main>

<!-- Chart.js for data visualization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Get data from hidden element
    const chartDataElement = document.getElementById('chart-data');
    
    // Parse the JSON data
    const monthlyRevenue = JSON.parse(chartDataElement.dataset.monthlyRevenue);
    const occupancyData = JSON.parse(chartDataElement.dataset.occupancyData);
    const statusDistribution = JSON.parse(chartDataElement.dataset.statusDistribution);
    const topProperties = JSON.parse(chartDataElement.dataset.topProperties);
    
    // Extract arrays for charts
    const monthlyLabels = monthlyRevenue.map(item => item.month);
    const monthlyData = monthlyRevenue.map(item => item.revenue);
    
    const occupancyLabels = occupancyData.map(item => item.property_name);
    const occupancyDataValues = occupancyData.map(item => item.occupancy_rate);
    
    // Updated status data to match what's calculated in the controller
    const statusData = [
        statusDistribution.pending,
        statusDistribution.reserved,
        statusDistribution.confirmed,
        statusDistribution.active,
        statusDistribution.completed,
        statusDistribution.cancelled,
        statusDistribution.rejected
    ];
    
    const topPropertyLabels = topProperties.map(item => item.property_name);
    const topPropertyData = topProperties.map(item => item.revenue);

    // Monthly Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Revenue (₱)',
                data: monthlyData,
                backgroundColor: 'rgba(20, 184, 166, 0.7)',
                borderColor: 'rgba(20, 184, 166, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        },
                        color: '#9CA3AF'
                    },
                    grid: {
                        color: 'rgba(75, 85, 99, 0.5)'
                    }
                },
                x: {
                    ticks: {
                        color: '#9CA3AF'
                    },
                    grid: {
                        color: 'rgba(75, 85, 99, 0.5)'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#F9FAFB'
                    }
                }
            }
        }
    });

    // Property Occupancy Chart
    const occupancyCtx = document.getElementById('occupancyChart').getContext('2d');
    const occupancyChart = new Chart(occupancyCtx, {
        type: 'doughnut',
        data: {
            labels: occupancyLabels,
            datasets: [{
                data: occupancyDataValues,
                backgroundColor: [
                    'rgba(20, 184, 166, 0.7)',
                    'rgba(59, 130, 246, 0.7)',
                    'rgba(139, 92, 246, 0.7)',
                    'rgba(236, 72, 153, 0.7)',
                    'rgba(245, 158, 11, 0.7)'
                ],
                borderColor: [
                    'rgba(20, 184, 166, 1)',
                    'rgba(59, 130, 246, 1)',
                    'rgba(139, 92, 246, 1)',
                    'rgba(236, 72, 153, 1)',
                    'rgba(245, 158, 11, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + '%';
                        }
                    }
                },
                legend: {
                    labels: {
                        color: '#F9FAFB'
                    }
                }
            }
        }
    });

    // Application Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusChart = new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: ['Pending', 'Reserved', 'Confirmed', 'Active', 'Completed', 'Cancelled', 'Rejected'],
            datasets: [{
                data: statusData,
                backgroundColor: [
                    'rgba(255, 159, 64, 0.7)',      // Pending - Orange
                    'rgba(54, 162, 235, 0.7)',      // Reserved - Blue
                    'rgba(255, 205, 86, 0.7)',      // Confirmed - Yellow
                    'rgba(75, 192, 192, 0.7)',      // Active - Teal
                    'rgba(153, 102, 255, 0.7)',     // Completed - Purple
                    'rgba(255, 99, 132, 0.7)',      // Cancelled - Red
                    'rgba(180, 180, 180, 0.7)'      // Rejected - Gray
                ],
                borderColor: [
                    'rgba(255, 159, 64, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(180, 180, 180, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#F9FAFB'
                    }
                }
            }
        }
    });

    // Top Performing Properties Chart
    const topPropertiesCtx = document.getElementById('topPropertiesChart').getContext('2d');
    const topPropertiesChart = new Chart(topPropertiesCtx, {
        type: 'bar',
        data: {
            labels: topPropertyLabels,
            datasets: [{
                label: 'Revenue (₱)',
                data: topPropertyData,
                backgroundColor: 'rgba(236, 72, 153, 0.7)',
                borderColor: 'rgba(236, 72, 153, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        },
                        color: '#9CA3AF'
                    },
                    grid: {
                        color: 'rgba(75, 85, 99, 0.5)'
                    }
                },
                x: {
                    ticks: {
                        color: '#9CA3AF'
                    },
                    grid: {
                        color: 'rgba(75, 85, 99, 0.5)'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#F9FAFB'
                    }
                }
            }
        }
    });
</script>