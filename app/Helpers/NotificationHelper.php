<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class NotificationHelper
{
    /**
     * Create a new notification
     */
    public static function create($userId, $type, $title, $message, $data = null)
    {
        return DB::table('notifications')->insert([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data ? json_encode($data) : null,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get unread notifications count for user
     */
    public static function getUnreadCount($userId)
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get all notifications for user
     */
    public static function getUserNotifications($userId, $limit = 10)
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Mark notification as read
     */
    public static function markAsRead($notificationId)
    {
        return DB::table('notifications')
            ->where('notification_id', $notificationId)
            ->update([
                'is_read' => true,
                'updated_at' => now()
            ]);
    }

    /**
     * Mark all notifications as read for user
     */
    public static function markAllAsRead($userId)
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'updated_at' => now()
            ]);
    }

    /**
     * Mark all notifications of a specific type as read for user
     */
    public static function markTypeAsRead($userId, $type)
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->where('type', $type)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'updated_at' => now()
            ]);
    }

    /**
     * Create property approval notification
     */
    public static function createPropertyApprovalNotification($userId, $propertyData, $status)
    {
        if ($status === 'Available') {
            $title = 'Property Approved! 🎉';
            $message = "Great news! Your property '{$propertyData['apartment']}' located at {$propertyData['location']} has been approved and is now available for rent.";
        } elseif ($status === 'Rejected') {
            $title = 'Property Status Update';
            $message = "Your property '{$propertyData['apartment']}' located at {$propertyData['location']} requires review. Please contact admin for more details.";
        } else {
            $title = 'Property Status Updated';
            $message = "Your property '{$propertyData['apartment']}' status has been updated to: {$status}";
        }

        return self::create(
            $userId,
            'property_status_update',
            $title,
            $message,
            [
                'property_id' => $propertyData['id'],
                'property_name' => $propertyData['apartment'],
                'location' => $propertyData['location'],
                'status' => $status
            ]
        );
    }

    /**
     * Create property request notification for admin
     */
    public static function createPropertyRequestNotification($ownerName, $userId, $propertyData)
    {
        $title = 'New Property Request 📋';
        $message = "New property submission from {$ownerName} requires your review:\n\n" .
                   "🏠 Property: {$propertyData['apartment']}\n" .
                   "📍 Location: {$propertyData['location']}\n" .
                   "💰 Price: ₱{$propertyData['price']}\n" .
                   "🏢 Type: {$propertyData['property_type']}\n" .
                   "⏰ Rental: {$propertyData['rental_type']}\n" .
                   "🛏️ Bedrooms: {$propertyData['bedrooms']}\n" .
                   "🚿 Bathrooms: {$propertyData['bathrooms']}\n" .
                   "📐 Area: {$propertyData['area']} sqft";

        // Send notification to all admin users
        $adminIds = self::getAdminIds();
        
        foreach ($adminIds as $adminId) {
            self::create(
                $adminId,
                'property_request',
                $title,
                $message,
                [
                    'owner_name' => $ownerName,
                    'owner_id' => $userId,
                    'property_name' => $propertyData['apartment'],
                    'location' => $propertyData['location'],
                    'price' => $propertyData['price'],
                    'property_type' => $propertyData['property_type'],
                    'action_url' => '/admin/apartment?highlight=' . urlencode($propertyData['apartment'])
                ]
            );
        }
        
        return true;
    }

    /**
     * Create new booking notification for property owner
     */
    public static function createNewBookingNotification($userId, $propertyData, $bookingData)
    {
        // Safely access booking data with defaults
        $bookingId = $bookingData['booking_id'] ?? 'N/A';
        $moveInDate = $bookingData['move_in_date'] ?? 'N/A';
        $durationMonths = $bookingData['duration_months'] ?? 'N/A';
        $numberOfGuests = $bookingData['number_of_guests'] ?? 'N/A';
        $totalAmount = isset($bookingData['total_amount']) ? number_format($bookingData['total_amount'], 2) : 'N/A';
        $depositAmount = isset($bookingData['deposit_amount']) ? number_format($bookingData['deposit_amount'], 2) : 'N/A';
        $contactNumber = $bookingData['contact_number'] ?? 'N/A';

        $title = 'New Booking Request! 📅';
        $message = "You have received a new booking request for your property '{$propertyData['apartment']}' located at {$propertyData['location']}.\n\n" .
                   "Booking ID: {$bookingId}\n" .
                   "Move-in Date: {$moveInDate}\n" .
                   "Duration: {$durationMonths} months\n" .
                   "Number of Guests: {$numberOfGuests}\n" .
                   "Total Amount: ₱{$totalAmount}\n" .
                   "Deposit Amount: ₱{$depositAmount}\n" .
                   "Client Contact: {$contactNumber}\n\n" .
                   "Please check your bookings to review and confirm this request.";

        return self::create(
            $userId,
            'new_booking',
            $title,
            $message,
            [
                'property_id' => $propertyData['id'] ?? null,
                'property_name' => $propertyData['apartment'] ?? 'Unknown Property',
                'booking_id' => $bookingId,
                'client_contact' => $contactNumber
            ]
        );
    }

    /**
     * Create rental completion notification for tenant
     */
    public static function createRentalCompletionNotification($userId, $propertyData)
    {
        $title = 'Rental Completed! 🎉';
        $propertyName = $propertyData['property_name'] ?? 'the property';
        $message = "Your rental for '{$propertyName}' has been completed.\n\n" .
                   "We're sending you this message to let you know that your rental period has expired.\n\n" .
                   "If you'd like to continue renting this property, please check your account for renting requests.\n\n" .
                   "This will take you directly to your account where you can manage your renting requests.";

        return self::create(
            $userId,
            'rental_completed',
            $title,
            $message,
            [
                'property_id' => $propertyData['property_id'],
                'property_name' => $propertyData['property_name'],
                'action_url' => route('client.account') . '#rental-requests'
            ]
        );
    }

    /**
     * Get admin user IDs
     */
    private static function getAdminIds()
    {
        return DB::table('users')
            ->whereIn('role', ['admin', 'admin_support'])
            ->pluck('user_id')
            ->toArray();
    }

    /**
     * Delete old notifications (older than 30 days)
     */
    public static function cleanupOldNotifications()
    {
        return DB::table('notifications')
            ->where('created_at', '<', now()->subDays(30))
            ->delete();
    }
}