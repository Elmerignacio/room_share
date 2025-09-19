<x-layout />
<x-admin.sidebar />

<main class="flex-1 p-6 overflow-y-auto">
    <x-header :user-data="$userData" />

    <!-- Title -->
    <div class="mt-6">
        <h2 class="text-xl font-bold">Reports</h2>
        <p class="text-gray-500">View detailed reports and analytics for all properties</p>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-gray-500">Total Properties</h3>
            <p class="text-2xl font-bold">{{ $totalProperties }}</p>
        </div>

        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-gray-500">Total Bookings</h3>
            <p class="text-2xl font-bold">{{ $totalBookings }}</p>
        </div>

        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-gray-500">Active Rentals</h3>
            <p class="text-2xl font-bold">{{ $activeRentals }}</p>
        </div>

        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-gray-500">Total Revenue</h3>
            <p class="text-2xl font-bold">₱{{ number_format($totalRevenue, 2) }}</p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        <!-- Monthly Revenue Chart -->
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Monthly Revenue</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Property Occupancy Chart -->
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Top Property Occupancy Rates</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="occupancyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        <!-- Booking Status Distribution -->
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Booking Status Distribution</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Top Performing Properties -->
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Top Performing Properties</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="topPropertiesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="bg-white shadow-md p-4 rounded-lg mt-8">
        <h3 class="text-lg font-semibold mb-4">Recent Bookings</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($bookings->take(10) as $booking)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $booking->booking_id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $booking->property_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $booking->client_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $booking->owner_name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($booking->status == 'reserved' && $booking->payment_status == 'pending_verification') bg-orange-100 text-orange-800
                                @elseif($booking->status == 'reserved' && $booking->payment_status == 'paid') bg-blue-100 text-blue-800
                                @elseif($booking->status == 'active') bg-green-100 text-green-800
                                @elseif($booking->status == 'completed') bg-purple-100 text-purple-800
                                @elseif($booking->status == 'cancelled') bg-red-100 text-red-800
                                @elseif($booking->status == 'rejected') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                @if($booking->status == 'reserved' && $booking->payment_status == 'pending_verification')
                                    Pending Verification
                                @elseif($booking->status == 'reserved' && $booking->payment_status == 'paid')
                                    Reserved
                                @else
                                    {{ ucfirst($booking->status) }}
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">₱{{ number_format($booking->total_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($booking->created_at)->format('M d, Y') }}</td>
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
    
    // Updated status data - removed pending, only showing pending verification and other statuses
    const statusData = [
        statusDistribution.pending_verification,
        statusDistribution.reserved,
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
                        }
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
                }
            }
        }
    });

    // Booking Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusChart = new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: ['Pending Verification', 'Reserved', 'Active', 'Completed', 'Cancelled', 'Rejected'],
            datasets: [{
                data: statusData,
                backgroundColor: [
                    'rgba(255, 159, 64, 0.7)',      // Pending Verification - Orange
                    'rgba(54, 162, 235, 0.7)',      // Reserved - Blue
                    'rgba(75, 192, 192, 0.7)',      // Active - Teal
                    'rgba(153, 102, 255, 0.7)',     // Completed - Purple
                    'rgba(255, 99, 132, 0.7)',      // Cancelled - Red
                    'rgba(255, 99, 132, 0.7)'       // Rejected - Red
                ],
                borderColor: [
                    'rgba(255, 159, 64, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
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
                        }
                    }
                }
            }
        }
    });
</script>