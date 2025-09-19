<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class NotificationHelper
{
    /**
     * Create a new notification
     */
    public static function create($userEmail, $type, $title, $message, $data = null)
    {
        return DB::table('notifications')->insert([
            'user_email' => $userEmail,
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
    public static function getUnreadCount($userEmail)
    {
        return DB::table('notifications')
            ->where('user_email', $userEmail)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get all notifications for user
     */
    public static function getUserNotifications($userEmail, $limit = 10)
    {
        return DB::table('notifications')
            ->where('user_email', $userEmail)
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
            ->where('id', $notificationId)
            ->update([
                'is_read' => true,
                'updated_at' => now()
            ]);
    }

    /**
     * Mark all notifications as read for user
     */
    public static function markAllAsRead($userEmail)
    {
        return DB::table('notifications')
            ->where('user_email', $userEmail)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'updated_at' => now()
            ]);
    }

    /**
     * Create property approval notification
     */
    public static function createPropertyApprovalNotification($propertyOwnerEmail, $propertyData, $status)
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
            $propertyOwnerEmail,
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
    public static function createPropertyRequestNotification($ownerName, $ownerEmail, $propertyData)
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
        $adminEmails = self::getAdminEmails();
        
        foreach ($adminEmails as $adminEmail) {
            self::create(
                $adminEmail,
                'property_request',
                $title,
                $message,
                [
                    'owner_name' => $ownerName,
                    'owner_email' => $ownerEmail,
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
    public static function createNewBookingNotification($ownerEmail, $propertyData, $bookingData)
    {
        $title = 'New Booking Request! 📅';
        $message = "You have received a new booking request for your property '{$propertyData['apartment']}' located at {$propertyData['location']}.\n\n" .
                   "Booking ID: {$bookingData['booking_id']}\n" .
                   "Move-in Date: {$bookingData['move_in_date']}\n" .
                   "Duration: {$bookingData['duration_months']} months\n" .
                   "Number of Guests: {$bookingData['number_of_guests']}\n" .
                   "Total Amount: ₱" . number_format($bookingData['total_amount'], 2) . "\n" .
                   "Deposit Amount: ₱" . number_format($bookingData['deposit_amount'], 2) . "\n" .
                   "Client Contact: {$bookingData['contact_number']}\n\n" .
                   "Please check your bookings to review and confirm this request.";

        return self::create(
            $ownerEmail,
            'new_booking',
            $title,
            $message,
            [
                'property_id' => $propertyData['id'],
                'property_name' => $propertyData['apartment'],
                'booking_id' => $bookingData['booking_id'],
                'client_contact' => $bookingData['contact_number']
            ]
        );
    }

    /**
     * Get admin email addresses
     */
    private static function getAdminEmails()
    {
        return DB::table('users')
            ->whereIn('role', ['admin', 'admin_support'])
            ->pluck('email')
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