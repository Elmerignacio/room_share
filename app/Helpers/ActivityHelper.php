<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class ActivityHelper
{
    /**
     * Log admin activity
     */
    public static function logActivity($adminEmail, $adminName, $actionType, $targetType, $targetName, $description, $additionalData = null)
    {
        // Handle cases where admin email or name is null
        $adminEmail = $adminEmail ?? 'system@apartmentrental.com';
        $adminName = $adminName ?? 'System';
        
        return DB::table('admin_activities')->insert([
            'admin_email' => $adminEmail,
            'admin_name' => $adminName,
            'action_type' => $actionType,
            'target_type' => $targetType,
            'target_name' => $targetName,
            'description' => $description,
            'additional_data' => $additionalData ? json_encode($additionalData) : null,
            'created_at' => now(),
        ]);
    }

    /**
     * Get recent admin activities
     */
    public static function getRecentActivities($limit = 10)
    {
        return DB::table('admin_activities')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get activities by admin
     */
    public static function getActivitiesByAdmin($adminEmail, $limit = 10)
    {
        return DB::table('admin_activities')
            ->where('admin_email', $adminEmail)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Log property approval activity
     */
    public static function logPropertyApproval($adminEmail, $adminName, $propertyName, $ownerName, $status)
    {
        $actionType = '';
        $description = '';
        
        if ($status === 'Available') {
            $actionType = 'property_approved';
            $description = "Approved property '{$propertyName}' by {$ownerName}";
        } elseif ($status === 'Rejected') {
            $actionType = 'property_rejected';
            $description = "Rejected property '{$propertyName}' by {$ownerName}";
        } else {
            $actionType = 'property_status_updated';
            $description = "Updated property '{$propertyName}' status to {$status}";
        }

        return self::logActivity(
            $adminEmail,
            $adminName,
            $actionType,
            'property',
            $propertyName,
            $description,
            [
                'property_name' => $propertyName,
                'owner_name' => $ownerName,
                'new_status' => $status
            ]
        );
    }

    /**
     * Log user creation activity
     */
    public static function logUserCreation($adminEmail, $adminName, $userName, $userRole)
    {
        return self::logActivity(
            $adminEmail,
            $adminName,
            'user_created',
            'user',
            $userName,
            "Created new {$userRole} account for {$userName}",
            [
                'user_name' => $userName,
                'user_role' => $userRole
            ]
        );
    }

    /**
     * Get activity icon based on action type
     */
    public static function getActivityIcon($actionType)
    {
        $icons = [
            'property_approved' => '✅',
            'property_rejected' => '❌',
            'property_status_updated' => '📝',
            'user_created' => '👤',
            'login' => '🔑',
            'logout' => '🚪',
            'chat_sent' => '💬',
            'default' => '📋'
        ];

        return $icons[$actionType] ?? $icons['default'];
    }

    /**
     * Get activity color based on action type
     */
    public static function getActivityColor($actionType)
    {
        $colors = [
            'property_approved' => 'text-green-600',
            'property_rejected' => 'text-red-600',
            'property_status_updated' => 'text-blue-600',
            'user_created' => 'text-purple-600',
            'login' => 'text-teal-600',
            'logout' => 'text-gray-600',
            'chat_sent' => 'text-indigo-600',
            'default' => 'text-gray-700'
        ];

        return $colors[$actionType] ?? $colors['default'];
    }

    /**
     * Format time ago for activities
     */
    public static function getTimeAgo($timestamp)
    {
        $now = now();
        $time = \Carbon\Carbon::parse($timestamp);
        
        $diffInMinutes = $now->diffInMinutes($time);
        $diffInHours = $now->diffInHours($time);
        $diffInDays = $now->diffInDays($time);

        if ($diffInMinutes < 60) {
            return $diffInMinutes === 0 ? 'Just now' : $diffInMinutes . 'm ago';
        } elseif ($diffInHours < 24) {
            return $diffInHours . 'h ago';
        } elseif ($diffInDays < 7) {
            return $diffInDays . 'd ago';
        } else {
            return $time->format('M j');
        }
    }

    /**
     * Clean old activities (older than 30 days)
     */
    public static function cleanupOldActivities()
    {
        return DB::table('admin_activities')
            ->where('created_at', '<', now()->subDays(30))
            ->delete();
    }
}