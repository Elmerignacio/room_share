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
     * Create new application notification for property owner
     */
    public static function createNewApplicationNotification($userId, $propertyData, $applicationData)
    {
        // Safely access application data with defaults
        $applicationId = $applicationData['application_id'] ?? 'N/A';
        $moveInDate = $applicationData['move_in_date'] ?? 'N/A';
        $durationMonths = $applicationData['contract_duration'] ?? 'N/A';
        $numberOfOccupants = $applicationData['number_of_occupants'] ?? 'N/A';
        $contactNumber = $applicationData['contact_number'] ?? 'N/A';

        $title = 'New Application Received! 📋';
        $message = "You have received a new application for your property '{$propertyData['apartment']}' located at {$propertyData['location']}.
" .
                   "Application ID: {$applicationId}
" .
                   "Move-in Date: {$moveInDate}
" .
                   "Contract Duration: {$durationMonths} months
" .
                   "Number of Occupants: {$numberOfOccupants}
" .
                   "Applicant Contact: {$contactNumber}
" .
                   "Please check your applications to review and respond to this request.";

        return self::create(
            $userId,
            'new_application',
            $title,
            $message,
            [
                'property_id' => $propertyData['id'] ?? null,
                'property_name' => $propertyData['apartment'] ?? 'Unknown Property',
                'application_id' => $applicationId,
                'applicant_contact' => $contactNumber
            ]
        );
    }

    /**
     * Create application status notification for applicant
     */
    public static function createApplicationStatusNotification($userId, $applicationId, $status, $propertyName)
    {
        switch ($status) {
            case 'For Landlord Review':
                $title = 'Application Under Review 👀';
                $message = "Your application for '{$propertyName}' is now under review by the property owner. We'll notify you once a decision has been made.";
                break;
            case 'approved':
                $title = 'Application Approved! 🎉';
                $message = "Great news! Your application for '{$propertyName}' has been approved. Please proceed with the next steps as outlined in your application.";
                break;
            case 'rejected':
                $title = 'Application Update';
                $message = "Your application for '{$propertyName}' has been reviewed and unfortunately, it has been rejected. Please contact the property owner for more information.";
                break;
            case 'Active Tenant':
                $title = 'Application Confirmed! ✅';
                $message = "Congratulations! Your application for '{$propertyName}' has been finalized and you are now an active tenant. Welcome aboard!";
                break;
            case 'Awaiting Landlord Final Approval':
                $title = 'Payment Verified! 🎉';
                $message = "Your payment for application #{$applicationId} has been verified. Your application is now awaiting the landlord's final approval.";
                break;
            default:
                $title = 'Application Status Updated';
                $message = "The status of your application for '{$propertyName}' has been updated to: {$status}";
        }

        return self::create(
            $userId,
            'application_status_update',
            $title,
            $message,
            [
                'application_id' => $applicationId,
                'property_name' => $propertyName,
                'status' => $status
            ]
        );
    }

    /**
     * Create application payment verified notification for applicant
     */
    public static function createApplicationPaymentVerifiedNotification($userId, $applicationId, $propertyName)
    {
        $title = 'Payment Verified! 🎉';
        $message = "Your payment for application #{$applicationId} for '{$propertyName}' has been verified. Your application is now awaiting the landlord's final approval.";

        return self::create(
            $userId,
            'application_payment_verified',
            $title,
            $message,
            [
                'application_id' => $applicationId,
                'property_name' => $propertyName
            ]
        );
    }

    /**
     * Create application payment rejected notification for applicant
     */
    public static function createApplicationPaymentRejectedNotification($userId, $applicationId, $propertyName, $reason)
    {
        $title = 'Payment Rejected ⚠️';
        $message = "Your payment for application #{$applicationId} for '{$propertyName}' has been rejected. Reason: {$reason}";

        return self::create(
            $userId,
            'application_payment_rejected',
            $title,
            $message,
            [
                'application_id' => $applicationId,
                'property_name' => $propertyName,
                'rejection_reason' => $reason
            ]
        );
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

    /**
     * Get count of pending properties for admin
     */
    public static function getPendingPropertyCount()
    {
        return DB::table('addproperties')
            ->where('status', 'Pending')
            ->count();
    }

    /**
     * Mark pending property notifications as read/viewed
     */
    public static function markPendingPropertiesAsViewed($adminId)
    {
        // For now, we'll use a simple approach by storing a timestamp in the session
        // indicating when pending properties were last viewed
        session()->put('pending_properties_last_viewed', now());
    }

    /**
     * Check if there are new pending properties since last view
     */
    public static function getNewPendingPropertyCount()
    {
        // Get the last viewed timestamp
        $lastViewed = session()->get('pending_properties_last_viewed');
        
        if (!$lastViewed) {
            // If never viewed, return all pending properties count
            return self::getPendingPropertyCount();
        }
        
        // Count pending properties created after last view
        return DB::table('addproperties')
            ->where('status', 'Pending')
            ->where('created_at', '>', $lastViewed)
            ->count();
    }

    /**
     * Get count of pending visit requests for admin
     */
    public static function getPendingVisitRequestCount()
    {
        return DB::table('visit_requests')
            ->where('status', 'pending')
            ->count();
    }

    /**
     * Get count of "For Landlord Review" visit requests for owner
     */
    public static function getForLandlordReviewVisitRequestCount($userId)
    {
        return DB::table('visit_requests')
            ->join('addproperties', 'visit_requests.property_id', '=', 'addproperties.property_id')
            ->where('addproperties.user_id', $userId)
            ->where('visit_requests.status', 'for landlord review')
            ->count();
    }

    /**
     * Get count of applications with "Pending for Admin Review" status
     */
    public static function getPendingForAdminReviewCount()
    {
        return DB::table('applications')
            ->where('status', 'Pending for Admin Review')
            ->count();
    }

    /**
     * Get count of applications with "For Landlord Review" status for owner
     */
    public static function getForLandlordReviewApplicationCount($userId)
    {
        return DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->where('addproperties.user_id', $userId)
            ->where('applications.status', 'For Landlord Review')
            ->count();
    }

    /**
     * Get count of applications with "Awaiting Landlord Final Approval" status for owner
     */
    public static function getAwaitingLandlordFinalApprovalApplicationCount($userId)
    {
        return DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->where('addproperties.user_id', $userId)
            ->where('applications.status', 'Awaiting Landlord Final Approval')
            ->count();
    }

    /**
     * Get combined count of applications with "For Landlord Review" and "Awaiting Landlord Final Approval" status for owner
     */
    public static function getCombinedLandlordApplicationCount($userId)
    {
        return DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->where('addproperties.user_id', $userId)
            ->whereIn('applications.status', ['For Landlord Review', 'Awaiting Landlord Final Approval'])
            ->count();
    }
}