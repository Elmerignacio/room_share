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

class AdminController extends Controller
{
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
                             ->where('status', 'Available')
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
    // Directly query the database table
    $apartments = DB::table('addproperties')->get();
    
    // Process images for each apartment to ensure proper JSON handling
    foreach ($apartments as $apartment) {
        // Ensure images field is properly decoded if it's a JSON string
        if (is_string($apartment->images)) {
            $apartment->images = json_decode($apartment->images, true) ?? [];
        }
    }
    
    // Get highlight parameter for property highlighting
    $highlightProperty = $request->query('highlight');

    return view('admin.apartment', compact('apartments', 'highlightProperty'));
}

     public function AdBooking(Request $request)
    {
        // Get all bookings with related property and client information
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.id')
            ->leftJoin('users as owners', 'bookings.owner_id', '=', 'owners.id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_phone',
                'owners.name as owner_name'
            )
            ->orderBy('bookings.created_at', 'desc')
            ->get();
            
        // Get notification count for admin
        $adminEmail = $request->session()->get('user_email');
        $adminNotificationCount = NotificationHelper::getUnreadCount($adminEmail);

        return view('admin.booking', compact('bookings', 'adminNotificationCount'));
    }

    /**
     * Get booking details by ID for admin
     */
    public function getBookingDetails(Request $request, $bookingId)
    {
        try {
            // Find the booking with related data
            $booking = DB::table('bookings')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.id')
                ->join('users as clients', 'bookings.client_id', '=', 'clients.id')
                ->select(
                    'bookings.*',
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.rental_type as rental_type',
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_phone'
                )
                ->where('bookings.id', $bookingId)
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

            // Find the booking
            $booking = DB::table('bookings')->where('id', $bookingId)->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }

            // Update the booking status
            DB::table('bookings')
                ->where('id', $bookingId)
                ->update([
                    'status' => $request->status,
                    'updated_at' => now()
                ]);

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
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.id')
            ->leftJoin('users as owners', 'bookings.owner_id', '=', 'owners.id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_phone',
                'owners.name as owner_name'
            )
            ->whereIn('bookings.status', ['active', 'confirmed', 'reserved'])
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        // Get user data from session for header
        $userData = [
            'id' => $request->session()->get('user_id'),
            'name' => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role' => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar')
        ];

        return view('admin.rental', compact('rentals', 'userData'));
    }


         public function AdReviewClient()
    {
        return view('admin.reviewclient');
    }


         public function AdLandlordAccount()
    {
        return view('admin.createlandlordaccount');
    }

    
    public function AdUsers(Request $request)
    {
        // Get all users from the database
        $users = DB::table('users')->get();
        
        return view('admin.users', compact('users'));
    }

    
public function AdLandlordAcc(Request $request)
{
    // Validate input
  $request->validate([
    'fullname' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email',
    'contact_number' => 'required|string|max:20',
    'password' => 'required|string|min:6',
    'role' => 'required|string',
    'birthdate' => 'nullable|date', // Add validation for birthdate
]);

DB::table('users')->insert([
    'name' => $request->fullname,
    'email' => $request->email,
    'contact_number' => $request->contact_number,
    'role' => $request->role,
    'password' => Hash::make($request->password),
    'birthdate' => $request->birthdate, // Use the actual birthdate from the form, or null if not provided
    'created_at' => now(),
    'updated_at' => now(),
]);

// Log admin activity for user creation
$adminEmail = $request->session()->get('user_email');
$adminName = $request->session()->get('user_name');

ActivityHelper::logUserCreation(
    $adminEmail,
    $adminName,
    $request->fullname,
    $request->role
);

    return redirect()->back()->with('success', 'Landlord registered successfully!');
}


public function approve($id, Request $request)
    {
        try {
            // Get property details before updating
            $property = DB::table('addproperties')->where('id', $id)->first();
            
            if (!$property) {
                return response()->json(['success' => false, 'message' => 'Property not found'], 404);
            }
            
            // Update property status
            $updated = DB::table('addproperties')
                ->where('id', $id)
                ->update([
                    'status' => $request->status,
                    'updated_at' => now()
                ]);

            if ($updated) {
                // Get admin info for activity logging
                $adminEmail = $request->session()->get('user_email');
                $adminName = $request->session()->get('user_name');
                
                // Log admin activity
                ActivityHelper::logPropertyApproval(
                    $adminEmail,
                    $adminName,
                    $property->apartment,
                    $property->owner_name,
                    $request->status
                );
                
                // Create notification for property owner
                NotificationHelper::createPropertyApprovalNotification(
                    $property->email,
                    [
                        'id' => $property->id,
                        'apartment' => $property->apartment,
                        'location' => $property->location
                    ],
                    $request->status
                );
                
                return response()->json([
                    'success' => true,
                    'message' => 'Property status updated and owner notified'
                ]);
            }

            return response()->json(['success' => false, 'message' => 'Failed to update property'], 500);
            
        } catch (\Exception $e) {
            Log::error('Property approval error: ' . $e->getMessage(), [
                'property_id' => $id,
                'status' => $request->status,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'An error occurred while updating property status'
            ], 500);
        }
    }

    /**
     * Show admin chat interface
     */
    public function AdChat(Request $request)
    {
        // Check if user is admin
        $userRole = $request->session()->get('user_role');
        if (!in_array($userRole, ['admin', 'admin_support'])) {
            return redirect()->route('login')->withErrors(['auth' => 'Admin access required.']);
        }
        
        // Ensure the messages table exists
        ChatHelper::ensureTableExists();
        
        // Get selected user details from query parameters
        $selectedUserEmail = $request->query('user_email');
        $selectedUserType = $request->query('user_type', 'owner');
        
        // Get selected client conversation (for viewing client inquiries)
        $selectedClientName = $request->query('client_name');
        
        // Get all owners who have messaged (existing conversations)
        $existingConversations = ChatHelper::getAdminConversations();
        
        // Get all owners (users with role 'owner' or 'landlord')
        $owners = DB::table('users')
            ->whereIn('role', ['owner', 'landlord'])
            ->select('email', 'name')
            ->get();
        
        // Get client inquiries (messages with sender_type = 'client')
        $clientInquiries = DB::table('messages')
            ->select(
                'email as owner_email',
                'name as client_name',
                DB::raw('MAX(created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN is_read = 0 AND sender_type = "client" THEN 1 END) as unread_count'),
                DB::raw('MIN(property_id) as property_id') // Get one property ID for reference
            )
            ->where('sender_type', 'client')
            ->groupBy('email', 'name') // Group by email and name only, not by property_id
            ->orderBy('last_message_time', 'desc')
            ->get();
        
        // Create a collection to hold all conversations
        $allConversations = collect();
        
        // Add all owners first
        foreach ($owners as $owner) {
            $allConversations->push([
                'owner_email' => $owner->email,
                'owner_name' => $owner->name,
                'last_message_time' => null,
                'unread_count' => 0
            ]);
        }
        
        // Create a new collection for updated conversations
        $updatedConversations = collect();
        
        // Process existing conversations and update owner data
        foreach ($allConversations as $conversation) {
            $updatedConversation = $conversation;
            
            // Check if this owner has existing conversation data
            $existing = $existingConversations->first(function ($item) use ($conversation) {
                return $item->owner_email === $conversation['owner_email'];
            });
            
            if ($existing) {
                $updatedConversation = [
                    'owner_email' => $existing->owner_email,
                    'owner_name' => $existing->owner_name,
                    'last_message_time' => $existing->last_message_time,
                    'unread_count' => $existing->unread_count
                ];
            }
            
            $updatedConversations->push($updatedConversation);
        }
        
        // Process client inquiries and merge with existing conversations
        $finalConversations = collect();
        $processedOwners = [];
        
        // First, add all updated conversations
        foreach ($updatedConversations as $conversation) {
            $finalConversations->push($conversation);
            $processedOwners[] = $conversation['owner_email'];
        }
        
        // Then, add client inquiries that don't already have an entry
        foreach ($clientInquiries as $inquiry) {
            // Check if this owner email is already in our conversation list
            if (!in_array($inquiry->owner_email, $processedOwners)) {
                $finalConversations->push([
                    'owner_email' => $inquiry->owner_email,
                    'owner_name' => $inquiry->client_name . ' (Client Inquiry)',
                    'last_message_time' => $inquiry->last_message_time,
                    'unread_count' => $inquiry->unread_count,
                    'is_client_inquiry' => true,
                    'client_name' => $inquiry->client_name,
                    'property_id' => $inquiry->property_id
                ]);
            } else {
                // If it's a duplicate, we need to decide which information to keep
                // We'll update the existing entry with client inquiry info if it's more recent
                $existingIndex = $finalConversations->search(function ($item) use ($inquiry) {
                    return $item['owner_email'] === $inquiry->owner_email;
                });
                
                if ($existingIndex !== false) {
                    $existingConversation = $finalConversations->get($existingIndex);
                    
                    // Check if the client inquiry is more recent than the existing conversation
                    $existingTime = $existingConversation['last_message_time'] ?? '1970-01-01 00:00:00';
                    $inquiryTime = $inquiry->last_message_time ?? '1970-01-01 00:00:00';
                    
                    if (strtotime($inquiryTime) > strtotime($existingTime)) {
                        $finalConversations = $finalConversations->map(function ($item, $index) use ($existingIndex, $inquiry) {
                            if ($index === $existingIndex) {
                                return [
                                    'owner_email' => $inquiry->owner_email,
                                    'owner_name' => $inquiry->client_name . ' (Client Inquiry)',
                                    'last_message_time' => $inquiry->last_message_time,
                                    'unread_count' => $inquiry->unread_count,
                                    'is_client_inquiry' => true,
                                    'client_name' => $inquiry->client_name,
                                    'property_id' => $inquiry->property_id
                                ];
                            }
                            return $item;
                        });
                    } else {
                        // Just update the unread count if needed
                        $finalConversations = $finalConversations->map(function ($item, $index) use ($existingIndex, $inquiry) {
                            if ($index === $existingIndex) {
                                $item['unread_count'] += $inquiry->unread_count;
                            }
                            return $item;
                        });
                    }
                }
            }
        }
        
        // Sort by last message time (nulls last)
        $allConversations = $finalConversations->sortByDesc(function ($item) {
            return $item['last_message_time'] ?? '1970-01-01 00:00:00';
        })->values();
        
        // Get messages for selected user
        $messages = collect();
        if ($selectedUserEmail) {
            // Check if this is a client inquiry
            if ($selectedClientName) {
                // Get client inquiry messages
                $messages = DB::table('messages')
                    ->where('email', $selectedUserEmail)
                    ->where('name', $selectedClientName)
                    ->where('sender_type', 'client')
                    ->orderBy('created_at', 'asc')
                    ->get();
                
                // Also get owner replies to this client
                $ownerReplies = DB::table('messages')
                    ->where('email', $selectedUserEmail)
                    ->where('name', $selectedClientName)
                    ->where('sender_type', 'owner_reply_to_client')
                    ->orderBy('created_at', 'asc')
                    ->get();
                
                // Merge and sort all messages
                $messages = $messages->merge($ownerReplies)->sortBy('created_at')->values();
                
                // Mark client messages as read
                DB::table('messages')
                    ->where('email', $selectedUserEmail)
                    ->where('name', $selectedClientName)
                    ->where('sender_type', 'client')
                    ->update(['is_read' => true, 'updated_at' => now()]);
            } else {
                // Get regular owner messages
                $messages = ChatHelper::getOwnerMessages($selectedUserEmail);
                
                // Mark owner messages as read
                ChatHelper::markMessagesAsRead($selectedUserEmail, 'owner');
            }
        }
        
        return view('admin.chat', compact('allConversations', 'messages', 'selectedUserEmail', 'selectedUserType', 'selectedClientName'));
    }
    
    /**
     * Send message from admin to owner
     */
    public function sendMessage(Request $request)
    {
        try {
            // Check if user is admin
            $userRole = $request->session()->get('user_role');
            if (!in_array($userRole, ['admin', 'admin_support'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.'
                ], 403);
            }
            
            // Validate the request
            $request->validate([
                'message' => 'required|string|max:1000',
                'user_email' => 'required|email',
                'user_type' => 'required|string|in:owner,client'
            ]);
            
            // Ensure the messages table exists
            ChatHelper::ensureTableExists();
            
            // Send the message (for now, only handling owner messages)
            if ($request->user_type === 'owner') {
                // Get admin name from session
                $adminName = $request->session()->get('user_name') ?? 'Admin Support';
                
                // Use ChatHelper method to send message
                $success = ChatHelper::sendAdminMessage($request->user_email, $adminName, $request->message);
                
                if ($success) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Message sent successfully',
                        'data' => [
                            'message' => $request->message,
                            'sender_name' => $adminName,
                            'created_at' => now()->format('M j, Y g:i A')
                        ]
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to send message'
                    ], 500);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Client messaging not implemented yet'
                ], 400);
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Admin chat send message error: ' . $e->getMessage(), [
                'user_email' => $request->user_email,
                'user_type' => $request->user_type,
                'message' => $request->message,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while sending the message'
            ], 500);
        }
    }

    /**
     * Get notifications for admin
     */
    public function getNotifications(Request $request)
    {
        try {
            // Check if user is admin
            $userRole = $request->session()->get('user_role');
            if (!in_array($userRole, ['admin', 'admin_support'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.'
                ], 403);
            }
            
            $adminEmail = $request->session()->get('user_email');
            
            if (!$adminEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to view notifications.'
                ], 401);
            }
            
            $notifications = NotificationHelper::getUserNotifications($adminEmail, 10);
            $unreadCount = NotificationHelper::getUnreadCount($adminEmail);
            
            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
            
        } catch (\Exception $e) {
            Log::error('Admin get notifications error: ' . $e->getMessage(), [
                'admin_email' => $request->session()->get('user_email'),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching notifications'
            ], 500);
        }
    }
    
    /**
     * Mark notification as read for admin
     */
    public function markNotificationAsRead(Request $request, $notificationId)
    {
        try {
            // Check if user is admin
            $userRole = $request->session()->get('user_role');
            if (!in_array($userRole, ['admin', 'admin_support'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.'
                ], 403);
            }
            
            $adminEmail = $request->session()->get('user_email');
            
            if (!$adminEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to manage notifications.'
                ], 401);
            }
            
            // Verify notification belongs to this user
            $notification = DB::table('notifications')
                ->where('id', $notificationId)
                ->where('user_email', $adminEmail)
                ->first();
                
            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }
            
            NotificationHelper::markAsRead($notificationId);
            
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Admin mark notification as read error: ' . $e->getMessage(), [
                'notification_id' => $notificationId,
                'admin_email' => $request->session()->get('user_email'),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating notification'
            ], 500);
        }
    }
    
    /**
     * Mark all notifications as read for admin
     */
    public function markAllNotificationsAsRead(Request $request)
    {
        try {
            // Check if user is admin
            $userRole = $request->session()->get('user_role');
            if (!in_array($userRole, ['admin', 'admin_support'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.'
                ], 403);
            }
            
            $adminEmail = $request->session()->get('user_email');
            
            if (!$adminEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to manage notifications.'
                ], 401);
            }
            
            NotificationHelper::markAllAsRead($adminEmail);
            
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Admin mark all notifications as read error: ' . $e->getMessage(), [
                'admin_email' => $request->session()->get('user_email'),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating notifications'
            ], 500);
        }
    }
    
    /**
     * Show admin user details page
     */
    public function AdminUserDetails(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        $adminEmail = $request->session()->get('user_email');
        
        // If no user ID in session, redirect to login
        if (!$userId || !$adminEmail) {
            return redirect()->route('login');
        }
        
        // Fetch user data from database
        $userData = DB::table('users')->where('id', $userId)->first();
        
        // If user not found, redirect to login
        if (!$userData) {
            return redirect()->route('login');
        }
        
        $user = [
            'id'    => $userData->id,
            'name'  => $userData->name,
            'email' => $userData->email,
            'role'  => $userData->role,
            'avatar' => $userData->avatar,
            'contact_number' => $userData->contact_number
        ];
        
        return view('admin.userdetails', compact('user'));
    }
    
    /**
     * Update admin profile information
     */
    public function updateAdminProfile(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // If no user ID in session, redirect to login
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'User not authenticated.'], 401);
        }
        
        // Validate the request data
        $validatedData = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);
        
        try {
            // Combine first and last name
            $fullName = $validatedData['firstName'] . ' ' . $validatedData['lastName'];
            
            // Handle avatar upload if provided
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads'), $filename);
                $avatarPath = 'uploads/' . $filename;
            }
            
            // Prepare update data
            $updateData = [
                'name' => $fullName,
                'contact_number' => $validatedData['phone'],
                'updated_at' => now()
            ];
            
            // Add avatar to update data if uploaded
            if ($avatarPath) {
                $updateData['avatar'] = $avatarPath;
            }
            
            // Update user data in the database
            DB::table('users')
                ->where('id', $userId)
                ->update($updateData);
            
            // Update session data
            $request->session()->put('user_name', $fullName);
            
            // If avatar was updated, update session avatar too
            if ($avatarPath) {
                $request->session()->put('user_avatar', asset($avatarPath));
            }
            
            return response()->json([
                'success' => true, 
                'message' => 'Profile updated successfully!',
                'user' => [
                    'name' => $fullName,
                    'phone' => $validatedData['phone'],
                    'avatar' => $avatarPath ? asset($avatarPath) : null
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to update profile. Please try again.'
            ], 500);
        }
    }
    
    /**
     * Change admin password
     */
    public function changeAdminPassword(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // If no user ID in session, redirect to login
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'User not authenticated.'], 401);
        }
        
        // Validate the request data
        $validatedData = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        
        try {
            // Fetch user data from database
            $user = DB::table('users')->where('id', $userId)->first();
            
            // If user not found
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found.'], 404);
            }
            
            // Check if current password is correct
            if (!Hash::check($validatedData['current_password'], $user->password)) {
                return response()->json(['success' => false, 'message' => 'Current password is incorrect.'], 422);
            }
            
            // Update password
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'password' => Hash::make($validatedData['new_password']),
                    'updated_at' => now()
                ]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Password changed successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to change password. Please try again.'
            ], 500);
        }
    }

    /**
     * Show admin reports page
     */
    public function AdminReports(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database including avatar
        $user = DB::table('users')->where('id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->avatar : null,
        ];

        // Get all properties
        $properties = DB::table('addproperties')->get();

        // Get all bookings
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.id')
            ->leftJoin('users as owners', 'bookings.owner_id', '=', 'owners.id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'addproperties.price as property_price', // Add property price for daily rate calculations
                'clients.name as client_name',
                'clients.email as client_email',
                'owners.name as owner_name'
            )
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        // Calculate reports data
        $totalProperties = $properties->count();
        $totalBookings = $bookings->count();
        $activeRentals = $bookings->where('status', 'active')->count();
        
        // Calculate total revenue considering daily rates
        $totalRevenue = 0;
        foreach ($bookings->where('status', 'completed') as $booking) {
            if ($booking->rental_type === 'Daily rentals') {
                // For daily rentals, the price is stored as monthly rate (price * 30)
                // So we need to convert it back to daily rate for calculation
                $checkIn = \Carbon\Carbon::parse($booking->move_in_date);
                // Calculate move_out_date based on move_in_date and duration_months (days)
                $checkOut = $checkIn->copy()->addDays($booking->duration_months);
                $days = $checkIn->diffInDays($checkOut);
                $dailyRate = $booking->property_price / 30; // Convert stored monthly rate back to daily rate
                $totalRevenue += $dailyRate * $days;
            } else {
                // For monthly rentals, use the total_amount as is
                $totalRevenue += $booking->total_amount;
            }
        }

        // Monthly revenue data for chart - considering daily rates
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthRevenue = 0;
            
            $monthBookings = $bookings->where('status', 'completed')->filter(function ($booking) use ($month) {
                return \Carbon\Carbon::parse($booking->created_at)->format('Y-m') === $month->format('Y-m');
            });
            
            foreach ($monthBookings as $booking) {
                if ($booking->rental_type === 'Daily rentals') {
                    // For daily rentals, calculate based on actual days
                    $checkIn = \Carbon\Carbon::parse($booking->move_in_date);
                    // Calculate move_out_date based on move_in_date and duration_months (days)
                    $checkOut = $checkIn->copy()->addDays($booking->duration_months);
                    $days = $checkIn->diffInDays($checkOut);
                    $dailyRate = $booking->property_price / 30; // Convert stored monthly rate back to daily rate
                    $monthRevenue += $dailyRate * $days;
                } else {
                    // For monthly rentals, use the total_amount as is
                    $monthRevenue += $booking->total_amount;
                }
            }
            
            $monthlyRevenue[] = [
                'month' => $month->format('M Y'),
                'revenue' => $monthRevenue
            ];
        }

        // Property occupancy rates (top 5)
        $occupancyData = [];
        foreach ($properties as $property) {
            $propertyBookings = $bookings->where('property_id', $property->id);
            $totalBookingsCount = $propertyBookings->count();
            $completedBookingsCount = $propertyBookings->where('status', 'completed')->count();
            $occupancyRate = $totalBookingsCount > 0 ? round(($completedBookingsCount / $totalBookingsCount) * 100, 2) : 0;
            
            $occupancyData[] = [
                'property_name' => $property->apartment,
                'occupancy_rate' => $occupancyRate
            ];
        }
        
        // Sort by occupancy rate descending and take top 5
        usort($occupancyData, function($a, $b) {
            return $b['occupancy_rate'] <=> $a['occupancy_rate'];
        });
        
        $occupancyData = array_slice($occupancyData, 0, 5);

        // Updated booking status distribution - removed pending, only showing pending verification and other statuses
        $statusDistribution = [
            'pending_verification' => $bookings->where('status', 'reserved')->where('payment_status', 'pending_verification')->count(),
            'reserved' => $bookings->where('status', 'reserved')->where('payment_status', 'paid')->count(),
            'active' => $bookings->where('status', 'active')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
            'rejected' => $bookings->where('status', 'rejected')->count(),
        ];

        // Top performing properties by revenue - considering daily rates
        $topProperties = [];
        foreach ($properties as $property) {
            $propertyRevenue = 0;
            $completedBookings = $bookings->where('property_id', $property->id)->where('status', 'completed');
            
            foreach ($completedBookings as $booking) {
                if ($booking->rental_type === 'Daily rentals') {
                    // For daily rentals, calculate based on actual days
                    $checkIn = \Carbon\Carbon::parse($booking->move_in_date);
                    // Calculate move_out_date based on move_in_date and duration_months (days)
                    $checkOut = $checkIn->copy()->addDays($booking->duration_months);
                    $days = $checkIn->diffInDays($checkOut);
                    $dailyRate = $booking->property_price / 30; // Convert stored monthly rate back to daily rate
                    $propertyRevenue += $dailyRate * $days;
                } else {
                    // For monthly rentals, use the total_amount as is
                    $propertyRevenue += $booking->total_amount;
                }
            }
            
            if ($propertyRevenue > 0) {
                $topProperties[] = [
                    'property_name' => $property->apartment,
                    'revenue' => $propertyRevenue
                ];
            }
        }
        
        // Sort by revenue descending and take top 5
        usort($topProperties, function($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });
        
        $topProperties = array_slice($topProperties, 0, 5);

        return view('admin.reports', compact(
            'userData', 
            'properties', 
            'bookings', 
            'totalProperties', 
            'totalBookings', 
            'activeRentals', 
            'totalRevenue', 
            'monthlyRevenue', 
            'occupancyData',
            'statusDistribution',
            'topProperties'
        ));
    }
}