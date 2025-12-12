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
use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
   public function Adrequestvisit(){
    // Get all visit requests with related property and client information
    $visitRequests = DB::table('visit_requests')
        ->join('addproperties', 'visit_requests.property_id', '=', 'addproperties.property_id')
        ->join('users as clients', 'visit_requests.user_id', '=', 'clients.user_id')
        ->select(
            'visit_requests.visit_request_id',
            'visit_requests.user_id',
            'visit_requests.property_id',
            'visit_requests.preferred_date',
            'visit_requests.preferred_time',
            'visit_requests.alternative_date',
            'visit_requests.alternative_time',
            'visit_requests.purpose_of_visit',
            'visit_requests.other_purpose',
            'visit_requests.additional_notes',
            'visit_requests.valid_id_path',
            'visit_requests.terms_agreed',
            'visit_requests.status',
            'visit_requests.created_at',
            'addproperties.apartment as property_name',
            'addproperties.location as property_location',
            'addproperties.rental_type as rental_type',
            'clients.name as client_name',
            'clients.email as client_email',
            'clients.contact_number as client_profile_phone'
        )
        ->orderBy('visit_requests.created_at', 'asc')
        ->get();

    return view('admin.request_visit', compact('visitRequests'));
}

    // Method to get detailed visit request information
    public function getVisitRequestDetails(Request $request, $requestId)
    {
        try {
            // Find the visit request with related data
            $visitRequest = DB::table('visit_requests')
                ->join('addproperties', 'visit_requests.property_id', '=', 'addproperties.property_id')
                ->join('users as clients', 'visit_requests.user_id', '=', 'clients.user_id')
                ->select(
                    'visit_requests.visit_request_id',
                    'visit_requests.user_id',
                    'visit_requests.property_id',
                    'visit_requests.preferred_date',
                    'visit_requests.preferred_time',
                    'visit_requests.alternative_date',
                    'visit_requests.alternative_time',
                    'visit_requests.purpose_of_visit',
                    'visit_requests.other_purpose',
                    'visit_requests.additional_notes',
                    'visit_requests.valid_id_path',
                    'visit_requests.terms_agreed',
                    'visit_requests.status',
                    'visit_requests.created_at',
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.rental_type as rental_type',
                    'addproperties.price as property_price',
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_profile_phone'
                )
                ->where('visit_requests.visit_request_id', $requestId)
                ->first();

            if (!$visitRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Visit request not found.'
                ], 404);
            }

            // Format image paths
            if ($visitRequest->valid_id_path) {
                $visitRequest->valid_id_path = $this->formatImagePath($visitRequest->valid_id_path);
            }

            return response()->json([
                'success' => true,
                'visitRequest' => $visitRequest
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching visit request details.'
            ], 500);
        }
    }

    // Method to update visit request status
    public function updateVisitRequestStatus(Request $request, $requestId)
    {
        try {
            // Validate the request
            $request->validate([
                'status' => 'required|string|in:pending,for landlord review,approved,completed,rejected'
            ]);

            // Find the visit request
            $visitRequest = DB::table('visit_requests')
                ->where('visit_request_id', $requestId)
                ->first();

            if (!$visitRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Visit request not found.'
                ], 404);
            }

            // Update the visit request status
            DB::table('visit_requests')
                ->where('visit_request_id', $requestId)
                ->update([
                    'status' => $request->status,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Visit request status updated successfully.',
                'status' => $request->status,
                'status_text' => $this->getVisitRequestStatusText($request->status)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating visit request status: ' . $e->getMessage()
            ], 500);
        }
    }

    // Helper function to get status text
    private function getVisitRequestStatusText($status) {
        $statusTexts = [
            'pending' => 'Pending',
            'for landlord review' => 'For Landlord Review',
            'approved' => 'Approved',
            'completed' => 'Completed',
            'rejected' => 'Rejected'
        ];
        return $statusTexts[$status] ?? ucfirst($status);
    }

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
    
    public function getUserDetails(Request $request, $id)
    {
        try {
            // Find the user
            $user = DB::table('users')->where('user_id', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            // Format the user data for the response
            $userData = [
                'user_id' => $user->user_id,
                'name' => $user->name,
                'email' => $user->email,
                'contact_number' => $user->contact_number,
                'role' => $user->role,
                'profile_picture' => $this->formatImagePath($user->profile_picture),
                'valid_id_type' => $user->valid_id_type,
                'valid_id_document' => $this->formatImagePath($user->valid_id_document),
                'selfie_with_id' => $this->formatImagePath($user->selfie_with_id),
                'proof_of_billing' => $this->formatImagePath($user->proof_of_billing),
                'ownership_type' => $user->ownership_type,
                'land_title_document' => $this->formatImagePath($user->land_title_document),
                'lease_authority_document' => $this->formatImagePath($user->lease_authority_document),
                'business_permit_document' => $this->formatImagePath($user->business_permit_document),
                'business_name' => $user->business_name,
                'tin_number' => $user->tin_number,
                'number_of_rental_units' => $user->number_of_rental_units,
                'primary_property_location' => $user->primary_property_location,
                'gcash_name' => $user->gcash_name,
                'gcash_number' => $user->gcash_number,
                'status' => $user->status,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at
            ];

            return response()->json([
                'success' => true,
                'user' => $userData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching user details.'
            ], 500);
        }
    }
    
    /**
     * Format image path for proper display
     */
    private function formatImagePath($path)
    {
        if (!$path) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        
        // Handle paths that are already correctly formatted
        if (strpos($path, '/storage/') === 0) {
            return $path;
        }
        
        // Handle new application directory paths
        if (strpos($path, 'application/') === 0) {
            return '/storage/' . $path;
        }
        
        // If it starts with 'images/', it's in the public/images directory
        if (strpos($path, 'images/') === 0) {
            return '/storage/' . $path;
        }        
        // If it starts with 'storage/app/public/images/', format it correctly
        if (strpos($path, 'storage/app/public/images/') === 0) {
            return '/storage/' . substr($path, 19); // Remove 'storage/app/public/' prefix
        }
        
        // If it starts with 'storage/images/', format it correctly
        if (strpos($path, 'storage/images/') === 0) {
            return '/storage/' . substr($path, 8); // Remove 'storage/' prefix
        }
        
        // Handle uploads directory paths
        if (strpos($path, 'uploads/') === 0) {
            return '/' . $path;
        }
        
        // Handle storage application paths
        if (strpos($path, 'storage/application/') === 0) {
            return '/' . $path;
        }
        
        // Handle admin QR code paths
        if (strpos($path, 'admin_qr_code/') === 0) {
            return '/storage/' . $path;
        }
        
        // Handle landlord QR code paths
        if (strpos($path, 'landlord_details/gcash_qr_codes/') === 0) {
            return '/storage/' . $path;
        }        
        // For other paths that might be stored incorrectly, try to fix them
        if (strpos($path, 'profile_pictures/') !== false || 
            strpos($path, 'valid_ids/') !== false || 
            strpos($path, 'selfies/') !== false || 
            strpos($path, 'proof_of_billing/') !== false || 
            strpos($path, 'land_titles/') !== false || 
            strpos($path, 'lease_authority/') !== false || 
            strpos($path, 'business_permits/') !== false ||
            strpos($path, 'income_documents/') !== false ||
            strpos($path, 'tenant_ids/') !== false ||
            strpos($path, 'visit_request/') !== false ||
            strpos($path, 'application/payment_receipt/') !== false) {
            // For payment receipts and other application paths, use the storage path
            return '/storage/' . $path;
        }        
        // For other paths, use asset helper as a fallback
        try {
            return asset($path);
        } catch (\Exception $e) {
            // If asset() fails, just return the path as is
            return '/' . ltrim($path, '/');
        }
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
            ->select('addproperties.*', 'users.name as owner_name', 'users.email as owner_email', 'users.profile_picture as landlord_avatar')
            ->orderBy('addproperties.created_at', 'desc')
            ->get();

        // Get notification count for admin
        $adminEmail = $request->session()->get('user_email');
        $adminNotificationCount = NotificationHelper::getUnreadCount($adminEmail);
        
        // Mark pending properties as viewed to hide the notification badge
        $adminUser = DB::table('users')->where('email', $adminEmail)->first();
        if ($adminUser) {
            NotificationHelper::markPendingPropertiesAsViewed($adminUser->user_id);
        }

        return view('admin.apartment', compact('properties', 'adminNotificationCount'));
    }
    public function AdminApplication(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id' => $request->session()->get('user_id'),
            'name' => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role' => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];

        // Get all applications across the platform for admin
        // Using subquery to get only the most recent payment for each application
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->leftJoin(DB::raw('(SELECT application_id, MAX(payment_id) as latest_payment_id FROM payments GROUP BY application_id) as latest_payments'), 'applications.application_id', '=', 'latest_payments.application_id')
            ->leftJoin('payments', function($join) {
                $join->on('payments.payment_id', '=', 'latest_payments.latest_payment_id');
            })
            ->select(
                'applications.application_id',
                'applications.user_id',
                'applications.property_id',
                'payments.payment_id',
                'payments.payment_receipt_path',
                'payments.gcash_reference_number',
                'payments.reservation_fee',
                'payments.security_deposit',
                'applications.status',
                'applications.created_at',
                'applications.move_in_date',
                'applications.number_of_occupants',
                'applications.contract_duration',
                'addproperties.apartment as property_name',
                'addproperties.price as property_price',
                'addproperties.location as property_location',
             'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone'
            )
            ->orderBy('applications.created_at', 'asc')
            ->get();

        // Calculate statistics
        $pendingRequests = $applications->where('status', 'pending')->count();
        $activeApplications = $applications->where('status', 'approved')->count();
        $thisMonth = $applications->filter(function ($application) {
            return $application->created_at >= now()->startOfMonth()->toDateTimeString();
        })->count();
        
        // Calculate occupancy rate (simplified)
        $totalProperties = DB::table('addproperties')
            ->count();
        $occupancyRate = $totalProperties > 0 ? round(($activeApplications / $totalProperties) * 100, 0) : 0;
        
        // Get notification count for the admin
        $adminEmail = $request->session()->get('user_email');
        $notificationCount = NotificationHelper::getUnreadCount($userId);
        
        // Mark all new_application notifications as read when visiting the applications page
        NotificationHelper::markTypeAsRead($userId, 'new_application');

        return view('Admin.adapplication', compact('userData', 'applications', 'pendingRequests', 'activeApplications', 'thisMonth', 'occupancyRate', 'notificationCount'));
    }


    /**
     * Get booking details by ID for admin
     */
    public function getBookingDetails(Request $request, $bookingId)
    {
        try {
            // Find the booking with related data
            $booking = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
                ->leftJoin('payments', function($join) {
                    $join->on('applications.application_id', '=', 'payments.application_id');
                }) // Join with payments table to get security deposit and reservation fee
                ->select(
                    'applications.application_id as booking_id',
                    'applications.user_id as client_id',
                    'applications.property_id',
                    'payments.payment_status as payment_status',
                    'payments.gcash_reference_number as payment_reference',
                    'payments.security_deposit as deposit_amount',
                    'payments.payment_id', // Get payment_id from payments table
                    'payments.security_deposit', // Get security deposit from payments table
                    'payments.reservation_fee', // Get reservation fee from payments table
                    'payments.payment_status as payment_payment_status', // Get payment_status from payments table
                    'applications.created_at',
                    'applications.created_at as payment_date',
                    'payments.payment_receipt_path as payment_receipt',
                    'payments.payment_receipt_path', // Get payment receipt from payments table
                    'payments.gcash_reference_number', // Get GCash reference from payments table
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.rental_type as rental_type',
                    'addproperties.price as property_price', // Add property price
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_profile_phone'
                )
                ->where('applications.application_id', $bookingId)
                ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found.'
            ], 404);
        }

        // Format payment receipt path
        if ($booking->payment_receipt) {
            $booking->payment_receipt = $this->formatImagePath($booking->payment_receipt);
        } elseif ($booking->payment_receipt_path) {
            $booking->payment_receipt = $this->formatImagePath($booking->payment_receipt_path);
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
     * Get application details by ID for admin
     */
    public function getApplicationDetails(Request $request, $applicationId)
    {
        try {
            // Find the application with related data
            // Get the most recent payment record for this application
            $applicationQuery = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
                ->leftJoin('payments', function($join) {
                    // Join with payments table to prepare for getting the most recent payment
                    $join->on('applications.application_id', '=', 'payments.application_id');
                })
                ->select(
                    'applications.application_id as booking_id',
                    'applications.user_id as client_id',
                    'applications.property_id',
                    'payments.payment_id', // Get payment_id from payments table
                    'payments.payment_receipt_path', // Get from payments table instead of applications
                    'payments.gcash_reference_number', // Get from payments table instead of applications
                    'payments.security_deposit as deposit_amount', // Alias correctly
                    'payments.reservation_fee', // Get from payments table instead of applications
                    'payments.payment_status', // Get payment_status from payments table
                    'applications.status',
                    'applications.created_at',
                    'applications.created_at as payment_date',
                    'applications.move_in_date',
                    'applications.number_of_occupants', // Use correct field name
                    'applications.contract_duration', // Use correct field name
                    'applications.valid_id_path',
                    'applications.income_document_path',
                    'applications.income_document_type',
                    'applications.message_to_landlord', // Use correct field name
                    'applications.tenant_signature', // Include tenant signature
                    'applications.landlord_signature', // Include landlord signature
                    'applications.signature_type', // Include signature type
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.rental_type as rental_type',
                    'addproperties.price as total_amount', // Add property price and alias correctly
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_profile_phone'
                )
                ->where('applications.application_id', $applicationId);

            // Get the most recent payment record, or just the application if no payments
            $application = $applicationQuery->orderBy('payments.payment_id', 'DESC')->first();
            
            // If still no application, try without ordering
            if (!$application) {
                $application = $applicationQuery->first();
            }

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }

            // Format image paths safely
            try {
                if ($application->valid_id_path) {
                    $application->valid_id_path = $this->formatImagePath($application->valid_id_path);
                }
                
                if ($application->income_document_path) {
                    $application->income_document_path = $this->formatImagePath($application->income_document_path);
                }
                
                if (!empty($application->payment_receipt_path)) {
                    $application->payment_receipt_path = $this->formatImagePath($application->payment_receipt_path);
                }
            } catch (\Exception $e) {
                // Log the error but don't fail the whole request
                \Illuminate\Support\Facades\Log::warning('Error formatting image paths in getApplicationDetails: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'booking' => $application  // Using 'booking' key for backward compatibility with frontend
            ]);

        } catch (\Exception $e) {
            // Log the actual error for debugging
            \Illuminate\Support\Facades\Log::error('Error in getApplicationDetails: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching application details: ' . $e->getMessage()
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
                'status' => 'required|string|in:pending,reserved,active,confirmed,cancelled,rejected,completed,Pending payment,Active Tenant'
            ]);

            // Find the application using Eloquent model
            $application = Application::find($bookingId);

            if (!$application) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Application not found.'
                ], 404);
            }

            // Update the application status
            $application->status = $request->status;
            $application->save();

            return response()->json([
                'success' => true,
                'message' => 'Application status updated successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating application status.'
            ], 500);
        }
    }

    public function AdRental(Request $request)
    {
        // Get all rentals with related property and client information
        $rentals = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->leftJoin('users as owners', 'addproperties.user_id', '=', 'owners.user_id')
            ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id')
            ->select(
                'applications.application_id as booking_id',
                'applications.user_id as client_id',
                'applications.property_id',
                'payments.payment_status',
                'payments.gcash_reference_number as payment_reference',
                'payments.security_deposit as deposit_amount',
                'applications.move_in_date',
                'applications.contract_duration as duration_months',
                'applications.number_of_occupants',
                'applications.status',
                'applications.created_at',
                'applications.updated_at',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'addproperties.price as total_amount',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'owners.name as owner_name'
            )
            ->whereIn('applications.status', ['Active Tenant', 'confirmed', 'reserved', 'cancelled', 'completed'])
            ->orderBy('applications.created_at', 'desc')
            ->get()
            ->unique('booking_id')
            ->values();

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

    public function AdApplication(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id' => $request->session()->get('user_id'),
            'name' => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role' => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];

        // Get all applications across the platform for admin
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id') // Join with payments table
            ->select(
                'applications.application_id',
                'applications.user_id',
                'applications.property_id',
                    'payments.payment_id', // Get payment_id from payments table
                    'payments.payment_receipt_path', // Get from payments table instead of applications
                'payments.gcash_reference_number', // Get from payments table instead of applications
                'applications.status',
                'applications.created_at',
                'payments.reservation_fee', // Get from payments table instead of applications                'applications.move_in_date',
                'applications.number_of_occupants',
                'applications.contract_duration',
                'addproperties.apartment as property_name',
                'addproperties.price as property_price',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone'
            )
            ->orderBy('applications.created_at', 'asc')
            ->get();

        // Pass data to the view
        return view('admin.adapplication', compact('applications', 'userData'));
    }

    public function AdPayment(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id' => $request->session()->get('user_id'),
            'name' => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role' => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];
        
        // Get applications with GCash payments pending verification
        // These are applications where payment_receipt_path is not null and status indicates payment has been made
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->join('payments', 'applications.application_id', '=', 'payments.application_id') // Join with payments table (INNER JOIN to ensure payment record exists)
            ->select(
                'applications.application_id',
                'applications.user_id',
                'applications.property_id',
                    'payments.payment_id', // Get payment_id from payments table
                    'payments.payment_receipt_path', // Get from payments table instead of applications
                'payments.gcash_reference_number', // Get from payments table instead of applications
                'applications.status',
                'applications.created_at',
                'payments.security_deposit', // Get security_deposit from payments table
                'payments.reservation_fee', // Get reservation_fee from payments table
                'payments.payment_status', // Add payment_status from payments table
                'addproperties.apartment as property_name',
                'addproperties.price as property_price',
                'addproperties.rental_type',
                'clients.name as client_name',
                'clients.email as client_email'
            )
            ->whereNotNull('payments.payment_receipt_path') // Check in payments table instead of applications
            ->whereIn('applications.status', ['Pending payment', 'Active Tenant'])
            ->whereIn('payments.payment_status', ['pending payment', 'landlord confirmation']) // Show payments with 'pending payment' or 'landlord confirmation' status
            ->orderBy('applications.created_at', 'desc')
            ->get();
        
        // Get bookings with GCash payments pending verification (from the booking system)
        // NOTE: The bookings table has been removed, so we're returning an empty collection
        $bookings = collect();
        
        // Get payment history grouped by month
        $paymentHistory = $this->getPaymentHistory();
        
        // Get active rentals for all clients
        $activeRentals = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->leftJoin('users as landlords', 'addproperties.user_id', '=', 'landlords.user_id')
            ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id') // Join with payments table
            ->where('applications.status', 'Active Tenant')
            ->select(
                'applications.application_id as booking_id',
                'applications.move_in_date',
                'applications.contract_duration as duration_months',
                'payments.gcash_reference_number', // Get from payments table instead of applications
                'payments.payment_receipt_path', // Get from payments table instead of applications
                'addproperties.price as total_amount',
                'addproperties.rental_type as rental_type',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'clients.name as client_name',
                'clients.email as client_email',
                'landlords.name as landlord_name'
            )
            ->orderBy('applications.created_at', 'desc')
            ->get();
        
        // Add payment history to each rental for timeline display
        foreach ($activeRentals as $rental) {
            $rental->payment_history = $this->getPaymentHistoryForRental($rental);
        }
        
        return view('admin.payment', compact('userData', 'applications', 'bookings', 'paymentHistory', 'activeRentals'));
    }
    
    /**
     * Get payment history for a specific rental
     */
    private function getPaymentHistoryForRental($rental)
    {
        // Initialize empty collection for monthly payments
        $monthlyPayments = collect();
        
        // Only try to get monthly payments if the table exists
        try {
            // Check if the monthly_payments table exists
            if (DB::getSchemaBuilder()->hasTable('monthly_payments')) {
                // Get payment history from the monthly_payments table
                $monthlyPayments = DB::table('monthly_payments')
                    ->where(function($query) use ($rental) {
                        $query->where('application_id', $rental->booking_id)
                              ->orWhere('booking_id', $rental->booking_id);
                    })
                    ->where('payment_status', 'paid')
                    ->select('payment_month as payment_date')
                    ->get();
            }
        } catch (\Exception $e) {
            // If there's an error, continue with empty collection
            $monthlyPayments = collect();
        }
            
        // Also get payments from applications and bookings tables where payment_status is 'paid'
        // as a fallback for backward compatibility
        
        // For applications (check payments table instead)
        $applicationPayments = DB::table('payments')
            ->where('application_id', $rental->booking_id)
            ->where('payment_status', 'paid')
            ->select('created_at as payment_date')
            ->get();
            
        // For bookings
        // NOTE: The bookings table has been removed, so we're returning an empty collection
        $bookingPayments = collect();
            
        // Combine all payments
        $allPayments = $monthlyPayments->merge($applicationPayments)->merge($bookingPayments);
        
        return $allPayments->toArray();
    }

    /**
     * Get payment history grouped by month
     */
    private function getPaymentHistory()
    {
        // Get paid applications (using actual payment amounts from payments table)
        $paidApplications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->join('payments', 'applications.application_id', '=', 'payments.application_id')
            ->select(
                'applications.application_id as payment_id',
                'payments.created_at as payment_date',
                DB::raw("(COALESCE(payments.security_deposit, 0) + COALESCE(payments.reservation_fee, 0) + COALESCE(addproperties.price, 0)) as amount"),
                'addproperties.apartment as property_name',
                'clients.name as client_name',
                DB::raw("'application' as payment_type"),
                'payments.payment_status as payment_status'
            )
            ->where('payments.payment_status', 'paid')
            ->orderBy('payments.created_at', 'desc')
            ->get();
        
        // Get paid bookings
        // NOTE: The bookings table has been removed, so we're returning an empty collection
        $paidBookings = collect();
        
        // Get applications with payment receipts that might have been processed
        // but not properly marked as 'paid' (checking payments table)
        $receiptApplications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->join('payments', 'applications.application_id', '=', 'payments.application_id')
            ->select(
                'applications.application_id as payment_id',
                'payments.created_at as payment_date',
                DB::raw("(COALESCE(payments.security_deposit, 0) + COALESCE(payments.reservation_fee, 0) + COALESCE(addproperties.price, 0)) as amount"),
                'addproperties.apartment as property_name',
                'clients.name as client_name',
                DB::raw("'application' as payment_type"),
                'payments.payment_status as payment_status'
            )
            ->whereNotNull('payments.payment_receipt_path')
            ->where('payments.payment_status', '!=', 'paid')
            ->orderBy('payments.created_at', 'desc')
            ->get();
        
        // Get bookings with payment receipts that might have been processed
        // but not properly marked as 'paid' (for backward compatibility)
        // NOTE: The bookings table has been removed, so we're returning an empty collection
        $receiptBookings = collect();
        
        // Combine all payments
        $allPayments = $paidApplications->merge($paidBookings)->merge($receiptApplications)->merge($receiptBookings)->sortByDesc('payment_date');
        
        // Group payments by month
        $groupedPayments = [];
        foreach ($allPayments as $payment) {
            $monthYear = date('F Y', strtotime($payment->payment_date));
            if (!isset($groupedPayments[$monthYear])) {
                $groupedPayments[$monthYear] = [
                    'month' => $monthYear,
                    'payments' => [],
                    'total_amount' => 0
                ];
            }
            $groupedPayments[$monthYear]['payments'][] = $payment;
            $groupedPayments[$monthYear]['total_amount'] += $payment->amount;
        }
        
        // Convert to indexed array and sort by date (newest first)
        $result = array_values($groupedPayments);
        usort($result, function($a, $b) {
            return strtotime($b['month']) <=> strtotime($a['month']);
        });
        
        return $result;
    }
    
    public function AdUsers(Request $request)
    {
        // Get all users except admins
        $users = DB::table('users')
            ->select('user_id', 'name', 'email', 'contact_number', 'role', 'profile_picture', 'status', 'created_at', 'updated_at')
            ->where('role', '!=', 'admin')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Format profile picture paths for proper display
        foreach ($users as $user) {
            $user->profile_picture = $this->formatImagePath($user->profile_picture);
        }
        
        // Get pending user count
        $adminPendingUserCount = DB::table('users')
            ->where('status', 'pending')
            ->count();

        return view('admin.users', compact('users', 'adminPendingUserCount'));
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
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Check if request contains file upload (for GCash QR code)
            if ($request->hasFile('gcash_qr_code')) {
                // Handle GCash QR code upload
                $validatedData = $request->validate([
                    'gcash_qr_code' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120', // 5MB max
                    'gcash_name' => 'nullable|string|max:255',
                    'gcash_number' => 'nullable|string|max:20',
                ]);
                
                // Fetch user data
                $user = DB::table('users')->where('user_id', $userId)->first();
                
                if (!$user) {
                    return response()->json(['success' => false, 'message' => 'User not found.']);
                }
                
                try {
                    // Handle GCash QR code upload
                    $qrCode = $request->file('gcash_qr_code');
                    
                    // Generate unique filename
                    $filename = 'gcash_qr_' . $userId . '_' . time() . '.' . $qrCode->getClientOriginalExtension();
                    
                    // Store QR code in admin_qr_code directory
                    $qrCode->move(storage_path('app/public/admin_qr_code'), $filename);
                    
                    // Delete old QR code if it exists
                    if (!empty($user->gcash_qr_code) && file_exists(storage_path('app/public/admin_qr_code/' . $user->gcash_qr_code))) {
                        unlink(storage_path('app/public/admin_qr_code/' . $user->gcash_qr_code));
                    }
                    
                    // Prepare update data
                    $updateData = [
                        'updated_at' => now(),
                    ];
                    
                    // Add GCash fields if provided
                    if (isset($validatedData['gcash_name'])) {
                        $updateData['gcash_name'] = $validatedData['gcash_name'];
                    }
                    
                    if (isset($validatedData['gcash_number'])) {
                        $updateData['gcash_number'] = $validatedData['gcash_number'];
                    }
                    
                    // Add QR code path (just the filename, not the full path)
                    $updateData['gcash_qr_code'] = $filename;
                    
                    // Update user data in database
                    DB::table('users')
                        ->where('user_id', $userId)
                        ->update($updateData);
                    
                    return response()->json([
                        'success' => true, 
                        'message' => 'GCash details updated successfully.',
                        'user' => [
                            'gcash_qr_code' => $filename,  // Return just the filename
                            'gcash_name' => $updateData['gcash_name'] ?? null,
                            'gcash_number' => $updateData['gcash_number'] ?? null,
                        ]
                    ]);
                } catch (\Exception $e) {
                    return response()->json(['success' => false, 'message' => 'Failed to upload GCash QR code: ' . $e->getMessage()]);
                }
            } else {
                // Handle regular profile update or GCash details without file upload
                $validatedData = $request->validate([
                    'name' => 'sometimes|required|string|max:255',
                    'email' => 'sometimes|required|email|unique:users,email,' . $userId . ',user_id',
                    'contact_number' => 'sometimes|required|string|max:20',
                    'gcash_name' => 'nullable|string|max:255',
                    'gcash_number' => 'nullable|string|max:20',
                ]);
                
                // Prepare update data
                $updateData = [
                    'updated_at' => now(),
                ];
                
                // Add fields that are present in the request
                if (isset($validatedData['name'])) {
                    $updateData['name'] = $validatedData['name'];
                }
                
                if (isset($validatedData['email'])) {
                    $updateData['email'] = $validatedData['email'];
                }
                
                if (isset($validatedData['contact_number'])) {
                    $updateData['contact_number'] = $validatedData['contact_number'];
                }
                
                if (isset($validatedData['gcash_name'])) {
                    $updateData['gcash_name'] = $validatedData['gcash_name'];
                }
                
                if (isset($validatedData['gcash_number'])) {
                    $updateData['gcash_number'] = $validatedData['gcash_number'];
                }
                
                // Update user data
                DB::table('users')
                    ->where('user_id', $userId)
                    ->update($updateData);
                
                // Update session data for name and email if they were updated
                if (isset($validatedData['name'])) {
                    $request->session()->put('user_name', $validatedData['name']);
                }
                
                if (isset($validatedData['email'])) {
                    $request->session()->put('user_email', $validatedData['email']);
                }
                
                return response()->json(['success' => true, 'message' => 'Profile updated successfully.']);
            }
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
        
        // Get all applications with related property, client, and payment information
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->leftJoin('users as owners', 'addproperties.user_id', '=', 'owners.user_id')
            ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id')
            ->select(
                'applications.*',
                'payments.payment_status',
                DB::raw("(COALESCE(payments.security_deposit, 0) + COALESCE(payments.reservation_fee, 0) + COALESCE(addproperties.price, 0)) as total_amount"),
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'owners.name as owner_name'
            )
            ->orderBy('applications.created_at', 'desc')
            ->get();
        
        // Calculate statistics
        $totalProperties = $properties->count();
        $totalApplications = $applications->count();
        
        // Get active rentals (applications with active, confirmed, or reserved status)
        $activeRentals = $applications->whereIn('status', ['active', 'confirmed', 'reserved'])->count();
        
        // Calculate total revenue from paid applications
        $totalRevenue = $applications->where('payment_status', 'paid')->sum('total_amount');
        
        // Get monthly revenue data for the last 6 months
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            // Filter applications collection by month and year, then sum total_amount for paid applications
            $revenue = $applications
                ->filter(function ($application) use ($month) {
                    return $application->payment_status === 'paid' && 
                           date('n', strtotime($application->created_at)) == $month->month && 
                           date('Y', strtotime($application->created_at)) == $month->year;
                })
                ->sum('total_amount');
                
            $monthlyRevenue[] = [
                'month' => $month->format('M Y'),
                'revenue' => $revenue
            ];
        }
        
        // Get application status distribution
        $statusDistribution = [
            'pending' => $applications->where('status', 'pending')->count(),
            'reserved' => $applications->where('status', 'reserved')->count(),
            'confirmed' => $applications->where('status', 'confirmed')->count(),
            'active' => $applications->where('status', 'active')->count(),
            'completed' => $applications->where('status', 'completed')->count(),
            'cancelled' => $applications->where('status', 'cancelled')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];
        
        // Get top properties by revenue
        $topProperties = [];
        foreach ($properties as $property) {
            // Check if property has the required fields
            if (!isset($property->property_id) || !isset($property->apartment)) {
                continue;
            }
            
            $propertyRevenue = $applications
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
            $totalApplicationsForProperty = $applications->where('property_id', $property->property_id)->count();
            $activeApplicationsForProperty = $applications->where('property_id', $property->property_id)->whereIn('status', ['active', 'confirmed', 'reserved'])->count();
            
            $occupancyRate = $totalApplicationsForProperty > 0 ? ($activeApplicationsForProperty / $totalApplicationsForProperty) * 100 : 0;
            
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
            'applications', 
            'totalProperties', 
            'totalApplications', 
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
            ->update(['status' => $newStatus, 'updated_at' => now()]);
            
        // If property is approved and set to available, send notification to owner
        if ($newStatus === 'available') {
            // Get the property owner
            $owner = DB::table('users')->where('user_id', $property->user_id)->first();
            
            if ($owner) {
                // Create notification for property owner
                \App\Helpers\NotificationHelper::create(
                    $owner->user_id,
                    'property_approved',
                    'Property Approved! 🎉',
                    "Your property '{$property->apartment}' has been approved and is now available for rent.",
                    [
                        'property_id' => $property->property_id,
                        'property_name' => $property->apartment,
                        'status' => $newStatus
                    ]
                );
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Property status updated to {$newStatus}.",
            'status'  => $newStatus
        ]);
    }

    public function approveUser(Request $request, $id)
    {
        try {
            // Find the user
            $user = DB::table('users')->where('user_id', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            // Update user status to approved
            DB::table('users')
                ->where('user_id', $id)
                ->update(['status' => 'approved', 'updated_at' => now()]);
            return response()->json([
                'success' => true,
                'message' => 'User approved successfully.',
                'status' => 'approved'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while approving the user.'
            ], 500);
        }
    }

    public function rejectUser(Request $request, $id)
    {
        try {
            // Find the user
            $user = DB::table('users')->where('user_id', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            // Update user status to rejected
            DB::table('users')
                ->where('user_id', $id)
                ->update(['status' => 'rejected', 'updated_at' => now()]);
            return response()->json([
                'success' => true,
                'message' => 'User rejected successfully.',
                'status' => 'rejected'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while rejecting the user.'
            ], 500);
        }
    }

    /**
     * Update application status by ID for admin
     */
    public function updateApplicationStatus(Request $request, $applicationId)
    {
        try {
            // Log the incoming request data for debugging
            \Illuminate\Support\Facades\Log::info('Update application status request data: ', $request->all());
            
            // Handle JSON request data
            if ($request->isJson()) {
                $requestData = $request->json()->all();
                // Merge JSON data into request so we can validate it
                $request->merge($requestData);
            }
            
            // Validate the request
            $rules = [
                'status' => 'required|string|in:pending,approved,returned'
            ];
            
            // Add return_notes validation if status is returned
            if ($request->input('status') === 'returned') {
                $rules['return_notes'] = 'required|string|max:1000';
            }
            
            $request->validate($rules);

            // Find the application
            $application = DB::table('applications')
                ->where('application_id', $applicationId)
                ->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }

            // Map short code status to full text values for database storage
            $statusMap = [
                'pending' => 'Pending for Admin Review',
                'approved' => 'For Landlord Review',
                'returned' => 'Returned � Incomplete Requirements'
            ];
            $statusValue = $statusMap[$request->input('status')] ?? $request->input('status');

            // Update the application status and return notes if provided
            $updateData = [
                'status' => $statusValue,
                'updated_at' => now()
            ];
            
            // Add return notes if status is returned
            if ($request->input('status') === 'returned' && $request->has('return_notes')) {
                $updateData['return_notes'] = $request->input('return_notes');
            }
            
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update($updateData);

            // Map database value to display text (should be the same since we're storing full text now)
            $displayTextMap = [
                'Pending for Admin Review' => 'Pending for Admin Review',
                'For Landlord Review' => 'For Landlord Review',
                'Returned � Incomplete Requirements' => 'Returned � Incomplete Requirements'
            ];
            $statusDisplayText = $displayTextMap[$statusValue] ?? $statusValue;
            
            return response()->json([
                'success' => true,
                'message' => 'Application status updated successfully.',
                'status' => $statusValue,
                'status_text' => $statusDisplayText
            ]);

        } catch (\Exception $e) {
            // Log the detailed error for debugging
            \Illuminate\Support\Facades\Log::error('Application status update error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the application status: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Approve GCash payment for an application
     */
  public function approveApplicationPayment(Request $request, $applicationId)
{
    try {

        // Get application
        $application = DB::table('applications')
            ->where('application_id', $applicationId)
            ->first();

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found.'
            ], 404);
        }

        // Make sure payments exist
        $payments = DB::table('payments')
            ->where('application_id', $applicationId)
            ->get();

        if ($payments->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Payment record not found for this application.'
            ], 404);
        }

        // Always update ALL payments for this application
        DB::table('payments')
            ->where('application_id', $applicationId)
            ->update([
                'payment_status' => 'paid',
                'updated_at' => now()
            ]);

        // Update application status ONLY if NOT Active Tenant
        if ($application->status !== 'Active Tenant') {
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'status' => 'Awaiting Landlord Final Approval',
                    'updated_at' => now()
                ]);
        }

        // Fetch user + property for notification
        $client = DB::table('users')->where('user_id', $application->user_id)->first();
        $property = DB::table('addproperties')->where('property_id', $application->property_id)->first();

        if ($client && $property) {
            \App\Helpers\NotificationHelper::create(
                $client->user_id,
                'application_payment_verified',
                'Payment Verified! ??',
                "Your GCash payment for application #{$applicationId} has been verified. The landlord will now review your application for final approval.",
                [
                    'application_id' => $applicationId,
                    'property_name' => $property->apartment
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment approved successfully! The application is now awaiting landlord final approval.'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Failed to approve payment: ' . $e->getMessage()
        ], 500);

    }
}
    
    
    /**
     * Approve GCash payment for a booking
     */
    public function approveBookingPayment(Request $request, $bookingId)
    {
        try {
            // Get the booking
            $booking = DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->first();
                
            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }
            
            // Check if it's a GCash payment pending verification
            if ($booking->payment_method !== 'gcash' || $booking->payment_status !== 'pending_verification') {
                return response()->json([
                    'success' => false,
                    'message' => 'This booking does not have a pending GCash payment.'
                ], 400);
            }
            
            // Update the booking payment status to paid
            DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->update([
                    'payment_status' => 'paid',
                    'status' => 'reserved',
                    'updated_at' => now()
                ]);
            
            // Get client information for notification
            $client = DB::table('users')->where('user_id', $booking->client_id)->first();
            $property = DB::table('addproperties')->where('property_id', $booking->property_id)->first();
            
            if ($client && $property) {
                // Create notification for client
                \App\Helpers\NotificationHelper::create(
                    $client->user_id,
                    'booking_payment_verified',
                    'Payment Verified! ??',
                    "Your GCash payment for booking #{$bookingId} has been verified. Your apartment is now reserved!",
                    [
                        'booking_id' => $bookingId,
                        'property_name' => $property->apartment
                    ]
                );
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Payment approved successfully! The client has been notified.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve payment: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Reject GCash payment for an application
     */
    public function rejectApplicationPayment(Request $request, $applicationId)
    {
        try {
            // Get the application
            $application = DB::table('applications')
                ->where('application_id', $applicationId)
                ->first();
                
            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }
            
            // Get the payment record for this application
            $payment = DB::table('payments')
                ->where('application_id', $applicationId)
                ->first();
                
            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment record not found for this application.'
                ], 404);
            }
            
            // Check if it has a payment receipt and is in the correct status
            // Allow rejection only if status is 'pending payment' or 'landlord confirmation'
            if (!$payment->payment_receipt_path || !in_array($payment->payment_status, ['pending payment', 'landlord confirmation'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This application does not have a pending payment.'
                ], 400);
            }
            
            // Delete the corresponding record from admin_remittance table if it exists
            DB::table('admin_remittance')
                ->where('payment_id', $applicationId)
                ->where('payment_type', 'application')
                ->delete();
            
            // Update the payment record status to pending payment
            DB::table('payments')
                ->where('payment_id', $payment->payment_id)
                ->update([
                    'payment_status' => 'pending payment',
                    'updated_at' => now()
                ]);
            
            // Update the application status to indicate payment is pending
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'status' => 'Pending payment',
                    'updated_at' => now()
                ]);
            
            // Get client information for notification
            $client = DB::table('users')->where('user_id', $application->user_id)->first();
            $property = DB::table('addproperties')->where('property_id', $application->property_id)->first();
            
            if ($client && $property) {
                // Create notification for client
                \App\Helpers\NotificationHelper::create(
                    $client->user_id,
                    'application_payment_rejected',
                    'Payment Rejected',
                    "Your GCash payment for application #{$applicationId} has been rejected. Please contact support for more information.",
                    [
                        'application_id' => $applicationId,
                        'property_name' => $property->apartment
                    ]
                );
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Payment rejected successfully! The client has been notified.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject payment: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Reject GCash payment for a booking
     */
    public function rejectBookingPayment(Request $request, $bookingId)
    {
        try {
            // Get the booking
            $booking = DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->first();
                
            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }
            
            // Get the payment record for this booking
            $payment = DB::table('payments')
                ->where('booking_id', $bookingId)
                ->first();
                
            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment record not found for this booking.'
                ], 404);
            }
            
            // Check if it has a payment receipt and is in the correct status
            // Allow rejection only if status is 'pending payment' or 'landlord confirmation'
            if (!$payment->payment_receipt_path || !in_array($payment->payment_status, ['pending payment', 'landlord confirmation'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This booking does not have a pending payment.'
                ], 400);
            }
            
            // Delete the corresponding record from admin_remittance table if it exists
            DB::table('admin_remittance')
                ->where('payment_id', $bookingId)
                ->where('payment_type', 'booking')
                ->delete();
            
            // Update the payment record status to pending payment
            DB::table('payments')
                ->where('payment_id', $payment->payment_id)
                ->update([
                    'payment_status' => 'pending payment',
                    'updated_at' => now()
                ]);

            // Update the booking payment status to pending payment
            DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->update([
                    'payment_status' => 'pending payment',
                    'updated_at' => now()
                ]);

            // Update the booking status to indicate payment is pending
            DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->update([
                    'status' => 'Pending payment',
                    'updated_at' => now()
                ]);

            // Get client information for notification

            // Get client information for notification
            $client = DB::table('users')->where('user_id', $booking->client_id)->first();
            $property = DB::table('addproperties')->where('property_id', $booking->property_id)->first();

            if ($client && $property) {
                // Create notification for client
                \App\Helpers\NotificationHelper::create(
                    $client->user_id,
                    'booking_payment_rejected',
                    'Payment Rejected',
                    "Your GCash payment for booking #{$bookingId} has been rejected. Please contact support for more information.",
                    [
                        'booking_id' => $bookingId,
                        'property_name' => $property->apartment
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment rejected successfully! The client has been notified.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject payment: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Reject GCash payment for a booking
     *
     * @param Request $request
     * @param $bookingId
     * @return JsonResponse
     */
    public function rejectGcashPayment(Request $request, $bookingId)
    {
        try {
            $booking = DB::table('bookings')->where('booking_id', $bookingId)->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }

            if (!in_array($booking->payment_status, ['Pending Payment', 'Landlord Confirmation'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This booking does not have a pending GCash payment.'
                ], 400);
            }

            // Delete the corresponding record from admin_remittance table if it exists
            DB::table('admin_remittance')
                ->where('payment_id', $bookingId)
                ->where('payment_type', 'booking')
                ->delete();
            
            // Update the booking payment status to pending payment
            DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->update([
                    'payment_status' => 'pending payment',
                    'updated_at' => now()
                ]);

            // Update the booking status to indicate payment is pending
            DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->update([
                    'status' => 'Pending payment',
                    'updated_at' => now()
                ]);

            // Get client information for notification
            $client = DB::table('users')->where('user_id', $booking->client_id)->first();
            $property = DB::table('addproperties')->where('property_id', $booking->property_id)->first();

            if ($client && $property) {
                // Create notification for client
                \App\Helpers\NotificationHelper::create(
                    $client->user_id,
                    'booking_payment_rejected',
                    'Payment Rejected',
                    "Your GCash payment for booking #{$bookingId} has been rejected. Please contact support for more information.",
                    [
                        'booking_id' => $bookingId,
                        'property_name' => $property->apartment
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment rejected successfully! The client has been notified.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject payment: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get landlord GCash details for a specific payment
     *
     * @param Request $request
     * @param int $paymentId
     * @param string $type
     * @return JsonResponse
     */
    public function getLandlordGcashDetails(Request $request, $paymentId, $type)
    {
        try {
            // Initialize variables
            $landlordId = null;
            $propertyId = null;
            
            // Get landlord details based on payment type
            if ($type === "application") {
                // For application payments, get the application and associated property
                $application = DB::table('applications')
                    ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                    ->where('applications.application_id', $paymentId)
                    ->select('applications.*', 'addproperties.user_id as landlord_id', 'addproperties.property_id')
                    ->first();
                
                if (!$application) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Application not found.'
                    ], 404);
                }
                
                $landlordId = $application->landlord_id;
                $propertyId = $application->property_id;
            } else if ($type === "booking") {
                // For booking payments, get the booking and associated property
                $booking = DB::table('bookings')
                    ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                    ->where('bookings.booking_id', $paymentId)
                    ->select('bookings.*', 'addproperties.user_id as landlord_id', 'addproperties.property_id')
                    ->first();
                
                if (!$booking) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Booking not found.'
                    ], 404);
                }
                
                $landlordId = $booking->landlord_id;
                $propertyId = $booking->property_id;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment type.'
                ], 400);
            }
            
            // Get landlord details
            $landlord = DB::table('users')
                ->where('user_id', $landlordId)
                ->first();
            
            if (!$landlord) {
                return response()->json([
                    'success' => false,
                    'message' => 'Landlord not found.'
                ], 404);
            }
            
            // Format the response with landlord GCash details
            $responseData = [
                'success' => true,
                'gcash_name' => $landlord->gcash_name ?? null,
                'gcash_number' => $landlord->gcash_number ?? null,
                'gcash_qr_code' => $landlord->gcash_qr_code ? $this->formatImagePath($landlord->gcash_qr_code) : null
            ];
            
            // If no landlord GCash details found, try to get from property
            if (!$responseData['gcash_name'] && !$responseData['gcash_number'] && !$responseData['gcash_qr_code']) {
                $property = DB::table('addproperties')
                    ->where('property_id', $propertyId)
                    ->first();
                
                if ($property) {
                    $responseData['gcash_name'] = $property->gcash_account_name ?? null;
                    $responseData['gcash_number'] = $property->gcash_account_number ?? null;
                    $responseData['gcash_qr_code'] = $property->gcash_qr_code ? $this->formatImagePath($property->gcash_qr_code) : null;
                }
            }
            
            return response()->json($responseData);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch landlord GCash details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fetch admin remittance details by payment ID and type
     *
     * @param string $type
     * @param int $paymentId
     * @return JsonResponse
     */
    public function getAdminRemittanceDetails($type, $paymentId)
    {
        try {
            // Validate type parameter
            if (!in_array($type, ['application', 'booking'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment type.'
                ], 400);
            }

            // Fetch remittance details from admin_remittance table
            // Order by created_at descending to get the most recent record
            $remittance = DB::table('admin_remittance')
                ->where('payment_type', $type)
                ->where('payment_id', $paymentId)
                ->orderBy('created_at', 'desc')
                ->first();

            if (!$remittance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Remittance details not found.'
                ], 404);
            }

            // Get the payment status from the payments table
            $paymentStatus = null;
            if ($type === 'application') {
                $payment = DB::table('payments')
                    ->where('application_id', $paymentId)
                    ->first();
                $paymentStatus = $payment ? $payment->payment_status : null;
            } else if ($type === 'booking') {
                $payment = DB::table('payments')
                    ->where('booking_id', $paymentId)
                    ->first();
                $paymentStatus = $payment ? $payment->payment_status : null;
            }

            // Add payment status to the remittance data
            $remittance->payment_status = $paymentStatus;

            // Return the remittance details
            return response()->json([
                'success' => true,
                'remittance' => $remittance
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch remittance details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle remittance and store data in admin_remittance table
     *
     * @param Request $request
     * @param string $type
     * @param int $paymentId
     * @return JsonResponse
     */
    public function handleRemittance(Request $request, $type, $paymentId)
    {
        try {
            // Validate request data
            $request->validate([
                'reference_number' => 'required|string|max:255',
                'receipt' => 'required|file|mimes:jpg,jpeg,png,gif,pdf|max:5120' // 5MB max
            ]);
            
            // Initialize variables
            $landlordId = null;
            $propertyId = null;
            $amount = 0;
            $commission = 0;
            $landlordAmount = 0;
            $paymentRecord = null;
            
            // Get payment details based on type
            if ($type === "application") {
                // For application payments
                $application = DB::table('applications')
                    ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                    ->join('payments', 'applications.application_id', '=', 'payments.application_id')
                    ->where('applications.application_id', $paymentId)
                    ->whereIn('payments.payment_status', ['Pending Payment', 'Landlord Confirmation'])
                    ->select(
                        'applications.*', 
                        'addproperties.user_id as landlord_id', 
                        'addproperties.property_id',
                        'addproperties.price as monthly_rent',
                        'addproperties.rental_type',
                        'payments.payment_id',
                        'payments.security_deposit',
                        'payments.reservation_fee'
                    )
                    ->first();
                
                if (!$application) {
                    // Check if the application exists but has no pending payment
                    $applicationExists = DB::table('applications')
                        ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                        ->join('payments', 'applications.application_id', '=', 'payments.application_id')
                        ->where('applications.application_id', $paymentId)
                        ->exists();
                        
                    if ($applicationExists) {
                        return response()->json([
                            'success' => false,
                            'message' => 'No pending payment found for this application.'
                        ], 400);
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Application not found.'
                        ], 404);
                    }
                }
                
                $landlordId = $application->landlord_id;
                $propertyId = $application->property_id;
                
                // Calculate amounts based on rental type
                $rentalType = $application->rental_type ?? '';
                $monthlyRent = ($rentalType === 'Daily rentals') ? ($application->monthly_rent / 30) : $application->monthly_rent;
                
                // Get actual values from payments table
                $securityDeposit = $application->security_deposit ?? 0;
                $reservationFee = $application->reservation_fee ?? 0;
                
                // Calculate total amount (monthly rent + security deposit + reservation fee)
                $amount = $monthlyRent + $securityDeposit + $reservationFee;
                
                // Calculate commission (20% of total amount)
                $commission = $amount * 0.20;
                
                // Calculate landlord amount (total amount - commission)
                $landlordAmount = $amount - $commission;
                
                $paymentRecord = $application;
            } else if ($type === "booking") {
                // For booking payments
                $booking = DB::table('bookings')
                    ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                    ->join('payments', 'bookings.booking_id', '=', 'payments.booking_id')
                    ->where('bookings.booking_id', $paymentId)
                    ->whereIn('payments.payment_status', ['Pending Payment', 'Landlord Confirmation'])
                    ->select(
                        'bookings.*', 
                        'addproperties.user_id as landlord_id', 
                        'addproperties.property_id',
                        'addproperties.price as monthly_rent',
                        'addproperties.rental_type',
                        'payments.payment_id',
                        'payments.security_deposit',
                        'payments.reservation_fee'
                    )
                    ->first();
                
                if (!$booking) {
                    // Check if the booking exists but has no pending payment
                    $bookingExists = DB::table('bookings')
                        ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                        ->join('payments', 'bookings.booking_id', '=', 'payments.booking_id')
                        ->where('bookings.booking_id', $paymentId)
                        ->exists();
                        
                    if ($bookingExists) {
                        return response()->json([
                            'success' => false,
                            'message' => 'No pending payment found for this booking.'
                        ], 400);
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Booking not found.'
                        ], 404);
                    }
                }
                
                $landlordId = $booking->landlord_id;
                $propertyId = $booking->property_id;
                
                // Calculate amounts based on rental type
                $rentalType = $booking->rental_type ?? '';
                $monthlyRent = ($rentalType === 'Daily rentals') ? ($booking->monthly_rent / 30) : $booking->monthly_rent;
                
                // Get actual values from payments table
                $securityDeposit = $booking->security_deposit ?? 0;
                $reservationFee = $booking->reservation_fee ?? 0;
                
                // Calculate total amount (monthly rent + security deposit + reservation fee)
                $amount = $monthlyRent + $securityDeposit + $reservationFee;
                
                // Calculate commission (20% of total amount)
                $commission = $amount * 0.20;
                
                // Calculate landlord amount (total amount - commission)
                $landlordAmount = $amount - $commission;
                
                $paymentRecord = $booking;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment type.'
                ], 400);
            }
            
            // Handle receipt file upload
            $receiptFile = $request->file('receipt');
            $receiptFileName = 'receipt_' . $type . '_' . $paymentId . '_' . time() . '.' . $receiptFile->getClientOriginalExtension();
            // Save to storage/app/public/application/admin_payment_receipt instead of uploads
            $receiptPath = $receiptFile->storeAs('application/admin_payment_receipt', $receiptFileName, 'public');
            $receiptPathString = 'storage/' . $receiptPath;            
            // Generate remittance ID as a simple incremental number
            // Get the maximum existing remittance ID and add 1, or start from 1 if no remittances exist
            $maxRemittanceId = DB::table('admin_remittance')->max('remittance_id');
            $remittanceId = $maxRemittanceId ? $maxRemittanceId + 1 : 1;
            // Convert to string since the database column is defined as string
            $remittanceId = (string) $remittanceId;
            
            // Store data in admin_remittance table
            // Use the application_id or booking_id (which is $paymentId) as the payment_id
            $actualPaymentId = $paymentId;
            
            DB::table('admin_remittance')->insert([
                'remittance_id' => $remittanceId,
                'payment_id' => $actualPaymentId,
                'payment_type' => $type,
                'amount' => $amount,
                'commission' => $commission,
                'gcash_reference_number' => $request->reference_number,
                'receipt_path' => $receiptPathString,
                'remitted_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // Update payment status to 'landlord confirmation' instead of 'paid'
            // And do not update application/booking status as requested
            // Also preserve the original payment_receipt_path - do not overwrite it with admin receipt
            if ($type === "application") {
                DB::table('payments')
                    ->where('application_id', $paymentId)
                    ->whereIn('payment_status', ['pending payment', 'landlord confirmation']) // <-- IMPORTANT
                    ->update([
                        'payment_status' => 'landlord confirmation',
                        'gcash_reference_number' => $request->reference_number,
                        'updated_at' => now()
                    ]);

            } else if ($type === "booking") {
                DB::table('payments')
                    ->where('booking_id', $paymentId)
                    ->whereIn('payment_status', ['pending payment', 'landlord confirmation'])
                    ->update([
                        'payment_status' => 'landlord confirmation',
                        'gcash_reference_number' => $request->reference_number,
                        'updated_at' => now()
                    ]);
            }            
            // Get landlord details for notification
            $landlord = DB::table('users')->where('user_id', $landlordId)->first();
            $property = DB::table('addproperties')->where('property_id', $propertyId)->first();
            
            // Create notification for landlord
            if ($landlord && $property) {
                \App\Helpers\NotificationHelper::create(
                    $landlord->user_id,
                    'payment_remittance_completed',
                    'Payment Submitted for Review!',
                    "A payment of ₱" . number_format($landlordAmount, 2) . " for " . ($type === 'application' ? 'application' : 'booking') . " #{$paymentId} has been submitted. Please review the payment details.",
                    [
                        'payment_id' => $paymentId,
                        'property_name' => $property->apartment,
                        'amount' => $landlordAmount
                    ]
                );
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Payment submitted successfully and remittance recorded!',
                'remittance_id' => $remittanceId
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process payment: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Export contract as PDF for Active Tenants (Admin version)
     */
    public function exportContractAsPdf(Request $request, $applicationId)
    {
        try {
            Log::info('Admin PDF Export Request - Application ID: ' . $applicationId);
            
            // Fetch application details with property and tenant information
            $application = DB::table('applications as a')
                ->join('addproperties as p', 'a.property_id', '=', 'p.property_id')
                ->join('users as u', 'a.user_id', '=', 'u.user_id')
                ->leftJoin('users as owner', 'p.user_id', '=', 'owner.user_id')
                ->select(
                    'a.*',
                    'p.apartment as property_name',
                    'p.location as property_location',
                    'p.price as monthly_rent',
                    'u.name as tenant_name',
                    'u.email as tenant_email',
                    'u.contact_number as tenant_contact',
                    'owner.name as owner_name',
                    'owner.email as owner_email',
                    'owner.contact_number as owner_contact',
                    'owner.gcash_name as owner_gcash_name',
                    'owner.gcash_number as owner_gcash_number'
                )
                ->where('a.application_id', $applicationId)
                // Allow export for applications that have been accepted or are active tenants
                ->whereIn('a.status', ['Contract Accepted', 'Active Tenant', 'approved'])
                ->first();
            
            Log::info('Application data retrieved: ' . json_encode($application));
            
            if (!$application) {
                Log::warning('PDF Export failed - Application not found or not authorized for Application ID: ' . $applicationId);
                return response()->json(['success' => false, 'message' => 'Application not found or not authorized'], 404);
            }
            
            // Format the data for the PDF
            $contractData = [
                'application' => $application,
                'formatted_move_in_date' => $application->move_in_date ? date('F j, Y', strtotime($application->move_in_date)) : 'N/A',
                'formatted_monthly_rent' => $application->monthly_rent ? '₱' . number_format($application->monthly_rent, 2) : '₱0.00',
                'security_deposit' => $application->monthly_rent ? '₱' . number_format($application->monthly_rent, 2) : '₱0.00',
                'reservation_fee' => $application->monthly_rent ? '₱' . number_format($application->monthly_rent * 0.15, 2) : '₱0.00',
                'total_amount' => $application->monthly_rent ? '₱' . number_format(($application->monthly_rent * 2) + ($application->monthly_rent * 0.15), 2) : '₱0.00'
            ];
            
            Log::info('Contract data formatted: ' . json_encode($contractData));
            
            // Generate PDF
            Log::info('Generating PDF for application ID: ' . $applicationId);
            $pdf = Pdf::loadView('client.contract_pdf', $contractData)
                     ->setPaper('a4');
            
            Log::info('PDF generated successfully for application ID: ' . $applicationId);
            
            // Return PDF as download
            return $pdf->download("rental-contract-{$applicationId}.pdf");
            
        } catch (\Exception $e) {
            Log::error('PDF Export Error: ' . $e->getMessage());
            Log::error('PDF Export Error Trace: ' . $e->getTraceAsString());
            // Return a JSON response that can be handled by the JavaScript
            return response()->json(['success' => false, 'message' => 'Error generating PDF: ' . $e->getMessage()], 500);
        }
    }
    

    
}


