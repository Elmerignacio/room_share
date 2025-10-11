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
                } catch (\Exception $e) {
                    // Handle gracefully if table doesn't exist yet
                    $adminUnreadCount = 0;
                    $adminNotificationCount = 0;
                }
                $view->with('adminUnreadCount', $adminUnreadCount);
                $view->with('adminNotificationCount', $adminNotificationCount);
            }
            
            // Check if current route contains 'owner' for owner routes
            if (request()->path() && str_contains(request()->path(), 'owner')) {
                $ownerUnreadCount = 0;
                $notificationCount = 0;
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
                        } else {
                            $notificationCount = 0;
                        }
                    }
                } catch (\Exception $e) {
                    // Handle gracefully if table doesn't exist yet or user not authenticated
                    $ownerUnreadCount = 0;
                    $notificationCount = 0;
                }
                $view->with('ownerUnreadCount', $ownerUnreadCount);
                $view->with('notificationCount', $notificationCount);
            }
        });

        // Specific view composers for Admin and Owner sidebars as backup
        View::composer(['components.Admin.sidebar', 'Admin.*'], function ($view) {
            $adminUnreadCount = 0;
            try {
                ChatHelper::ensureTableExists();
                $adminUnreadCount = ChatHelper::getAdminUnreadCount();
            } catch (\Exception $e) {
                // Handle gracefully if table doesn't exist yet
                $adminUnreadCount = 0;
            }
            $view->with('adminUnreadCount', $adminUnreadCount);
        });

        View::composer(['components.Owner.sidebar', 'Owner.*'], function ($view) {
            $ownerUnreadCount = 0;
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
                    }
                }
            } catch (\Exception $e) {
                // Handle gracefully if table doesn't exist yet or user not authenticated
                $ownerUnreadCount = 0;
            }
            $view->with('ownerUnreadCount', $ownerUnreadCount);
        });

        // Global fallback variables to prevent undefined variable errors
        View::share('adminUnreadCount', 0);
        View::share('adminNotificationCount', 0);
        View::share('ownerUnreadCount', 0);
        View::share('notificationCount', 0);
    }
}