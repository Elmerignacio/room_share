<header class="flex justify-between items-center">
        <h1 class="text-2xl font-bold"></h1>
        <div class="flex items-center space-x-4">
          <!-- Notifications -->
          <div class="relative">
            @php
                // Determine which notification count to use based on current route
                $currentNotificationCount = 0;
                $notificationRoute = '';
                $notificationReadRoute = '';
                $notificationReadAllRoute = '';
                
                if (request()->path() && str_contains(request()->path(), 'admin')) {
                    $currentNotificationCount = $adminNotificationCount ?? 0;
                    $notificationRoute = '/admin/notifications';
                    $notificationReadRoute = '/admin/notifications';
                    $notificationReadAllRoute = '/admin/notifications/read-all';
                } else {
                    $currentNotificationCount = $notificationCount ?? 0;
                    $notificationRoute = '/owner/notifications';
                    $notificationReadRoute = '/owner/notifications';
                    $notificationReadAllRoute = '/owner/notifications/read-all';
                }
            @endphp
            
            <button id="notificationBtn" class="material-icons cursor-pointer text-gray-600 hover:text-gray-900 transition-colors relative">
              notifications
              @if($currentNotificationCount > 0)
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold animate-pulse">
                  {{ $currentNotificationCount > 99 ? '99+' : $currentNotificationCount }}
                </span>
              @endif
            </button>
            
            <!-- Notification Dropdown -->
            <div id="notificationDropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50 hidden">
              <div class="p-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                  <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                  <button id="markAllReadBtn" class="text-sm text-blue-600 hover:text-blue-800 transition-colors">
                    Mark all read
                  </button>
                </div>
              </div>
              
              <div id="notificationsList" class="max-h-96 overflow-y-auto">
                <!-- Notifications will be loaded here -->
                <div class="p-4 text-center text-gray-500">
                  <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900 mx-auto mb-2"></div>
                  Loading notifications...
                </div>
              </div>
            </div>
          </div>
          
          <!-- User Profile Link -->
          @php
              // Determine which user details route to use based on current route
              $userDetailsRoute = '';
              if (request()->path() && str_contains(request()->path(), 'admin')) {
                  $userDetailsRoute = '/admin/userdetails';
              } else {
                  $userDetailsRoute = '/owner/userdetails';
              }
          @endphp
          <a href="{{ $userDetailsRoute }}" class="flex items-center space-x-2 text-gray-600 hover:text-gray-900 transition-colors">
            @if(isset($userData) && isset($userData['avatar']) && $userData['avatar'])
              <img src="{{ asset($userData['avatar']) }}" alt="Profile" class="w-8 h-8 rounded-full object-cover">
            @else
              <span class="material-icons">account_circle</span>
            @endif
          </a>
        </div>
      </header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationsList = document.getElementById('notificationsList');
    const markAllReadBtn = document.getElementById('markAllReadBtn');
    
    // Get notification routes from PHP
    const notificationRoute = '{{ $notificationRoute }}';
    const notificationReadRoute = '{{ $notificationReadRoute }}';
    const notificationReadAllRoute = '{{ $notificationReadAllRoute }}';
    
    // Toggle notification dropdown
    notificationBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        notificationDropdown.classList.toggle('hidden');
        
        if (!notificationDropdown.classList.contains('hidden')) {
            loadNotifications();
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.classList.add('hidden');
        }
    });
    
    // Load notifications
    function loadNotifications() {
        fetch(notificationRoute)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayNotifications(data.notifications);
                } else {
                    notificationsList.innerHTML = `
                        <div class="p-4 text-center text-gray-500">
                            <p>Failed to load notifications</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error loading notifications:', error);
                notificationsList.innerHTML = `
                    <div class="p-4 text-center text-gray-500">
                        <p>Error loading notifications</p>
                    </div>
                `;
            });
    }
    
    // Display notifications
    function displayNotifications(notifications) {
        if (notifications.length === 0) {
            notificationsList.innerHTML = `
                <div class="p-4 text-center text-gray-500">
                    <div class="mb-2">🔔</div>
                    <p>No notifications yet</p>
                </div>
            `;
            return;
        }
        
        const notificationsHtml = notifications.map(notification => {
            const isRead = notification.is_read;
            const timeAgo = formatTimeAgo(notification.created_at);
            
            // Different icons for different notification types
            let notificationIcon = '🔔';
            let iconBgColor = 'bg-blue-100';
            let iconTextColor = 'text-blue-600';
            
            if (notification.type === 'property_status_update') {
                notificationIcon = '🎉';
                iconBgColor = 'bg-green-100';
                iconTextColor = 'text-green-600';
            } else if (notification.type === 'property_request') {
                notificationIcon = '📋';
                iconBgColor = 'bg-orange-100';
                iconTextColor = 'text-orange-600';
            } else if (notification.type === 'new_booking') {
                notificationIcon = '📅';
                iconBgColor = 'bg-purple-100';
                iconTextColor = 'text-purple-600';
            }
            
            return `
                <div class="notification-item p-4 border-b border-gray-100 hover:bg-gray-50 cursor-pointer ${ !isRead ? 'bg-blue-50' : '' }" 
                     data-id="${notification.id}" 
                     data-read="${isRead}"
                     data-type="${notification.type}"
                     data-data="${notification.data ? notification.data : ''}">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 ${iconBgColor} rounded-full flex items-center justify-center">
                                <span class="${iconTextColor} text-sm">${notificationIcon}</span>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">${notification.title}</p>
                            <p class="text-sm text-gray-600 whitespace-pre-line">${notification.message}</p>
                            <p class="text-xs text-gray-400 mt-1">${timeAgo}</p>
                            ${notification.type === 'property_request' ? '<p class="text-xs text-blue-600 mt-1 font-medium">💡 Click to view property details</p>' : ''}
                            ${notification.type === 'new_booking' ? '<p class="text-xs text-purple-600 mt-1 font-medium">📅 Click to view booking details</p>' : ''}
                        </div>
                        ${ !isRead ? '<div class="flex-shrink-0"><div class="w-2 h-2 bg-blue-500 rounded-full"></div></div>' : '' }
                    </div>
                </div>
            `;
        }).join('');
        
        notificationsList.innerHTML = notificationsHtml;
        
        // Add click handlers to notification items
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                const notificationId = this.dataset.id;
                const isRead = this.dataset.read === '1';
                const notificationType = this.dataset.type;
                const notificationData = this.dataset.data;
                
                // Mark as read if unread
                if (!isRead) {
                    markNotificationAsRead(notificationId, this);
                }
                
                // Handle routing based on notification type
                if (notificationType === 'property_request' && notificationData) {
                    try {
                        const data = JSON.parse(notificationData);
                        // Route to admin apartment page with property highlighted
                        const apartmentUrl = '/admin/apartment?highlight=' + encodeURIComponent(data.property_name);
                        window.location.href = apartmentUrl;
                    } catch (e) {
                        console.error('Error parsing notification data:', e);
                        // Fallback to apartment page
                        window.location.href = '/admin/apartment';
                    }
                } else if (notificationType === 'property_status_update') {
                    // For property status updates, route to owner dashboard or properties
                    window.location.href = '/owner/properties';
                } else if (notificationType === 'new_booking') {
                    // For new bookings, route to owner bookings page
                    window.location.href = '/owner/bookings';
                }
            });
        });
    }
    
    // Mark notification as read
    function markNotificationAsRead(notificationId, element) {
        fetch(`${notificationReadRoute}/${notificationId}/read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                element.classList.remove('bg-blue-50');
                element.dataset.read = '1';
                const unreadDot = element.querySelector('.bg-blue-500');
                if (unreadDot) {
                    unreadDot.parentElement.remove();
                }
                // Update notification count
                updateNotificationCount();
            }
        })
        .catch(error => {
            console.error('Error marking notification as read:', error);
        });
    }
    
    // Mark all notifications as read
    markAllReadBtn.addEventListener('click', function() {
        fetch(notificationReadAllRoute, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove all blue backgrounds and unread dots
                document.querySelectorAll('.notification-item').forEach(item => {
                    item.classList.remove('bg-blue-50');
                    item.dataset.read = '1';
                    const unreadDot = item.querySelector('.bg-blue-500');
                    if (unreadDot) {
                        unreadDot.parentElement.remove();
                    }
                });
                // Update notification count
                updateNotificationCount();
            }
        })
        .catch(error => {
            console.error('Error marking all notifications as read:', error);
        });
    });
    
    // Update notification count
    function updateNotificationCount() {
        const badge = notificationBtn.querySelector('.bg-red-500');
        if (badge) {
            // Reload page to update count or make another API call
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        }
    }
    
    // Format time ago
    function formatTimeAgo(dateString) {
        const now = new Date();
        const date = new Date(dateString);
        const diffMs = now - date;
        const diffSeconds = Math.floor(diffMs / 1000);
        const diffMinutes = Math.floor(diffSeconds / 60);
        const diffHours = Math.floor(diffMinutes / 60);
        const diffDays = Math.floor(diffHours / 24);
        
        if (diffDays > 0) {
            return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
        } else if (diffHours > 0) {
            return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
        } else if (diffMinutes > 0) {
            return `${diffMinutes} minute${diffMinutes > 1 ? 's' : ''} ago`;
        } else {
            return 'Just now';
        }
    }
});
</script>