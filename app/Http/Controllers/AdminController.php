<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Helpers\NotificationHelper;
use App\Helpers\ChatHelper;
use App\Helpers\ActivityHelper;
use App\Models\Booking;

class AdminController extends Controller
{
    /**
     * Check if the current admin is involved in a conversation with an owner
     */
    private function isAdminInvolvedInConversation($ownerEmail, $adminName)
    {
        // Check if there are any messages between this owner and this admin
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return false;
        }
        
        // Check if there are any messages where this admin has communicated with this owner
        $messageCount = DB::table('messages')
            ->where('user_id', $user->user_id)
            ->where('name', $adminName)
            ->count();
            
        return $messageCount > 0;
    }
   public function AdDashboard(Request $request)
{
    $totalProperties = DB::table('addproperties')->count();

    $newThisMonth = DB::table('addproperties')
                       ->whereMonth('created_at', now()->month)
                       ->count();

    $totalApartments = DB::table('addproperties')->count();
    
    // Get recent admin activities
    $recentActivities = ActivityHelper::getRecentActivities(5);
    
    // Get pending properties count
    $pendingProperties = DB::table('addproperties')
                           ->where('status', 'Pending')
                           ->count();
    
    // Get available properties count
    $availableProperties = DB::table('addproperties')
                             ->where('status', 'available')
                             ->count();

    return view('admin.dashboard', compact(
        'totalProperties', 
        'newThisMonth', 
        'totalApartments', 
        'recentActivities', 
        'pendingProperties', 
        'availableProperties'
    ));
}

    public function AdApartment(Request $request)
    {
        // Fetch all properties with owner information including avatar
        $properties = DB::table('addproperties')
            ->join('users', 'addproperties.user_id', '=', 'users.user_id')
            ->select('addproperties.*', 'users.name as owner_name', 'users.email as owner_email', 'users.avatar as landlord_avatar')
            ->orderBy('addproperties.created_at', 'desc')
            ->get();

        // Get notification count for admin
        $adminEmail = $request->session()->get('user_email');
        $adminNotificationCount = NotificationHelper::getUnreadCount($adminEmail);

        return view('admin.apartment', compact('properties', 'adminNotificationCount'));
    }

    public function AdBooking(Request $request)
    {
        // Fetch all bookings with related property and client information
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
            ->leftJoin('users as owners', 'bookings.owner_id', '=', 'owners.user_id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'bookings.contact_number as booking_phone',
                'owners.name as owner_name'
            )
            ->orderBy('bookings.created_at', 'desc')
            ->get();
            
        // Get notification count for admin
        $adminEmail = $request->session()->get('user_email');
        $adminNotificationCount = NotificationHelper::getUnreadCount($adminEmail);
        
        // Create userData array for header component
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => null, // Admins don't have avatars in this system
        ];

        return view('admin.booking', compact('bookings', 'adminNotificationCount', 'userData'));
    }

    /**
     * Get booking details by ID for admin
     */
    public function getBookingDetails(Request $request, $bookingId)
    {
        try {
            // Find the booking with related data
            $booking = DB::table('bookings')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
                ->select(
                    'bookings.*',
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.rental_type as rental_type',
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_profile_phone',
                    'bookings.contact_number as booking_phone'
                )
                ->where('bookings.booking_id', $bookingId)
                ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'booking' => $booking
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching booking details.'
            ], 500);
        }
    }

    /**
     * Update booking status by ID for admin
     */
    public function updateBookingStatus(Request $request, $bookingId)
    {
        try {
            // Validate the request
            $request->validate([
                'status' => 'required|string|in:pending,reserved,active,confirmed,cancelled,rejected,completed'
            ]);

            // Find the booking using Eloquent model to ensure events are triggered
            $booking = Booking::find($bookingId);

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }

            // Update the booking status using Eloquent to trigger events
            $booking->status = $request->status;
            $booking->save();

            return response()->json([
                'success' => true,
                'message' => 'Booking status updated successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating booking status.'
            ], 500);
        }
    }

    public function AdRental(Request $request)
    {
        // Get all rentals with related property and client information
        $rentals = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
            ->leftJoin('users as owners', 'bookings.owner_id', '=', 'owners.user_id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'bookings.contact_number as booking_phone',
                'owners.name as owner_name'
            )
            ->whereIn('bookings.status', ['active', 'confirmed', 'reserved', 'cancelled', 'completed'])
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        // Get user data from session for header
        $userData = [
            'id' => $request->session()->get('user_id'),
            'name' => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role' => $request->session()->get('user_role'),
            'avatar' => null, // Admins don't have avatars in this system
        ];

        return view('admin.rental', compact('userData', 'rentals'));
    }

    public function AdReviewClient(Request $request)
    {
        // Get all reviews with related property and client information
        $reviews = DB::table('reviews')
            ->join('users as clients', 'reviews.user_id', '=', 'clients.user_id')
            ->join('addproperties', 'reviews.property_id', '=', 'addproperties.property_id')
            ->select(
                'reviews.*',
                'clients.name as client_name',
                'clients.email as client_email',
                'addproperties.apartment as property_name'
            )
            ->orderBy('reviews.created_at', 'desc')
            ->get();

        return view('admin.reviewclient', compact('reviews'));
    }

    public function AdUsers(Request $request)
    {
        // Get all users
        $users = DB::table('users')
            ->select('user_id', 'name', 'email', 'contact_number', 'role', 'avatar', 'created_at', 'updated_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.users', compact('users'));
    }

    public function AdLandlordAccount(Request $request)
    {
        return view('admin.createaccount');
    }

    public function AdLandlordAcc(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'contact_number' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            // Create the landlord account
            DB::table('users')->insert([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'contact_number' => $validatedData['contact_number'],
                'password' => Hash::make($validatedData['password']),
                'role' => 'landlord',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Landlord account created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create landlord account: ' . $e->getMessage());
        }
    }

    public function AdChat(Request $request)
    {
        // Get admin email from session
        $adminEmail = $request->session()->get('user_email');
        $adminName = $request->session()->get('user_name');
        
        // Get only owner conversations for this specific admin (exclude client inquiries)
        $allConversations = ChatHelper::getAdminConversations($adminName)->filter(function($conversation) {
            return !isset($conversation->is_client_inquiry) || !$conversation->is_client_inquiry;
        });
        
        // Initialize variables
        $messages = collect();
        $selectedUserEmail = null;
        $selectedUserType = null;
        $selectedClientName = null;
        
        // Get messages for the selected conversation (if any)
        if ($request->has('user_email')) {
            $selectedUserEmail = $request->get('user_email');
            $selectedUserType = $request->get('user_type', 'owner');
            $selectedClientName = $request->get('client_name');
            
            // Only allow owner conversations, not client inquiries
            if (!$selectedClientName) {
                // This is an owner conversation
                $messages = ChatHelper::getOwnerMessages($selectedUserEmail);
                
                // Mark messages as read
                ChatHelper::markMessagesAsRead($selectedUserEmail, 'owner');
            }
        }

        return view('admin.chat', compact(
            'allConversations', 
            'messages', 
            'selectedUserEmail', 
            'selectedUserType', 
            'selectedClientName'
        ));
    }

    public function sendMessage(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'user_email' => 'required|string|email',
            'message' => 'required|string|max:1000',
            'user_type' => 'nullable|string'
        ]);

        try {
            // Get admin email from session
            $adminName = $request->session()->get('user_name');
            
            // Send the message based on user type
            if ($validatedData['user_type'] === 'client') {
                // This would be for replying to client inquiries
                // Currently not implemented in the UI
                return response()->json(['success' => false, 'message' => 'Cannot send messages to clients from admin interface.']);
            } else {
                // Send message to owner
                $success = ChatHelper::sendAdminMessage(
                    $validatedData['user_email'], 
                    $adminName, 
                    $validatedData['message']
                );
            }

            // Get the created message for response
            $message = DB::table('messages')
                ->where('user_id', DB::table('users')->where('email', $validatedData['user_email'])->first()->user_id)
                ->where('name', $adminName)
                ->where('message', $validatedData['message'])
                ->where('sender_type', 'admin')
                ->orderBy('created_at', 'desc')
                ->first();
                
            if ($message) {
                $message->created_at = date('M j, Y g:i A', strtotime($message->created_at));
            }

            return response()->json([
                'success' => true, 
                'message' => 'Message sent successfully.',
                'data' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to send message: ' . $e->getMessage()]);
        }
    }

    public function AdminUserDetails(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found.');
        }

        return view('admin.userdetails', compact('user'));
    }

    public function updateAdminProfile(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $request->session()->get('user_id') . ',user_id',
            'contact_number' => 'required|string|max:20',
        ]);

        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Update user data
            DB::table('users')
                ->where('user_id', $userId)
                ->update([
                    'name' => $validatedData['name'],
                    'email' => $validatedData['email'],
                    'contact_number' => $validatedData['contact_number'],
                    'updated_at' => now(),
                ]);

            // Update session data
            $request->session()->put('user_name', $validatedData['name']);
            $request->session()->put('user_email', $validatedData['email']);

            return response()->json(['success' => true, 'message' => 'Profile updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update profile: ' . $e->getMessage()]);
        }
    }

    public function changeAdminPassword(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Fetch user data
            $user = DB::table('users')->where('user_id', $userId)->first();
            
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found.']);
            }

            // Check if current password is correct
            if (!Hash::check($validatedData['current_password'], $user->password)) {
                return response()->json(['success' => false, 'message' => 'Current password is incorrect.']);
            }

            // Update password
            DB::table('users')
                ->where('user_id', $userId)
                ->update([
                    'password' => Hash::make($validatedData['new_password']),
                    'updated_at' => now(),
                ]);

            return response()->json(['success' => true, 'message' => 'Password changed successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to change password: ' . $e->getMessage()]);
        }
    }

    /**
     * Update admin avatar
     */
    public function updateAdminAvatar(Request $request)
    {
        try {
            // Validate the request
            $validatedData = $request->validate([
                'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120', // 5MB max
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Fetch user data
            $user = DB::table('users')->where('user_id', $userId)->first();
            
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found.']);
            }

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                $avatar = $request->file('avatar');
                
                // Generate unique filename
                $filename = 'admin_' . $userId . '_' . time() . '.' . $avatar->getClientOriginalExtension();
                
                // Store avatar in uploads directory
                $avatar->move(public_path('uploads'), $filename);
                
                // Delete old avatar if it exists and is not the default
                if ($user->avatar && file_exists(public_path($user->avatar)) && strpos($user->avatar, 'default') === false) {
                    unlink(public_path($user->avatar));
                }
                
                // Update user avatar in database
                $avatarPath = 'uploads/' . $filename;
                DB::table('users')
                    ->where('user_id', $userId)
                    ->update([
                        'avatar' => $avatarPath,
                        'updated_at' => now(),
                    ]);
                
                // Update session data
                $request->session()->put('user_avatar', $avatarPath);
                
                return response()->json([
                    'success' => true, 
                    'message' => 'Avatar updated successfully.',
                    'user' => [
                        'avatar' => asset($avatarPath)
                    ]
                ]);
            } else {
                return response()->json(['success' => false, 'message' => 'No avatar file provided.']);
            }
        } catch (\Exception $e) {
            // Log the error for debugging
            \Illuminate\Support\Facades\Log::error('Avatar upload error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update avatar: ' . $e->getMessage()]);
        }
    }

    public function AdminReports(Request $request)
    {
        // Get all properties
        $properties = DB::table('addproperties')->get();
        
        // Get all bookings with related property and client information
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
            ->leftJoin('users as owners', 'bookings.owner_id', '=', 'owners.user_id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'bookings.contact_number as booking_phone',
                'owners.name as owner_name'
            )
            ->orderBy('bookings.created_at', 'desc')
            ->get();
        
        // Calculate statistics
        $totalProperties = $properties->count();
        $totalBookings = $bookings->count();
        
        // Get active rentals (bookings with active, confirmed, or reserved status)
        $activeRentals = $bookings->whereIn('status', ['active', 'confirmed', 'reserved'])->count();
        
        // Calculate total revenue from paid bookings
        $totalRevenue = $bookings->where('payment_status', 'paid')->sum('total_amount');
        
        // Get monthly revenue data for the last 6 months
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = DB::table('bookings')
                ->where('payment_status', 'paid')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total_amount');
                
            $monthlyRevenue[] = [
                'month' => $month->format('M Y'),
                'revenue' => $revenue
            ];
        }
        
        // Get booking status distribution
        $statusDistribution = [
            'pending' => $bookings->where('status', 'pending')->count(),
            'reserved' => $bookings->where('status', 'reserved')->count(),
            'confirmed' => $bookings->where('status', 'confirmed')->count(),
            'active' => $bookings->where('status', 'active')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
            'rejected' => $bookings->where('status', 'rejected')->count(),
        ];
        
        // Get top properties by revenue
        $topProperties = [];
        foreach ($properties as $property) {
            // Check if property has the required fields
            if (!isset($property->property_id) || !isset($property->apartment)) {
                continue;
            }
            
            $propertyRevenue = $bookings
                ->where('property_id', $property->property_id)
                ->where('payment_status', 'paid')
                ->sum('total_amount');
                
            if ($propertyRevenue > 0) {
                $topProperties[] = [
                    'property_name' => $property->apartment,
                    'revenue' => $propertyRevenue
                ];
            }
        }
        
        // Sort top properties by revenue and take top 5
        usort($topProperties, function ($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });
        
        $topProperties = array_slice($topProperties, 0, 5);

        // Get occupancy data for charts (simplified version)
        $occupancyData = [];
        foreach ($properties->take(5) as $property) {
            // Calculate occupancy rate (simplified calculation)
            $totalBookingsForProperty = $bookings->where('property_id', $property->property_id)->count();
            $activeBookingsForProperty = $bookings->where('property_id', $property->property_id)->whereIn('status', ['active', 'confirmed', 'reserved'])->count();
            
            $occupancyRate = $totalBookingsForProperty > 0 ? ($activeBookingsForProperty / $totalBookingsForProperty) * 100 : 0;
            
            $occupancyData[] = [
                'property_name' => $property->apartment,
                'occupancy_rate' => round($occupancyRate, 2)
            ];
        }

        // Get user data from session for header
        $userData = [
            'id' => $request->session()->get('user_id'),
            'name' => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role' => $request->session()->get('user_role'),
            'avatar' => null, // Admins don't have avatars in this system
        ];

        return view('admin.reports', compact(
            'properties', 
            'bookings', 
            'totalProperties', 
            'totalBookings', 
            'activeRentals', 
            'totalRevenue', 
            'monthlyRevenue', 
            'statusDistribution', 
            'topProperties',
            'userData',
            'occupancyData'
        ));
    }

    public function getNotifications(Request $request)
    {
        $adminEmail = $request->session()->get('user_email');
        // Get user ID for the admin
        $adminUser = DB::table('users')->where('email', $adminEmail)->first();
        if ($adminUser) {
            $notifications = NotificationHelper::getUserNotifications($adminUser->user_id);
        } else {
            $notifications = collect(); // Empty collection if user not found
        }
        
        return response()->json([
            'success' => true,
            'notifications' => $notifications
        ]);
    }

    public function markNotificationAsRead(Request $request, $notificationId)
    {
        try {
            NotificationHelper::markAsRead($notificationId);
            
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read: ' . $e->getMessage()
            ], 500);
        }
    }

    public function markAllNotificationsAsRead(Request $request)
    {
        try {
            $adminEmail = $request->session()->get('user_email');
            // Get user ID for the admin
            $adminUser = DB::table('users')->where('email', $adminEmail)->first();
            if ($adminUser) {
                NotificationHelper::markAllAsRead($adminUser->user_id);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark all notifications as read: ' . $e->getMessage()
            ], 500);
        }
    }

 public function approve(Request $request, $id)
    {
        $newStatus = $request->input('status', 'Pending');

 
        $property = DB::table('addproperties')->where('property_id', $id)->first();

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'Property not found.'
            ], 404);
        }

        DB::table('addproperties')
            ->where('property_id', $id)
            ->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'message' => "Property status updated to {$newStatus}.",
            'status'  => $newStatus
        ]);
    }


    
}