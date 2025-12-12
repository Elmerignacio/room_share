<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helpers\ChatHelper;
use App\Helpers\NotificationHelper;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Universal view composer to share notification counts across all views
        View::composer('*', function ($view) {
            // Check if current route contains 'admin' for admin routes
            if (request()->path() && str_contains(request()->path(), 'admin')) {
                $adminUnreadCount = 0;
                $adminNotificationCount = 0;
                $adminPendingPropertyCount = 0;
                $adminPendingVisitRequestCount = 0;
                $adminPendingApplicationCount = 0;
                $adminPendingUserCount = 0; // Add this line
                try {
                    ChatHelper::ensureTableExists();
                    $adminUnreadCount = ChatHelper::getAdminUnreadCount();
                    
                    // Get admin notification count using user ID
                    $adminUser = session()->get('user_email');
                    if ($adminUser) {
                        // Get user ID from email for notifications
                        $user = DB::table('users')->where('email', $adminUser)->first();
                        if ($user) {
                            $adminNotificationCount = NotificationHelper::getUnreadCount($user->user_id);
                        }
                    }
                    
                    // Get pending property count (new vs existing)
                    $adminPendingPropertyCount = NotificationHelper::getNewPendingPropertyCount();
                    
                    // Get pending visit request count
                    $adminPendingVisitRequestCount = NotificationHelper::getPendingVisitRequestCount();
                    
                    // Get pending application count
                    $adminPendingApplicationCount = NotificationHelper::getPendingForAdminReviewCount();
                    
                    // Get pending user count
                    $adminPendingUserCount = DB::table('users')
                        ->where('status', 'pending')
                        ->count();
                    
                    // Get pending payment count (only for 'pending payment' status)
                    $adminPendingPaymentCount = 0;
                    try {
                        $adminPendingPaymentCount = DB::table('payments')
                            ->join('applications', 'payments.application_id', '=', 'applications.application_id')
                            ->where('payments.payment_status', 'pending payment')
                            ->count();
                    } catch (\Exception $e) {
                        $adminPendingPaymentCount = 0;
                    }
                } catch (\Exception $e) {
                    // Handle gracefully if table doesn't exist yet
                    $adminUnreadCount = 0;
                    $adminNotificationCount = 0;
                    $adminPendingPropertyCount = 0;
                    $adminPendingVisitRequestCount = 0;
                    $adminPendingApplicationCount = 0;
                    $adminPendingUserCount = 0; // Add this line
                }
                $view->with('adminUnreadCount', $adminUnreadCount);
                $view->with('adminNotificationCount', $adminNotificationCount);
                $view->with('adminPendingPropertyCount', $adminPendingPropertyCount);
                $view->with('adminPendingVisitRequestCount', $adminPendingVisitRequestCount);
                $view->with('adminPendingApplicationCount', $adminPendingApplicationCount);
                $view->with('adminPendingUserCount', $adminPendingUserCount); // Add this line
                $view->with('adminPendingPaymentCount', $adminPendingPaymentCount);
            }            
            // Check if current route contains 'owner' or 'landlord' for owner routes
            if (request()->path() && (str_contains(request()->path(), 'owner') || str_contains(request()->path(), 'landlord'))) {
                $ownerUnreadCount = 0;
                $notificationCount = 0;
                $approvedAvailablePropertiesCount = 0;
                $combinedLandlordApplicationCount = 0; // Changed from separate counts
                try {
                    // Check both Laravel Auth and session-based auth
                    $ownerEmail = null;
                    
                    // First try Laravel Auth (if available)
                    if (Auth::check() && Auth::user()->email) {
                        $ownerEmail = Auth::user()->email;
                    }
                    // Fallback to session-based auth (used by owner system)
                    elseif (session()->get('user_email') && session()->get('user_role') === 'landlord') {
                        $ownerEmail = session()->get('user_email');
                    }
                    
                    if ($ownerEmail) {
                        ChatHelper::ensureTableExists();
                        $ownerUnreadCount = ChatHelper::getOwnerUnreadCount($ownerEmail);
                        
                        // Get user ID from email for notifications
                        $user = DB::table('users')->where('email', $ownerEmail)->first();
                        if ($user) {
                            $notificationCount = NotificationHelper::getUnreadCount($user->user_id);
                            
                            // Get count of approved available properties for this owner
                            // Check if user has viewed properties recently
                            $lastViewed = session()->get('properties_last_viewed');
                            
                            if ($lastViewed) {
                                // Count properties that became available after last view
                                $approvedAvailablePropertiesCount = DB::table('addproperties')
                                    ->where('user_id', $user->user_id)
                                    ->where('status', 'available')
                                    ->where('updated_at', '>', $lastViewed)
                                    ->count();
                            } else {
                                // If never viewed, count all available properties
                                $approvedAvailablePropertiesCount = DB::table('addproperties')
                                    ->where('user_id', $user->user_id)
                                    ->where('status', 'available')
                                    ->count();
                            }
                            
                            // Get combined count of "For Landlord Review" and "Awaiting Landlord Final Approval" applications
                            $combinedLandlordApplicationCount = NotificationHelper::getCombinedLandlordApplicationCount($user->user_id);
                        } else {
                            $notificationCount = 0;
                        }
                    }
                } catch (\Exception $e) {
                    // Handle gracefully if table doesn't exist yet or user not authenticated
                    $ownerUnreadCount = 0;
                    $notificationCount = 0;
                    $approvedAvailablePropertiesCount = 0;
                    $combinedLandlordApplicationCount = 0; // Changed from separate counts
                }
                $view->with('ownerUnreadCount', $ownerUnreadCount);
                $view->with('notificationCount', $notificationCount);
                $view->with('approvedAvailablePropertiesCount', $approvedAvailablePropertiesCount);
                $view->with('combinedLandlordApplicationCount', $combinedLandlordApplicationCount); // Changed from separate counts
            }
            
            // Check if current route contains 'client' for client routes
            if (request()->path() && str_contains(request()->path(), 'client')) {
                $clientUnreadInquiriesCount = 0;
                try {
                    // Get client name from session
                    $clientName = session()->get('user_name');
                    if ($clientName) {
                        ChatHelper::ensureTableExists();
                        $clientUnreadInquiriesCount = ChatHelper::getClientUnreadInquiriesCount($clientName);
                    }
                } catch (\Exception $e) {
                    // Handle gracefully if table doesn't exist yet or user not authenticated
                    $clientUnreadInquiriesCount = 0;
                }
                $view->with('clientUnreadInquiriesCount', $clientUnreadInquiriesCount);
            }
        });

        // Specific view composers for Admin and Owner sidebars as backup
        View::composer(['components.Admin.sidebar', 'Admin.*'], function ($view) {
            $adminUnreadCount = 0;
            $adminPendingPropertyCount = 0;
            $adminPendingVisitRequestCount = 0;
            $adminPendingApplicationCount = 0;
            $adminPendingUserCount = 0; // Add this line
            try {
                ChatHelper::ensureTableExists();
                $adminUnreadCount = ChatHelper::getAdminUnreadCount();
                
                // Get pending property count (new vs existing)
                $adminPendingPropertyCount = NotificationHelper::getNewPendingPropertyCount();
                
                // Get pending visit request count
                $adminPendingVisitRequestCount = NotificationHelper::getPendingVisitRequestCount();
                
                // Get pending application count
                $adminPendingApplicationCount = NotificationHelper::getPendingForAdminReviewCount();
                
                // Get pending user count
                $adminPendingUserCount = DB::table('users')
                    ->where('status', 'pending')
                    ->count();
                
                // Get pending payment count (only for 'pending payment' status)
                $adminPendingPaymentCount = 0;
                try {
                    $adminPendingPaymentCount = DB::table('payments')
                        ->join('applications', 'payments.application_id', '=', 'applications.application_id')
                        ->where('payments.payment_status', 'pending payment')
                        ->count();
                } catch (\Exception $e) {
                    $adminPendingPaymentCount = 0;
                }
            } catch (\Exception $e) {
                // Handle gracefully if table doesn't exist yet
                $adminUnreadCount = 0;
                $adminPendingPropertyCount = 0;
                $adminPendingVisitRequestCount = 0;
                $adminPendingApplicationCount = 0;
                $adminPendingUserCount = 0; // Add this line
            }
            $view->with('adminUnreadCount', $adminUnreadCount);
            $view->with('adminPendingPropertyCount', $adminPendingPropertyCount);
            $view->with('adminPendingVisitRequestCount', $adminPendingVisitRequestCount);
            $view->with('adminPendingApplicationCount', $adminPendingApplicationCount);
            $view->with('adminPendingUserCount', $adminPendingUserCount); // Add this line
            $view->with('adminPendingPaymentCount', $adminPendingPaymentCount);
        });
        // Fixed the pattern matching to correctly match both Owner and owner sidebar components
        View::composer(['components.Owner.sidebar', 'components.owner.sidebar', 'Owner.*', 'owner.*', 'landlord/*'], function ($view) {
            $ownerUnreadCount = 0;
            $approvedAvailablePropertiesCount = 0;
            $forLandlordReviewVisitRequestCount = 0;
            $combinedLandlordApplicationCount = 0; // Changed from separate counts
            $landlordConfirmationPaymentCount = 0; // Moved outside try-catch block
            $pendingReportCount = 0; // Added for report problem notifications
            try {
                // Check both Laravel Auth and session-based auth
                $ownerEmail = null;
                
                // First try Laravel Auth (if available)
                if (Auth::check() && Auth::user()->email) {
                    $ownerEmail = Auth::user()->email;
                }
                // Fallback to session-based auth (used by owner system)
                elseif (session()->get('user_email') && session()->get('user_role') === 'landlord') {
                    $ownerEmail = session()->get('user_email');
                }
                
                if ($ownerEmail) {
                    ChatHelper::ensureTableExists();
                    $ownerUnreadCount = ChatHelper::getOwnerUnreadCount($ownerEmail);
                    
                    // Get user ID from email for notifications
                    $user = DB::table('users')->where('email', $ownerEmail)->first();
                    if ($user) {
                        $notificationCount = NotificationHelper::getUnreadCount($user->user_id);
                        View::share('notificationCount', $notificationCount);
                        
                        // Get count of approved available properties for this owner
                        // Check if user has viewed properties recently
                        $lastViewed = session()->get('properties_last_viewed');
                        
                        if ($lastViewed) {
                            // Count properties that became available after last view
                            $approvedAvailablePropertiesCount = DB::table('addproperties')
                                ->where('user_id', $user->user_id)
                                ->where('status', 'available')
                                ->where('updated_at', '>', $lastViewed)
                                ->count();
                        } else {
                            // If never viewed, count all available properties
                            $approvedAvailablePropertiesCount = DB::table('addproperties')
                                ->where('user_id', $user->user_id)
                                ->where('status', 'available')
                                ->count();
                        }
                        
                        // Get count of "For Landlord Review" visit requests for this owner
                        $forLandlordReviewVisitRequestCount = NotificationHelper::getForLandlordReviewVisitRequestCount($user->user_id);
                        
                        // Get combined count of "For Landlord Review" and "Awaiting Landlord Final Approval" applications
                        $combinedLandlordApplicationCount = NotificationHelper::getCombinedLandlordApplicationCount($user->user_id);
                        
                        // Get count of payments with "landlord confirmation" status for this owner
                        try {
                            $landlordConfirmationPaymentCount = DB::table('payments')
                                ->join('applications', 'payments.application_id', '=', 'applications.application_id')
                                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                                ->where('addproperties.user_id', $user->user_id)
                                ->where('payments.payment_status', 'landlord confirmation')
                                ->count();
                        } catch (\Exception $e) {
                            $landlordConfirmationPaymentCount = 0;
                        }
                        
                        // Get count of pending problem reports for this owner's properties
                        try {
                            // Get all properties owned by this landlord
                            $properties = DB::table('addproperties')
                                ->where('user_id', $user->user_id)
                                ->pluck('property_id')
                                ->toArray();
                                
                            // Count pending reports for these properties
                            $pendingReportCount = DB::table('report_problem')
                                ->whereIn('property_id', $properties)
                                ->where('status', 'pending')
                                ->count();
                        } catch (\Exception $e) {
                            $pendingReportCount = 0;
                        }
                    }
                }
            } catch (\Exception $e) {
                // Handle gracefully if table doesn't exist yet or user not authenticated
                $ownerUnreadCount = 0;
                $approvedAvailablePropertiesCount = 0;
                $forLandlordReviewVisitRequestCount = 0;
                $combinedLandlordApplicationCount = 0; // Changed from separate counts
                $landlordConfirmationPaymentCount = 0; // Ensure it's initialized even in exception
                $pendingReportCount = 0; // Ensure it's initialized even in exception
            }
            $view->with('ownerUnreadCount', $ownerUnreadCount);
            $view->with('approvedAvailablePropertiesCount', $approvedAvailablePropertiesCount);
            $view->with('forLandlordReviewVisitRequestCount', $forLandlordReviewVisitRequestCount);
            $view->with('combinedLandlordApplicationCount', $combinedLandlordApplicationCount); // Changed from separate counts
            $view->with('landlordConfirmationPaymentCount', $landlordConfirmationPaymentCount);
            $view->with('pendingReportCount', $pendingReportCount); // Pass the pending report count
        });
        // Global fallback variables to prevent undefined variable errors
        View::share('adminUnreadCount', 0);
        View::share('adminNotificationCount', 0);
        View::share('adminPendingPropertyCount', 0);
        View::share('adminPendingVisitRequestCount', 0);
        View::share('adminPendingApplicationCount', 0);
        View::share('adminPendingUserCount', 0); // Add this line
        View::share('adminPendingPaymentCount', 0);
        View::share('adminPendingPaymentCount', 0);
        View::share('ownerUnreadCount', 0);
        View::share('notificationCount', 0);
        View::share('approvedAvailablePropertiesCount', 0);
        View::share('forLandlordReviewVisitRequestCount', 0);
        View::share('combinedLandlordApplicationCount', 0); // Changed from separate counts
        View::share('landlordConfirmationPaymentCount', 0);
        View::share('clientUnreadInquiriesCount', 0);
    }
}