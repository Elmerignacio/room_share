<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;

class ClientController extends Controller
{
    private function formatImagePath($path)
    {
        if (!$path) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        
        // Handle application document paths specifically
        if (strpos($path, 'application/valid_ids/') === 0 || 
            strpos($path, 'application/income_documents/') === 0) {
            return '/storage/' . $path;
        }
        
        // If it starts with 'images/', it's in the public/images directory
        if (strpos($path, 'images/') === 0) {
            return '/' . $path;
        }
        
        // If it starts with 'storage/app/public/images/', format it correctly
        if (strpos($path, 'storage/app/public/images/') === 0) {
            return '/storage/' . substr($path, 19); // Remove 'storage/app/public/' prefix
        }
        
        // If it starts with 'storage/images/', format it correctly
        if (strpos($path, 'storage/images/') === 0) {
            return '/storage/' . substr($path, 8); // Remove 'storage/' prefix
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
            strpos($path, 'storage/application/payment_receipt/') !== false ||
            strpos($path, 'contract_signature/landlord_signature/') !== false ||
            strpos($path, 'admin_qr_code/') !== false) {
            // For payment receipts, return as-is since they're already in the correct public path
            if (strpos($path, 'storage/application/payment_receipt/') !== false) {
                return '/' . $path;
            }
            // For visit requests, landlord signatures, admin QR codes and other paths, use the storage path
            return '/storage/' . $path;        }
        
        // For other paths, use asset helper
        return asset($path);
    }
    public function ClientBooking(Request $request)
    {
        // Get property ID from query parameter
        $propertyId = $request->query('property_id');
        
        // If no property ID, redirect to finding apartment page
        if (!$propertyId) {
            return redirect()->route('client.findingapartment');
        }
        
        // Fetch property details
        $property = DB::table('addproperties')
            ->where('property_id', $propertyId)
            ->where('status', 'available')
            ->first();
            
        // If property not found or not available, redirect to finding apartment page
        if (!$property) {
            return redirect()->route('client.findingapartment');
        }
        
        // Initialize property avatar and email
        $property->avatar = null;
        $property->email = null;
        $property->images = $property->images ? json_decode($property->images, true) : [];

        // Ensure images is always an array
        if (!is_array($property->images)) {
            $property->images = [];
        }
        
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Initialize user as null (no user logged in)
        $user = null;
        
        // If user is logged in, fetch user data
        if ($userId) {
            // Initialize user data with session data
            $user = [
                'id'    => $request->session()->get('user_id'),
                'name'  => $request->session()->get('user_name'),
                'email' => $request->session()->get('user_email'),
                'role'  => $request->session()->get('user_role'),
                'avatar' => $request->session()->get('user_avatar'),
            ];
            
            // Fetch additional data from database including contact_number
            $userData = DB::table('users')->where('user_id', $userId)->first();
            if ($userData) {
                $user['contact_number'] = $userData->contact_number;
            }
        }
        
        // Fetch owner details from users table
        $ownerUser = DB::table('users')
            ->where('user_id', $property->user_id)
            ->where('role', 'landlord')
            ->first();
            
        // If owner found in users table, add their information to the property object
        if ($ownerUser) {
            $property->owner_name = $ownerUser->name ?? 'Unknown Owner';
            $property->contact_number = $ownerUser->contact_number ?? null;
            $property->email = $ownerUser->email ?? null;
            // Convert avatar path to full URL if it exists
            if ($ownerUser->profile_picture) {
                // Check if the profile picture is already a full URL
                if (filter_var($ownerUser->profile_picture, FILTER_VALIDATE_URL)) {
                    $property->avatar = $ownerUser->profile_picture;
                } else {
                    // For landlord profile pictures, use the correct path
                    if (strpos($ownerUser->profile_picture, 'landlord_details/profile_pictures/') === 0) {
                        $property->avatar = asset('storage/landlord_details/profile_pictures/' . basename($ownerUser->profile_picture));
                    } else {
                        $property->avatar = asset($ownerUser->profile_picture);
                    }
                }
            } else {
                $property->avatar = null;
            }
        } else {
            $property->owner_name = 'Unknown Owner';
        }
        
        return view('client.booking', compact('property', 'user'));
    }

    public function ClientFindingApartment(Request $request)
    {
        // Get filter parameters from request
        $location = $request->input('location');
        $rentalType = $request->input('rental_type');
        $propertyType = $request->input('property_type');
        $minBedrooms = $request->input('min_bedrooms');
        $maxBedrooms = $request->input('max_bedrooms');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $sort = $request->input('sort');
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        // Build the query for properties
        $query = DB::table('addproperties')
            ->where('status', 'available');

        // Apply location filter
        if ($location && $location !== 'ALL PART OF GINGOOG CITY') {
            $query->where('location', $location);
        }

        // Apply rental type filter
        if ($rentalType && $rentalType !== 'ALL RENTAL TYPE') {
            $query->where('rental_type', $rentalType);
        }

        // Apply property type filter
        if ($propertyType) {
            $query->where('property_type', $propertyType);
        }

        // Apply bedroom filters
        if ($minBedrooms !== null) {
            $query->where('bedroom', '>=', $minBedrooms);
        }
        if ($maxBedrooms !== null) {
            $query->where('bedroom', '<=', $maxBedrooms);
        }

        // Apply price filters
        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        // Apply sorting
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'distance' && $latitude && $longitude) {
            // For distance sorting, we'll need to calculate distance in the query
            // This is a simplified approach - in production you might want to use a more sophisticated solution
            $query->orderBy('created_at', 'desc'); // fallback to default sorting
        } else {
            // Default sort by created_at (most recent first)
            $query->orderBy('created_at', 'desc');
        }

        // Get properties
        $properties = $query->get();

        // Calculate distances if latitude and longitude are provided
        if ($latitude && $longitude) {
            foreach ($properties as $property) {
                $property->distance = $this->calculateDistance(
                    $latitude, $longitude, 
                    $property->latitude, $property->longitude
                );
            }

            // Sort by distance if requested
            if ($sort === 'distance') {
                $properties = $properties->sortBy('distance')->values();
            }
        }

        // Get unique locations for the filter dropdown
        $locations = DB::table('addproperties')
            ->where('status', 'available')
            ->distinct()
            ->pluck('location')
            ->toArray();

        // Get unique rental types for the filter dropdown
        $rentalTypes = DB::table('addproperties')
            ->where('status', 'available')
            ->distinct()
            ->pluck('rental_type')
            ->toArray();

        // Get unique property types for the filter dropdown
        $propertyTypes = DB::table('addproperties')
            ->where('status', 'available')
            ->distinct()
            ->pluck('property_type')
            ->toArray();

        return view('client.findingapartment', compact(
            'properties', 'locations', 'rentalTypes', 'propertyTypes'
        ));
    }

    public function ClientLandingPage(Request $request)
    {
        // Get filter parameters from request
        $location = $request->input('location');
        $rentalType = $request->input('rental_type');

        // Build the query for properties
        $query = DB::table('addproperties')
            ->where('status', 'available');

        // Apply location filter
        if ($location && $location !== 'ALL PART OF GINGOOG CITY') {
            $query->where('location', $location);
        }

        // Apply rental type filter
        if ($rentalType && $rentalType !== 'ALL RENTAL TYPE') {
            $query->where('rental_type', $rentalType);
        }

        // Get properties (limit to 6 for landing page)
        $properties = $query->limit(6)->get();

        // Get unique locations for the filter dropdown
        $locations = DB::table('addproperties')
            ->where('status', 'available')
            ->distinct()
            ->pluck('location')
            ->toArray();

        // Get unique rental types for the filter dropdown
        $rentalTypes = DB::table('addproperties')
            ->where('status', 'available')
            ->distinct()
            ->pluck('rental_type')
            ->toArray();

        // Get user data from session if available
        $userId = $request->session()->get('user_id');
        $user = null;
        
        if ($userId) {
            $user = [
                'id'    => $request->session()->get('user_id'),
                'name'  => $request->session()->get('user_name'),
                'email' => $request->session()->get('user_email'),
                'role'  => $request->session()->get('user_role'),
                'avatar' => $request->session()->get('user_avatar'),
            ];
        }

        return view('client.landingpage', compact(
            'properties', 'locations', 'rentalTypes', 'user'
        ));
    }

    /**
     * Display the client account page
     */
    public function ClientAccount(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Initialize user data with session data
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Fetch additional data from database including contact_number
        $userData = DB::table('users')->where('user_id', $userId)->first();
        if ($userData) {
            $user['contact_number'] = $userData->contact_number;
            // Convert avatar path to full URL if it exists
            $user['avatar'] = $userData->profile_picture ? asset($userData->profile_picture) : null;
        }

        // Fetch completed applications for the user
        $rentalRequests = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->where('applications.user_id', $userId)
            ->where('applications.status', 'completed')
            ->select(
                'addproperties.property_id',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'applications.created_at'
            )
            ->get();

        // Count applications that need attention for notification badge
        $pendingApplicationsCount = DB::table('applications')
            ->where('user_id', $userId)
            ->whereIn('status', [
                'Pending for Admin Review',
                'approved',
                'Approved',
                'Payment Verified',
                'Active Tenant'
            ])
            ->count();

        return view('client.account', compact('user', 'rentalRequests', 'pendingApplicationsCount'));
    }

    /**
     * Display the client applications page
     */
    public function ClientApplications(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Initialize user data with session data
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Fetch additional data from database including contact_number
        $userData = DB::table('users')->where('user_id', $userId)->first();
        if ($userData) {
            $user['contact_number'] = $userData->contact_number;
            // Convert avatar path to full URL if it exists
            $user['avatar'] = $userData->profile_picture ? asset($userData->profile_picture) : null;
        }

        // Fetch applications for the user
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->where('applications.user_id', $userId)
            ->select(
                'applications.application_id',
                'applications.move_in_date',
                'applications.number_of_occupants',
                'applications.contract_duration',
                'applications.status',
                'applications.created_at',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location'
            )
            ->orderBy('applications.created_at', 'desc')
            ->get();

        // Count applications that need attention for notification badge
        $pendingApplicationsCount = DB::table('applications')
            ->where('user_id', $userId)
            ->whereIn('status', [
                'Pending for Admin Review',
                'approved',
                'Approved',
                'Payment Verified',
                'Active Tenant'
            ])
            ->count();

        return view('client.myapplications', compact('user', 'applications', 'pendingApplicationsCount'));
    }

    /**
     * Get application details by ID for client
     */
    public function getApplicationDetails(Request $request, $applicationId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to view this application.'
            ], 401);
        }

        try {
            // Fetch the application for the user
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->leftJoin('users as owners', 'addproperties.user_id', '=', 'owners.user_id')
                ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id') // Join with payments table
                ->where('applications.user_id', $userId)
                ->where('applications.application_id', $applicationId)
                ->select(
                    'applications.*',
                    'payments.payment_receipt_path', // Get from payments table instead of applications
                    'payments.gcash_reference_number', // Get from payments table instead of applications
                    'payments.payment_status', // Get from payments table instead of applications
                    'payments.created_at as payment_date', // Get payment date from payments table
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.price as property_price',
                    'addproperties.price as monthly_rent',
                    'addproperties.rental_type as rental_type',
                    'addproperties.description as property_description',
                    'applications.landlord_signature', // Include landlord signature
                    'owners.gcash_name as owner_gcash_name',
                    'owners.gcash_number as owner_gcash_number'
                )
                ->first();
            // If application not found, return error
            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }
            
            // Check if application status allows viewing contract details
            // Allow viewing for returned applications as well
            $restrictedStatuses = ['rejected', 'Rejected', 'cancelled', 'Cancelled'];
            if (in_array($application->status, $restrictedStatuses)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or contract cannot be viewed.'
                ], 404);
            }

            // Convert relative paths to full URLs
            if ($application->valid_id_path) {
                $application->valid_id_path = asset('storage/' . $application->valid_id_path);
            }
            
            if ($application->income_document_path) {
                $application->income_document_path = asset('storage/' . $application->income_document_path);
            }            
            if ($application->payment_receipt_path) {
                $application->payment_receipt_path = asset($application->payment_receipt_path);
            }
            
            // Format landlord signature path
            if ($application->landlord_signature) {
                $application->landlord_signature = $this->formatImagePath($application->landlord_signature);
            }
            
            // Get admin user's GCash QR code (role = 'admin')
            $adminUser = DB::table('users')
                ->where('role', 'admin')
                ->select('gcash_qr_code', 'gcash_name', 'gcash_number')
                ->first();
            
            // Return just the filename for the admin QR code
            // The frontend will construct the full path as /storage/admin_qr_code/{filename}
            if ($adminUser && $adminUser->gcash_qr_code) {
                $application->gcash_qr_code = $adminUser->gcash_qr_code;
            } else {
                $application->gcash_qr_code = null;
            }
            
            // Add admin GCash details to the response
            if ($adminUser) {
                $application->admin_gcash_name = $adminUser->gcash_name;
                $application->admin_gcash_number = $adminUser->gcash_number;
            } else {
                $application->admin_gcash_name = null;
                $application->admin_gcash_number = null;
            }            
            // Debug: Log the application data
            Log::info('Application data for payment modal', (array) $application);
            
            return response()->json([
                'success' => true,
                'application' => $application
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching application details.'
            ], 500);
        }
    }

    /**
     * Update the application
     */
    public function updateApplication(Request $request, $applicationId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to update this application.'
            ], 401);
        }

        // Custom validation rules
        $rules = [
            'move_in_date' => 'nullable|date',
            'number_of_occupants' => 'nullable|integer|min:1',
            'contract_duration' => 'nullable|integer|min:1|max:60',
            'message_to_landlord' => 'nullable|string|max:500',
            'valid_id' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
            'income_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
        ];

        // Only validate income_document_type if income_document is provided
        if ($request->hasFile('income_document')) {
            $rules['income_document_type'] = 'required|string|in:payslip,coe,bank_statement';
        } else {
            $rules['income_document_type'] = 'nullable|string|in:payslip,coe,bank_statement';
        }

        // Validate the request
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please correct the errors below.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Fetch the application for the user
            $application = DB::table('applications')
                ->where('user_id', $userId)
                ->where('application_id', $applicationId)
                ->first();

            // If application not found, return error
            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }
            
            // Log the current status for debugging
            Log::info('Application update attempt', [
                'application_id' => $applicationId,
                'current_status' => $application->status,
                'user_id' => $userId
            ]);
            
            // Check if application status allows editing
            // Don't allow editing for completed, rejected, or active tenant statuses
            $nonEditableStatuses = ['completed', 'Completed', 'rejected', 'Rejected', 'Active Tenant', 'active tenant'];
            if (in_array($application->status, $nonEditableStatuses)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application with status "' . $application->status . '" cannot be updated.'
                ], 403);
            }

            // Handle file uploads
            $validIdPath = $application->valid_id_path; // Keep existing if not updated
            $incomeDocumentPath = $application->income_document_path; // Keep existing if not updated

            // Upload valid ID if provided to the correct directory
            if ($request->hasFile('valid_id')) {
                // Delete old file if exists
                if ($validIdPath && file_exists(storage_path('app/public/' . $validIdPath))) {
                    unlink(storage_path('app/public/' . $validIdPath));
                }
                
                $validIdFile = $request->file('valid_id');
                $validIdFileName = 'valid_id_' . time() . '_' . $userId . '.' . $validIdFile->getClientOriginalExtension();
                // Store in the correct directory: storage/app/public/application/valid_ids
                $validIdPath = 'application/valid_ids/' . $validIdFileName;
                
                // Ensure upload directory exists
                $uploadPath = storage_path('app/public/application/valid_ids');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $validIdFile->move($uploadPath, $validIdFileName);
            }

            // Upload income document if provided to the correct directory
            if ($request->hasFile('income_document')) {
                // Delete old file if exists
                if ($incomeDocumentPath && file_exists(storage_path('app/public/' . $incomeDocumentPath))) {
                    unlink(storage_path('app/public/' . $incomeDocumentPath));
                }
                
                $incomeDocumentFile = $request->file('income_document');
                $incomeDocumentFileName = 'income_doc_' . time() . '_' . $userId . '.' . $incomeDocumentFile->getClientOriginalExtension();
                // Store in the correct directory: storage/app/public/application/income_documents
                $incomeDocumentPath = 'application/income_documents/' . $incomeDocumentFileName;
                
                // Ensure upload directory exists
                $uploadPath = storage_path('app/public/application/income_documents');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $incomeDocumentFile->move($uploadPath, $incomeDocumentFileName);
            }
            // Use existing values if new ones are not provided
            $moveInDate = $request->move_in_date ?? $application->move_in_date;
            $numberOfOccupants = $request->number_of_occupants ?? $application->number_of_occupants;
            $contractDuration = $request->contract_duration ?? $application->contract_duration;
            
            // Update application record
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'move_in_date' => $moveInDate,
                    'number_of_occupants' => $numberOfOccupants,
                    'contract_duration' => $contractDuration,
                    'message_to_landlord' => $request->message_to_landlord,
                    'valid_id_path' => $validIdPath,
                    'income_document_type' => $request->income_document_type,
                    'income_document_path' => $incomeDocumentPath,
                    'status' => 'Pending for Admin Review',
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Your application has been updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Application update error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine());
            return response()->json([
                'success' => false,
                'message' => 'There was an error updating your application: ' . $e->getMessage() . '. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the client bookings page
     */
    public function ClientBookings(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Initialize user data with session data
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Fetch additional data from database including contact_number
        $userData = DB::table('users')->where('user_id', $userId)->first();
        if ($userData) {
            $user['contact_number'] = $userData->contact_number;
            // Convert avatar path to full URL if it exists
            $user['avatar'] = $userData->profile_picture ? asset($userData->profile_picture) : null;
        }

        // Fetch applications for the user (replacing bookings)
        $bookings = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->where('applications.user_id', $userId)
            ->select(
                'applications.application_id as booking_id',
                'applications.move_in_date',
                'applications.contract_duration as duration_months',
                'addproperties.price as total_amount',
                'applications.status',
                'applications.payment_status',
                'addproperties.rental_type as rental_type',
                'applications.rejection_reason',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location'
            )
            ->orderBy('applications.created_at', 'desc')
            ->get();

        // Count applications that need attention for notification badge
        $pendingApplicationsCount = DB::table('applications')
            ->where('user_id', $userId)
            ->whereIn('status', [
                'Pending for Admin Review',
                'approved',
                'Approved',
                'Payment Verified',
                'Active Tenant'
            ])
            ->count();

        return view('client.mybookings', compact('user', 'bookings', 'pendingApplicationsCount'));
    }

    /**
     * Display the client inquiry page
     */
    public function inquiry(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Initialize user data with session data
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Fetch additional data from database including contact_number
        $userData = DB::table('users')->where('user_id', $userId)->first();
        if ($userData) {
            $user['contact_number'] = $userData->contact_number;
            // Convert avatar path to full URL if it exists
            $user['avatar'] = $userData->profile_picture ? asset($userData->profile_picture) : null;
        }

        // Get property ID from request (for viewing a specific inquiry)
        $selectedPropertyId = $request->query('property_id');
        
        // Initialize debug info
        $debugInfo = [];

        // Fetch all inquiries for this user (client messages to owners)
        // We need to get distinct property inquiries with their latest message time and unread count
        $allInquiries = DB::table('messages')
            ->select(
                'messages.property_id',
                'messages.name as owner_name',
                DB::raw('MAX(messages.created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN messages.is_read = 0 AND messages.sender_type != "client" THEN 1 END) as unread_count')
            )
            ->where('messages.name', $user['name']) // Client's name in the messages table
            ->whereNotNull('messages.property_id') // Only show inquiries with property_id
            ->groupBy('messages.property_id', 'messages.name')
            ->orderBy('last_message_time', 'desc')
            ->get();
            
        // Add basic info for view
        $debugInfo['all_inquiries_count'] = $allInquiries->count();

        // If a specific property is selected, fetch the conversation
        $messages = collect(); // Empty collection by default
        $property = null; // Initialize property as null
        if ($selectedPropertyId && is_numeric($selectedPropertyId)) {
            // Fetch messages for the selected property
            $messages = DB::table('messages')
                ->where('property_id', $selectedPropertyId)
                ->where('name', $user['name']) // Client's name
                ->orderBy('created_at', 'asc')
                ->get();
                
            // Store basic message info
            $debugInfo['messages_fetched'] = $messages->count();
                
            // Mark owner replies as read
            DB::table('messages')
                ->where('property_id', $selectedPropertyId)
                ->where('name', $user['name'])
                ->where('is_read', false)
                ->where('sender_type', '!=', 'client') // Only mark owner replies as read
                ->update(['is_read' => true]);
                
            // Fetch property details
            $property = DB::table('addproperties')
                ->where('property_id', $selectedPropertyId)
                ->first();
                
            // Store property info
            $debugInfo['property_found'] = $property ? 'Yes' : 'No';
                
            // If property found, get owner details
            if ($property) {
                $ownerUser = DB::table('users')
                    ->where('user_id', $property->user_id)
                    ->where('role', 'landlord')
                    ->first();
                    
                if ($ownerUser) {
                    $property->owner_name = $ownerUser->name;
                    $property->email = $ownerUser->email;
                    $property->contact_number = $ownerUser->contact_number;
                    // Convert avatar path to full URL if it exists
                    $property->avatar = $ownerUser->profile_picture ? asset($ownerUser->profile_picture) : null;
                }
            } else {
                // If no property found, try to get it from messages table
                $messageWithProperty = DB::table('messages')
                    ->where('property_id', $selectedPropertyId)
                    ->where('name', $user['name'])
                    ->first();
                    
                if ($messageWithProperty) {
                    // Try to fetch property from addproperties
                    $property = DB::table('addproperties')
                        ->where('property_id', $selectedPropertyId)
                        ->first();
                        
                    if ($property) {
                        $ownerUser = DB::table('users')
                            ->where('user_id', $property->user_id)
                            ->where('role', 'landlord')
                            ->first();
                            
                        if ($ownerUser) {
                            $property->owner_name = $ownerUser->name;
                            $property->email = $ownerUser->email;
                            $property->contact_number = $ownerUser->contact_number;
                            $property->avatar = $ownerUser->profile_picture ? asset($ownerUser->profile_picture) : null;
                        }
                    }
                }
            }
        }
        
        // Ensure property object has property_id attribute for the form
        if ($property && !isset($property->property_id)) {
            $property->property_id = $selectedPropertyId;
        } else if (!$property && $selectedPropertyId) {
            // Create a basic property object with just the property_id if no property was found
            $property = (object)['property_id' => $selectedPropertyId];
        }

        // Count applications that need attention for notification badge
        $pendingApplicationsCount = DB::table('applications')
            ->where('user_id', $userId)
            ->whereIn('status', [
                'Pending for Admin Review',
                'approved',
                'Approved',
                'Payment Verified',
                'Active Tenant'
            ])
            ->count();

        // Ensure property is always passed to the view, even if null
        if (!isset($property)) {
            $property = null;
        }

        return view('client.inquiry', compact('user', 'allInquiries', 'messages', 'selectedPropertyId', 'pendingApplicationsCount', 'property', 'debugInfo'));
    }

    /**
     * Handle inquiry reply submission
     */
    public function replyToInquiry(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'message' => 'required|string|max:1000'
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to reply.'
                ], 401);
            }

            // Get user data
            $user = DB::table('users')->where('user_id', $userId)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            // Get property_id from request if available
            $propertyId = $request->get('property_id');
            
            // Check if this is a reply to an existing inquiry conversation
            // If propertyId is provided, we need to check if there's already an inquiry for this property
            $senderType = 'client'; // Default sender type
            
            if ($propertyId) {
                // Check if there are existing messages for this property and user
                $existingMessages = DB::table('messages')
                    ->where('property_id', $propertyId)
                    ->where('name', $user->name)
                    ->count();
                    
                // If there are existing messages, this is a continuation of the conversation
                if ($existingMessages > 0) {
                    $senderType = 'client'; // Still client, but part of existing conversation
                }
            }
            
            // Create reply message
            $messageData = [
                'user_id' => $userId,
                'name' => $user->name,
                'message' => $request->message,
                'sender_type' => $senderType,
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            // Add property_id if available
            if ($propertyId) {
                $messageData['property_id'] = $propertyId;
            }
            
            DB::table('messages')->insert($messageData);

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Reply sent successfully!',
                'data' => [
                    'message' => $request->message,
                    'sender_name' => $user->name,
                    'created_at' => now()->format('M j, Y g:i A'),
                    'sender_type' => $senderType
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Inquiry reply error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'There was an error sending your reply. Please try again.'
            ], 500);
        }
    }

    /**
     * Handle application form submission
     */
    public function submitApplication(Request $request)
    {
        // Custom validation rules
        $rules = [
            'property_id' => 'required|exists:addproperties,property_id',
            'move_in_date' => 'required|date',
            'number_of_occupants' => 'required|integer|min:1',
            'contract_duration' => 'required|integer|min:1|max:60',
            'message_to_landlord' => 'nullable|string|max:500',
            'valid_id' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
            'income_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
            'terms_agreed' => 'required|accepted'
        ];

        // Only validate income_document_type if income_document is provided
        if ($request->hasFile('income_document')) {
            $rules['income_document_type'] = 'required|string|in:payslip,coe,bank_statement';
        } else {
            $rules['income_document_type'] = 'nullable|string|in:payslip,coe,bank_statement';
        }

        // Validate the request
        $validator = Validator::make($request->all(), $rules);
        
        if ($validator->fails()) {
            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please correct the errors below.',
                    'errors' => $validator->errors()
                ]);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to submit an application.'
                ]);
            }
            return redirect()->back()->with('error', 'You must be logged in to submit an application.');
        }

        try {
            // Handle file uploads
            $validIdPath = null;
            $incomeDocumentPath = null;

            // Upload valid ID to the correct directory
            if ($request->hasFile('valid_id')) {
                $validIdFile = $request->file('valid_id');
                $validIdFileName = 'valid_id_' . time() . '_' . $userId . '.' . $validIdFile->getClientOriginalExtension();
                // Store in the correct directory: storage/app/public/application/valid_ids
                $validIdPath = 'application/valid_ids/' . $validIdFileName;
                $validIdFile->move(storage_path('app/public/application/valid_ids'), $validIdFileName);
            }

            // Upload income document if provided to the correct directory
            if ($request->hasFile('income_document')) {
                $incomeDocumentFile = $request->file('income_document');
                $incomeDocumentFileName = 'income_doc_' . time() . '_' . $userId . '.' . $incomeDocumentFile->getClientOriginalExtension();
                // Store in the correct directory: storage/app/public/application/income_documents
                $incomeDocumentPath = 'application/income_documents/' . $incomeDocumentFileName;
                $incomeDocumentFile->move(storage_path('app/public/application/income_documents'), $incomeDocumentFileName);
            }
            // Create application record
            $application = new Application();
            $application->user_id = $userId;
            $application->property_id = $request->property_id;
            $application->move_in_date = $request->move_in_date;
            $application->number_of_occupants = $request->number_of_occupants;
            $application->contract_duration = $request->contract_duration;
            $application->message_to_landlord = $request->message_to_landlord;
            $application->valid_id_path = $validIdPath;
            $application->income_document_type = $request->income_document_type;
            $application->income_document_path = $incomeDocumentPath;
            $application->status = 'Pending for Admin Review';
            $application->save();

            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your application has been submitted successfully!'
                ]);
            }
            return redirect()->back()->with('success', 'Your application has been submitted successfully!');
        } catch (\Exception $e) {
            Log::error('Application submission error: ' . $e->getMessage());
            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'There was an error submitting your application. Please try again.'
                ]);
            }
            return redirect()->back()->with('error', 'There was an error submitting your application. Please try again.');
        }
    }

    /**
     * Calculate distance between two coordinates using Haversine formula
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c; // Distance in kilometers
    }

    /**
     * Handle visit request form submission
     */
    public function submitVisitRequest(Request $request)
    {
        // Custom validation rules
        $rules = [
            'property_id' => 'required|exists:addproperties,property_id',
            'preferred_date' => 'required|date|after:today',
            'preferred_time' => 'required',
            'alternative_date' => 'nullable|date',
            'alternative_time' => 'nullable',
            'purpose_of_visit' => 'required|string|max:255',
            'other_purpose' => 'nullable|string|max:255',
            'additional_notes' => 'nullable|string|max:500',
            'valid_id' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
            'terms_agreed' => 'required|accepted'
        ];

        // Conditional validation for alternative_date
        $messages = [];
        if ($request->filled('alternative_date')) {
            $rules['alternative_date'] .= '|after:preferred_date';
            $messages['alternative_date.after'] = 'The alternative date must be after the preferred date.';
        }

        // Validate the request
        $validator = Validator::make($request->all(), $rules, $messages);
    
        if ($validator->fails()) {
            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please correct the errors below.',
                    'errors' => $validator->errors()
                ]);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Get user ID from session
        $userId = $request->session()->get('user_id');
    
        if (!$userId) {
            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to submit a visit request.'
                ]);
            }
            return redirect()->back()->with('visit_error', 'You must be logged in to submit a visit request.');
        }

        try {
            // Handle file upload
            $validIdPath = null;

            // Upload valid ID
            if ($request->hasFile('valid_id')) {
                $validIdFile = $request->file('valid_id');
                $validIdFileName = 'visit_id_' . time() . '_' . $userId . '.' . $validIdFile->getClientOriginalExtension();
                $validIdPath = 'visit_request/' . $validIdFileName;
                
                // Ensure the directory exists
                $uploadPath = storage_path('app/public/visit_request');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $validIdFile->move($uploadPath, $validIdFileName);
            }
            // Create visit request record
            $visitRequest = new \App\Models\VisitRequest();
            $visitRequest->user_id = $userId;
            $visitRequest->property_id = $request->property_id;
            $visitRequest->preferred_date = $request->preferred_date;
            $visitRequest->preferred_time = $request->preferred_time;
            $visitRequest->alternative_date = $request->alternative_date;
            $visitRequest->alternative_time = $request->alternative_time;
            $visitRequest->purpose_of_visit = $request->purpose_of_visit;
            $visitRequest->other_purpose = $request->other_purpose;
            $visitRequest->additional_notes = $request->additional_notes;
            $visitRequest->valid_id_path = $validIdPath;
            // Convert checkbox value to boolean properly
            $visitRequest->terms_agreed = $request->has('terms_agreed') ? true : false;
            $visitRequest->status = 'pending';
            $visitRequest->save();

            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your visit request has been submitted successfully!'
                ]);
            }
            return redirect()->back()->with('visit_success', 'Your visit request has been submitted successfully!');
        } catch (\Exception $e) {
            Log::error('Visit request submission error: ' . $e->getMessage());
            // Check if it's an AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'There was an error submitting your visit request. Please try again.'
                ]);
            }
            return redirect()->back()->with('visit_error', 'There was an error submitting your visit request. Please try again.')->withInput();
        }
    }

    /**
     * Handle inquiry form submission via AJAX
     */
    public function submitInquiry(Request $request)
    {
        try {
            // Log the request for debugging
            Log::info('Inquiry submission request received', [
                'property_id' => $request->property_id,
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'message' => $request->message
            ]);
            
            // Validate the request
            $request->validate([
                'property_id' => 'required|exists:addproperties,property_id',
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'mobile' => 'required|string|max:20',
                'message' => 'required|string|max:1000'
            ]);
            
            // Log successful validation
            Log::info('Inquiry validation passed');

            // Get property details
            $property = DB::table('addproperties')
                ->where('property_id', $request->property_id)
                ->first();
            
            // Log property lookup result
            Log::info('Property lookup result', [
                'property_found' => !is_null($property),
                'property_id' => $request->property_id
            ]);

            if (!$property) {
                Log::warning('Property not found for inquiry', [
                    'property_id' => $request->property_id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Property not found.'
                ], 404);
            }

            // Get owner details
            $owner = DB::table('users')
                ->where('user_id', $property->user_id)
                ->where('role', 'landlord')
                ->first();
            
            // Log owner lookup result
            Log::info('Owner lookup result', [
                'owner_found' => !is_null($owner),
                'user_id' => $property->user_id
            ]);

            if (!$owner) {
                Log::warning('Property owner not found for inquiry', [
                    'user_id' => $property->user_id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Property owner not found.'
                ], 404);
            }

            // Create inquiry message
            $inquiryMessage = "New inquiry for property: {$property->apartment}\n";
            $inquiryMessage .= "Location: {$property->location}\n";
            $inquiryMessage .= "From: {$request->name} ({$request->email})\n";
            $inquiryMessage .= "Mobile: {$request->mobile}\n";
            $inquiryMessage .= "Message: {$request->message}";
            
            // Log message content
            Log::info('Inquiry message content', [
                'message' => $inquiryMessage
            ]);

            // Save inquiry to messages table
            $insertData = [
                'user_id' => $owner->user_id, // Owner's user_id as recipient
                'name' => $request->name, // Client's name
                'email' => $request->email, // Client's email
                'contact_number' => $request->mobile, // Client's mobile
                'property_id' => $request->property_id, // Property ID
                'message' => $inquiryMessage,
                'sender_type' => 'client', // Client inquiry
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            // Log insert data
            Log::info('Insert data for inquiry', $insertData);
            
            DB::table('messages')->insert($insertData);
            
            // Log successful insertion
            Log::info('Inquiry inserted successfully');

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Your inquiry has been sent successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Inquiry submission error: ' . $e->getMessage());
            Log::error('Inquiry submission error trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'There was an error sending your inquiry. Please try again.'
            ], 500);
        }
    }

    /**
     * Get client booking details
     */
    public function getClientBookingDetails(Request $request, $bookingId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Initialize user data with session data
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Fetch additional data from database including contact_number
        $userData = DB::table('users')->where('user_id', $userId)->first();
        if ($userData) {
            $user['contact_number'] = $userData->contact_number;
            // Convert avatar path to full URL if it exists
            $user['avatar'] = $userData->profile_picture ? asset($userData->profile_picture) : null;
        }

        // Fetch application details (replacing booking)
        $booking = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->where('applications.application_id', $bookingId)
            ->where('applications.user_id', $userId)
            ->select(
                'applications.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.description as property_description',
                'addproperties.price as property_price',
                'addproperties.images as property_images'
            )
            ->first();

        if (!$booking) {
            return redirect()->route('client.bookings')->with('error', 'Application not found.');
        }

        // Decode images if they exist
        if ($booking->property_images) {
            $booking->property_images = json_decode($booking->property_images, true);
        }

        return view('client.bookingdetails', compact('user', 'booking'));
    }

    /**
     * Cancel a booking
     */
    public function cancelBooking(Request $request, $bookingId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Find the application (replacing booking)
        $booking = DB::table('applications')
            ->where('application_id', $bookingId)
            ->where('user_id', $userId)
            ->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Application not found.');
        }

        // Check if application can be cancelled (only pending applications)
        if ($booking->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending applications can be cancelled.');
        }

        // Update application status to cancelled
        DB::table('applications')
            ->where('application_id', $bookingId)
            ->update([
                'status' => 'cancelled',
                'updated_at' => now()
            ]);

        return redirect()->back()->with('success', 'Application has been cancelled successfully.');
    }

    /**
     * Delete a booking
     */
    public function deleteBooking(Request $request, $bookingId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Find the application (replacing booking)
        $booking = DB::table('applications')
            ->where('application_id', $bookingId)
            ->where('user_id', $userId)
            ->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Application not found.');
        }

        // Check if application can be deleted (only cancelled applications)
        if ($booking->status !== 'cancelled') {
            return redirect()->back()->with('error', 'Only cancelled applications can be deleted.');
        }

        // Delete the application
        DB::table('applications')
            ->where('application_id', $bookingId)
            ->delete();

        return redirect()->back()->with('success', 'Application has been deleted successfully.');
    }

    /**
     * Display client report problem page
     */
    public function ClientReportProblem(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Initialize user data with session data
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Fetch additional data from database including contact_number
        $userData = DB::table('users')->where('user_id', $userId)->first();
        if ($userData) {
            $user['contact_number'] = $userData->contact_number;
            // Convert avatar path to full URL if it exists
            $user['avatar'] = $userData->profile_picture ? asset($userData->profile_picture) : null;
        }

        // Get all active rentals for the client, ordered by most recent first
        $activeRentals = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->where('applications.user_id', $userId)
            ->where('applications.status', 'Active Tenant')
            ->select(
                'applications.application_id',
                'applications.created_at as rental_start_date',
                'addproperties.property_id',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location'
            )
            ->orderBy('applications.created_at', 'desc') // Sort by most recent first
            ->get();
        // Get existing problem reports for the client
        $reports = DB::table('report_problem')
            ->leftJoin('addproperties', 'report_problem.property_id', '=', 'addproperties.property_id')
            ->leftJoin('applications', 'report_problem.application_id', '=', 'applications.application_id')
            ->where('report_problem.user_id', $userId)
            ->select(
                'report_problem.report_id',
                'report_problem.title',
                'report_problem.description',
                'report_problem.status',
                'report_problem.created_at',
                'addproperties.apartment as property_name',
                'applications.application_id'
            )
            ->orderBy('report_problem.created_at', 'desc')
            ->get();

        // Count applications that need attention for notification badge
        $pendingApplicationsCount = DB::table('applications')
            ->where('user_id', $userId)
            ->whereIn('status', [
                'Pending for Admin Review',
                'approved',
                'Approved',
                'Payment Verified',
                'Active Tenant'
            ])
            ->count();

        return view('client.reportproblem', compact('user', 'activeRentals', 'reports', 'pendingApplicationsCount'));    }



    /**
     * Handle report problem submission
     */
    public function submitReportProblem(Request $request)
    {
        try {
            // Check if it's an AJAX request
            $isAjax = $request->ajax() || $request->wantsJson() || $request->headers->get('Accept') == 'application/json';
            
            if ($isAjax) {
                // Validate the request
                $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                    'title' => 'required|string|max:255',
                    'description' => 'required|string|max:2000',
                    'property_id' => 'nullable|exists:addproperties,property_id',
                    'application_id' => 'nullable|exists:applications,application_id',
                    'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:5120', // 5MB max
                    'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:10240' // 10MB max
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please correct the errors below.',
                        'errors' => $validator->errors()
                    ], 422);
                }

                // Get user ID from session
                $userId = $request->session()->get('user_id');
                
                if (!$userId) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You must be logged in to submit a report.'
                    ], 401);
                }

                // Handle file uploads
                $imagePath = null;
                $videoPath = null;

                // Upload image if provided
                if ($request->hasFile('image')) {
                    $imageFile = $request->file('image');
                    $imageName = 'report_image_' . time() . '_' . $userId . '.' . $imageFile->getClientOriginalExtension();
                    $imagePath = 'report_issue/report_images/' . $imageName;
                    
                    // Ensure upload directory exists in storage/app/public
                    $uploadPath = storage_path('app/public/report_issue/report_images');
                    if (!file_exists($uploadPath)) {
                        // Create directory with proper permissions
                        if (!mkdir($uploadPath, 0755, true)) {
                            throw new \Exception('Failed to create upload directory for images');
                        }
                    }
                    
                    // Move file and check if successful
                    if (!$imageFile->move($uploadPath, $imageName)) {
                        throw new \Exception('Failed to move uploaded image file');
                    }
                }

                // Upload video if provided
                if ($request->hasFile('video')) {
                    $videoFile = $request->file('video');
                    $videoName = 'report_video_' . time() . '_' . $userId . '.' . $videoFile->getClientOriginalExtension();
                    $videoPath = 'report_issue/report_videos/' . $videoName;
                    
                    // Ensure upload directory exists in storage/app/public
                    $uploadPath = storage_path('app/public/report_issue/report_videos');
                    if (!file_exists($uploadPath)) {
                        // Create directory with proper permissions
                        if (!mkdir($uploadPath, 0755, true)) {
                            throw new \Exception('Failed to create upload directory for videos');
                        }
                    }
                    
                    // Move file and check if successful
                    if (!$videoFile->move($uploadPath, $videoName)) {
                        throw new \Exception('Failed to move uploaded video file');
                    }
                }

                // Create report record
                $reportId = \Illuminate\Support\Facades\DB::table('report_problem')->insertGetId([
                    'user_id' => $userId,
                    'property_id' => $request->property_id,
                    'application_id' => $request->application_id,
                    'title' => $request->title,
                    'description' => $request->description,
                    'image_path' => $imagePath,
                    'video_path' => $videoPath,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Your problem report has been submitted successfully! We will review it and take appropriate action.'
                ]);            } else {
                // Non-AJAX request (regular form submission)
                // Validate the request
                $request->validate([
                    'title' => 'required|string|max:255',
                    'description' => 'required|string|max:2000',
                    'property_id' => 'nullable|exists:addproperties,property_id',
                    'application_id' => 'nullable|exists:applications,application_id',
                    'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:5120', // 5MB max
                    'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:10240' // 10MB max
                ]);

                // Get user ID from session
                $userId = $request->session()->get('user_id');
                
                if (!$userId) {
                    return redirect()->back()->with('error', 'You must be logged in to submit a report.');
                }

                // Handle file uploads
                $imagePath = null;
                $videoPath = null;

                // Upload image if provided
                if ($request->hasFile('image')) {
                    $imageFile = $request->file('image');
                    $imageName = 'report_image_' . time() . '_' . $userId . '.' . $imageFile->getClientOriginalExtension();
                    $imagePath = 'report_issue/report_images/' . $imageName;
                    
                    // Ensure upload directory exists in storage/app/public
                    $uploadPath = storage_path('app/public/report_issue/report_images');
                    if (!file_exists($uploadPath)) {
                        // Create directory with proper permissions
                        if (!mkdir($uploadPath, 0755, true)) {
                            throw new \Exception('Failed to create upload directory for images');
                        }
                    }
                    
                    // Move file and check if successful
                    if (!$imageFile->move($uploadPath, $imageName)) {
                        throw new \Exception('Failed to move uploaded image file');
                    }
                }

                // Upload video if provided
                if ($request->hasFile('video')) {
                    $videoFile = $request->file('video');
                    $videoName = 'report_video_' . time() . '_' . $userId . '.' . $videoFile->getClientOriginalExtension();
                    $videoPath = 'report_issue/report_videos/' . $videoName;
                    
                    // Ensure upload directory exists in storage/app/public
                    $uploadPath = storage_path('app/public/report_issue/report_videos');
                    if (!file_exists($uploadPath)) {
                        // Create directory with proper permissions
                        if (!mkdir($uploadPath, 0755, true)) {
                            throw new \Exception('Failed to create upload directory for videos');
                        }
                    }                    
                    // Move file and check if successful
                    if (!$videoFile->move($uploadPath, $videoName)) {
                        throw new \Exception('Failed to move uploaded video file');
                    }
                }

                // Create report record
                $reportId = \Illuminate\Support\Facades\DB::table('report_problem')->insertGetId([
                    'user_id' => $userId,
                    'property_id' => $request->property_id,
                    'application_id' => $request->application_id,
                    'title' => $request->title,
                    'description' => $request->description,
                    'image_path' => $imagePath,
                    'video_path' => $videoPath,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                return redirect()->back()->with('success', 'Your problem report has been submitted successfully! We will review it and take appropriate action.');
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Report problem submission error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
            
            // Check if it's an AJAX request
            $isAjax = $request->ajax() || $request->wantsJson() || $request->headers->get('Accept') == 'application/json';
            
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'There was an error submitting your report. Please try again.'
                ], 500);
            } else {
                return redirect()->back()->with('error', 'There was an error submitting your report. Please try again.');
            }
        }
    }

    /**
     * Display client rental page
     */
    public function ClientRental(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Initialize user data with session data
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Fetch additional data from database including contact_number
        $userData = DB::table('users')->where('user_id', $userId)->first();
        if ($userData) {
            $user['contact_number'] = $userData->contact_number;
            // Convert avatar path to full URL if it exists
            $user['avatar'] = $userData->profile_picture ? asset($userData->profile_picture) : null;
        }

        // Get all active rentals for the client with payment information
        // Use a subquery to get the latest payment for each application to avoid duplicates
        $rentals = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as landlords', 'addproperties.user_id', '=', 'landlords.user_id')
            ->leftJoin(DB::raw('(
                SELECT 
                    application_id,
                    gcash_reference_number,
                    payment_receipt_path,
                    ROW_NUMBER() OVER (PARTITION BY application_id ORDER BY created_at DESC) as rn
                FROM payments
            ) as latest_payments'), function($join) {
                $join->on('applications.application_id', '=', 'latest_payments.application_id')
                     ->where('latest_payments.rn', '=', 1);
            })
            ->where('applications.user_id', $userId)
            ->where('applications.status', 'Active Tenant')
            ->select(
                'applications.application_id as booking_id',
                'applications.move_in_date',
                'applications.contract_duration as duration_months',
                'addproperties.price as total_amount',
                'addproperties.rental_type as rental_type',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                
                'latest_payments.gcash_reference_number', // Get from latest payment
                'latest_payments.payment_receipt_path', // Get from latest payment
                'landlords.gcash_number as landlord_gcash_number',
                'landlords.gcash_name as landlord_gcash_name'
            )
            ->orderBy('applications.created_at', 'desc')
            ->get();

        // Add calculated fields for each rental
        foreach ($rentals as $rental) {
            // Calculate next due date based on move-in date
            if ($rental->move_in_date) {
                $moveInDate = new \DateTime($rental->move_in_date);
                $currentDate = new \DateTime();
                
                // Calculate the next due date:
                // For a new rental, next due date should be one month after move-in date
                // For an ongoing rental, find the next payment date based on move-in day
                $nextDueDate = clone $moveInDate;
                $nextDueDate->modify('+1 month');
                
                // If the rental has been active for a while, find the next upcoming due date
                while ($nextDueDate < $currentDate) {
                    $nextDueDate->modify('+1 month');
                }
                
                $rental->next_due_date = $nextDueDate->format('Y-m-d');
                
                // Format move_in_date for display
                $rental->formatted_move_in_date = $moveInDate->format('M d, Y');
                
                // Calculate contract end date
                $contractEndDate = clone $moveInDate;
                // Fix: Include the move-in date as the first month by adding (duration_months - 1) months
                $contractEndDate->modify('+' . (($rental->duration_months ?? 12) - 1) . ' months');
                $rental->contract_end_date = $contractEndDate->format('Y-m-d');
                $rental->formatted_contract_end_date = $contractEndDate->format('M d, Y');
                
                // Calculate days until expiration
                $daysUntilExpiration = $currentDate->diff($contractEndDate)->days;
                $rental->days_until_expiration = $contractEndDate > $currentDate ? $daysUntilExpiration : -1;
                
                // Set partial expiration status
                if ($rental->days_until_expiration <= 30 && $rental->days_until_expiration > 0) {
                    $rental->partial_expiration_status = 'warning'; // Within 30 days
                } elseif ($rental->days_until_expiration <= 0) {
                    $rental->partial_expiration_status = 'expired'; // Already expired
                } else {
                    $rental->partial_expiration_status = 'active'; // More than 30 days
                }
                
                // Calculate outstanding balance (for now, we'll assume it's the monthly rent if unpaid)
                $rental->outstanding_balance = $rental->total_amount;
                
                // Use the payment_status from the database if available, otherwise calculate it
                if (!isset($rental->payment_status) || is_null($rental->payment_status)) {
                    // Check if the next due date has passed to determine payment status
                    if ($nextDueDate < $currentDate) {
                        // Next due date has passed
                        // Check if payment has been verified
                        if (!empty($rental->gcash_reference_number) && !empty($rental->payment_receipt_path)) {
                            // Payment has been made but not yet verified, still overdue until verified
                            $rental->payment_status = 'Overdue';
                        } else {
                            // No payment made, definitely overdue
                            $rental->payment_status = 'Overdue';
                        }
                    } else {
                        // Next due date has not passed
                        // Check if payment has been verified
                        if (!empty($rental->gcash_reference_number) && !empty($rental->payment_receipt_path)) {
                            // Payment has been made and verified
                            $rental->payment_status = 'Paid';
                        } else {
                            // No payment made yet, pending verification
                            $rental->payment_status = 'Pending Admin Verification';
                        }
                    }
                } else {
                    // If payment_status is 'Pending payment', check if it has expired (older than 3 days)
                    if ($rental->payment_status === 'Pending payment' && $rental->created_at) {
                        $paymentDate = new \DateTime($rental->created_at);
                        $expirationDate = clone $paymentDate;
                        $expirationDate->modify('+3 days'); // GCash payments expire after 3 days
                        
                        if ($currentDate > $expirationDate) {
                            // Update the payment status to 'Expired'
                            $rental->payment_status = 'Expired';
                            
                            // Also update the database to reflect the expired status
                            DB::table('applications')
                                ->where('application_id', $rental->booking_id)
                                ->update([
                                    'status' => 'Payment Expired',
                                    'updated_at' => now()
                                ]);
                            
                            // Update payment status in the payments table
                            DB::table('payments')
                                ->where('application_id', $rental->booking_id)
                                ->update([
                                    'payment_status' => 'Expired',
                                    'updated_at' => now()
                                ]);
                        }
                    }
                }
                
                // Fetch payment history for this rental to determine which months have been paid
                // This will help us accurately display the payment timeline
                $rental->payment_history = $this->getPaymentHistoryForRental($rental);
            } else {
                $rental->next_due_date = null;
                $rental->formatted_move_in_date = 'N/A';
                $rental->contract_end_date = null;
                $rental->formatted_contract_end_date = 'N/A';
                $rental->days_until_expiration = -1;
                $rental->partial_expiration_status = 'unknown';
                $rental->outstanding_balance = 0;
                $rental->payment_status = 'N/A';
                $rental->payment_history = [];
            }
        }

        // Count applications that need attention for notification badge
        $pendingApplicationsCount = DB::table('applications')
            ->where('user_id', $userId)
            ->whereIn('status', [
                'Pending for Admin Review',
                'approved',
                'Approved',
                'Payment Verified',
                'Active Tenant'
            ])
            ->count();

        return view('client.rental', compact('user', 'rentals', 'pendingApplicationsCount'));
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
                    ->where('application_id', $rental->booking_id)
                    ->where('payment_status', 'paid')
                    ->select('payment_month as payment_date')
                    ->get();
            }
        } catch (\Exception $e) {
            // If there's an error, continue with empty collection
            $monthlyPayments = collect();
        }
            
        // Also get payments from applications and payments tables where payment_status is 'paid'
        // as a fallback for backward compatibility
        
        // For applications (check payments table instead)
        $applicationPayments = DB::table('payments')
            ->where('application_id', $rental->booking_id)
            ->where('payment_status', 'paid')
            ->select('created_at as payment_date')
            ->get();
            
        // Combine all payments (removed bookings table query since it no longer exists)
        $allPayments = $monthlyPayments->merge($applicationPayments);
        
        return $allPayments->toArray();
    }

    /**
     * Handle continue renting request for applications
     */
    public function continueRenting(Request $request)
    {
        try {
            // Log the incoming request for debugging
            \Illuminate\Support\Facades\Log::info('Continue renting request received', [
                'request_data' => $request->all(),
                'user_id' => $request->session()->get('user_id')
            ]);

            // Validate the request
            $validatedData = $request->validate([
                'application_id' => 'required|exists:applications,application_id',
                'extension_months' => 'required|integer|min:1|max:12'
            ]);

            \Illuminate\Support\Facades\Log::info('Request validation passed', [
                'validated_data' => $validatedData
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            if (!$userId) {
                \Illuminate\Support\Facades\Log::warning('User not logged in when trying to extend rental');
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to continue renting.'
                ], 401);
            }

            // Find the application
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->where('application_id', $request->application_id)
                ->where('applications.user_id', $userId)  // Specify applications.user_id to avoid ambiguity
                ->where('applications.status', 'Active Tenant')
                ->select('applications.*', 'addproperties.price as monthly_rate')
                ->first();

            // Log for debugging
            \Illuminate\Support\Facades\Log::info('Continue renting request', [
                'application_id' => $request->application_id,
                'user_id' => $userId,
                'application_found' => $application ? 'yes' : 'no',
                'application_data' => $application
            ]);

            if (!$application) {
                // Let's check if the application exists but with a different status
                $anyApplication = DB::table('applications')
                    ->where('application_id', $request->application_id)
                    ->where('applications.user_id', $userId)  // Specify applications.user_id to avoid ambiguity
                    ->first();
                
                \Illuminate\Support\Facades\Log::info('Checking application with any status', [
                    'application_id' => $request->application_id,
                    'user_id' => $userId,
                    'any_application_found' => $anyApplication ? 'yes' : 'no',
                    'any_application_status' => $anyApplication ? $anyApplication->status : 'not found'
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => $anyApplication ? 
                        'Application not in Active Tenant status. Current status: ' . $anyApplication->status : 
                        'Application not found or not in Active Tenant status.'
                ], 404);
            }

            // Calculate extension amount
            $monthlyRate = $application->monthly_rate;
            $extensionAmount = $monthlyRate * $request->extension_months;
            $newContractDuration = $application->contract_duration + $request->extension_months;

            \Illuminate\Support\Facades\Log::info('Calculated extension values', [
                'monthly_rate' => $monthlyRate,
                'extension_months' => $request->extension_months,
                'extension_amount' => $extensionAmount,
                'current_contract_duration' => $application->contract_duration,
                'new_contract_duration' => $newContractDuration
            ]);

            // Update application with new contract duration
            $updateResult = DB::table('applications')
                ->where('application_id', $request->application_id)
                ->update([
                    'contract_duration' => $newContractDuration,
                    'updated_at' => now()
                ]);

            \Illuminate\Support\Facades\Log::info('Database update result', [
                'update_result' => $updateResult,
                'application_id' => $request->application_id
            ]);

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Rental extended successfully!',
                'data' => [
                    'new_contract_duration' => $newContractDuration,
                    'extension_months' => $request->extension_months,
                    'extension_amount' => number_format($extensionAmount, 2)
                ]
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Continue renting error: ' . $e->getMessage(), [
                'exception' => $e,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'There was an error processing your request. Please try again.'
            ], 500);
        }
    }

    /**
     * Update payment status for an application
     */
    public function updatePaymentStatus(Request $request, $applicationId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to update payment status.'
                ], 401);
            }

            // Validate the request
            $request->validate([
                'gcash_reference_number' => 'nullable|string|max:50',
                'payment_amount' => 'required|numeric|min:0'
            ]);

            // Fetch the application for the user
            $application = DB::table('applications')
                ->where('user_id', $userId)
                ->where('application_id', $applicationId)
                ->where('status', 'Active Tenant')
                ->first();

            // If application not found or not in Active Tenant status, return error
            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or payment status cannot be updated.'
                ], 404);
            }

            // Get the payment record for this application
            $payment = DB::table('payments')
                ->where('application_id', $applicationId)
                ->first();

            // If no payment record exists, return error
            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment record not found for this application.'
                ], 404);
            }

            // Update payment record with GCash reference number
            DB::table('payments')
                ->where('payment_id', $payment->payment_id)
                ->update([
                    'gcash_reference_number' => $request->gcash_reference_number,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment status updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Payment status update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'There was an error updating your payment status. Please try again.'
            ], 500);
        }
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'firstName' => 'required|string|max:255',
                'lastName' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to update your profile.'
                ], 401);
            }

            // Check if email is already taken by another user
            $existingUser = DB::table('users')
                ->where('email', $request->email)
                ->where('user_id', '!=', $userId)
                ->first();

            if ($existingUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'This email is already taken by another user.'
                ]);
            }

            // Handle profile picture upload
            $profilePicturePath = null;
            if ($request->hasFile('profile_picture')) {
                $profilePicture = $request->file('profile_picture');
                $profilePictureName = 'profile_' . time() . '_' . $userId . '.' . $profilePicture->getClientOriginalExtension();
                
                // Store the file in the tenant_profile directory using Laravel's storage system
                $path = $profilePicture->storeAs('public/tenant_profile', $profilePictureName);
                $profilePicturePath = 'storage/tenant_profile/' . $profilePictureName;
            }

            // Combine first and last name
            $fullName = $request->firstName . ' ' . $request->lastName;

            // Update user data
            $updateData = [
                'name' => $fullName,
                'email' => $request->email,
                'contact_number' => $request->phone,
                'updated_at' => now()
            ];

            // Only update profile picture if a new one was uploaded
            if ($profilePicturePath) {
                $updateData['profile_picture'] = $profilePicturePath;
            }

            DB::table('users')
                ->where('user_id', $userId)
                ->update($updateData);

            // Update session data
            $request->session()->put('user_name', $fullName);
            $request->session()->put('user_email', $request->email);
            
            if ($profilePicturePath) {
                $request->session()->put('user_avatar', asset($profilePicturePath));
            }

            // Prepare response data
            $responseData = [
                'success' => true,
                'message' => 'Profile updated successfully!',
            ];
            
            // Add avatar to response if it was updated
            if ($profilePicturePath) {
                $responseData['avatar'] = asset($profilePicturePath);
            }

            return response()->json($responseData);
        } catch (\Exception $e) {
            Log::error('Profile update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'There was an error updating your profile. Please try again.'
            ], 500);
        }
    }

    /**
     * Accept contract for an application
     */
    public function acceptContract(Request $request, $applicationId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to accept a contract.'
            ], 401);
        }

        try {
            // Fetch the application for the user
            $application = DB::table('applications')
                ->where('user_id', $userId)
                ->where('application_id', $applicationId)
                ->where('status', 'Approved')
                ->first();

            // If application not found or not in approved status, return error
            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or contract cannot be accepted.'
                ], 404);
            }

            // Update application status to indicate contract accepted
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'status' => 'Contract Accepted',
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Contract accepted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Contract acceptance error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'There was an error accepting your contract. Please try again.'
            ], 500);
        }
    }

    /**
     * Process payment for an application
     */
    public function processApplicationPayment(Request $request, $applicationId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to process payment.'
            ], 401);
        }

        // Validate the request
        $request->validate([
            'payment_receipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
            'gcash_reference_number' => 'nullable|string|max:50'
        ]);

        try {
            // Fetch the application for the user
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->where('applications.user_id', $userId)
                ->where('applications.application_id', $applicationId)
                ->select(
                    'applications.*',
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.price as monthly_rent',
                    'addproperties.description as property_description'
                )
                ->first();

            // If application not found or not in contract accepted status, return error
            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or payment cannot be processed.'
                ], 404);
            }

            // Handle payment receipt upload
            $paymentReceiptPath = null;
            if ($request->hasFile('payment_receipt')) {
                $paymentReceiptFile = $request->file('payment_receipt');
                $paymentReceiptFileName = 'payment_receipt_' . time() . '_' . $userId . '.' . $paymentReceiptFile->getClientOriginalExtension();
                $paymentReceiptPath = 'storage/application/payment_receipt/' . $paymentReceiptFileName;
                
                // Ensure upload directory exists
                $uploadPath = public_path('storage/application/payment_receipt');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $paymentReceiptFile->move($uploadPath, $paymentReceiptFileName);
            }

            // Get the GCash reference number from the request
            $gcashReferenceNumber = $request->input('gcash_reference_number');

            // Check if application_id already exists in payments table
            $existingPayment = DB::table('payments')
                ->where('application_id', $applicationId)
                ->exists();

            // Calculate security deposit and reservation fee
            $monthlyRent = $application->monthly_rent ?? 0;
            
            // If application already exists in payments table, set fees to 0 (renewal)
            if ($existingPayment) {
                $securityDeposit = 0;
                $reservationFee = 0;
            } else {
                // New application - calculate normal fees
                $securityDeposit = $monthlyRent;
                $reservationFee = $monthlyRent * 0.15;
            }

            // Insert payment record into the new payments table
            $paymentId = DB::table('payments')->insertGetId([
                'application_id' => $applicationId,
                'security_deposit' => $securityDeposit,
                'reservation_fee' => $reservationFee,
                'payment_status' => 'Pending Payment',
                'payment_receipt_path' => $paymentReceiptPath,
                'gcash_reference_number' => $gcashReferenceNumber,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Only update application status if it's not already "Active Tenant"
            if ($application->status !== 'Active Tenant') {
                DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'status' => 'Pending Payment',
                    'updated_at' => now()
                ]);
            } else {
                // If status is already "Active Tenant", only update the timestamp
                DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'updated_at' => now()
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment receipt uploaded and application marked as pending payment.'
            ]);

        } catch (\Exception $e) {
            Log::error('Payment processing error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'There was an error processing your payment. Please try again.'
            ], 500);
        }
    }
    
    /**
     * E-Sign contract for an application
     */
    public function eSignContract(Request $request, $applicationId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to e-sign a contract.'
            ], 401);
        }

        try {
            // Fetch the application for the user
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->where('applications.user_id', $userId)
                ->where('applications.application_id', $applicationId)
                ->select(
                    'applications.*',
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.price as monthly_rent',
                    'addproperties.description as property_description'
                )
                ->first();

            // If application not found or not in Payment Verified status, return error
            if (!$application || $application->status !== 'Payment Verified') {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or contract cannot be e-signed.'
                ], 404);
            }

            // Get signature data from request
            $signatureData = $request->get('signature');
            $signatureType = $request->get('signature_type', 'draw');

            // Save signature to file system
            $signaturePath = null;
            if ($signatureData) {
                // Define the directory for tenant signatures
                $signatureDirectory = storage_path('app/public/contract_signature/tenant_signature');
                
                // Create directory if it doesn't exist
                if (!file_exists($signatureDirectory)) {
                    mkdir($signatureDirectory, 0755, true);
                }
                
                // Generate unique filename
                $filename = 'tenant_signature_' . $applicationId . '_' . time() . '.png';
                $fullPath = $signatureDirectory . '/' . $filename;
                
                // Decode and save the signature data
                if (strpos($signatureData, 'data:image/png;base64,') === 0) {
                    // It's a base64 encoded image
                    $imageData = substr($signatureData, strlen('data:image/png;base64,'));
                    $decodedData = base64_decode($imageData);
                    file_put_contents($fullPath, $decodedData);
                } else {
                    // Assume it's already base64 encoded without the prefix
                    $decodedData = base64_decode($signatureData);
                    file_put_contents($fullPath, $decodedData);
                }
                
                // Store the relative path for database storage
                $signaturePath = 'contract_signature/tenant_signature/' . $filename;
            }

            // Update application status to Active Tenant and store signature path
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'status' => 'Awaiting Landlord Final Approval',
                    'tenant_signature' => $signaturePath, // Store file path instead of data URL
                    'signature_type' => $signatureType,
                    'updated_at' => now()
                ]);

            // Get property owner information
            $property = DB::table('addproperties')
                ->join('users', 'addproperties.user_id', '=', 'users.user_id')
                ->where('addproperties.property_id', $application->property_id)
                ->select('users.user_id as owner_user_id', 'users.name as owner_name')
                ->first();
            
            // Get tenant information
            $tenant = DB::table('users')
                ->where('user_id', $userId)
                ->select('name as tenant_name')
                ->first();

            // Create notification for tenant
            if ($tenant) {
                \App\Helpers\NotificationHelper::create(
                    $userId,
                    'application_contract_signed',
                    'Contract E-Signed! ðŸ“',
                    "You have successfully e-signed the contract for application #{$applicationId}. Your application is now awaiting landlord final approval.",
                    [
                        'application_id' => $applicationId,
                        'property_name' => $application->property_name
                    ]
                );

                // Create notification for property owner
                if ($property) {
                    \App\Helpers\NotificationHelper::create(
                        $property->owner_user_id,
                        'tenant_contract_signed',
                        'Tenant Contract E-Signed! ðŸ‘¤',
                        "{$tenant->tenant_name} has e-signed the contract for {$application->property_name}. The application is now awaiting your final approval.",
                        [
                            'application_id' => $applicationId,
                            'property_name' => $application->property_name,
                            'tenant_name' => $tenant->tenant_name
                        ]
                    );
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Contract e-signed successfully! Your application is now awaiting landlord final approval.'
            ]);
        } catch (\Exception $e) {
            Log::error('Contract e-sign error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'There was an error e-signing your contract. Please try again.'
            ], 500);
        }
    }
    
    /**
     * Export contract as PDF for Active Tenants
     */
    public function exportContractAsPdf(Request $request, $applicationId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            Log::info('PDF Export Request - User ID: ' . $userId . ', Application ID: ' . $applicationId);
            
            if (!$userId) {
                Log::warning('PDF Export failed - Unauthorized access attempt');
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            // Fetch application details with property and tenant information
            $application = DB::table('applications as a')
                ->join('addproperties as p', 'a.property_id', '=', 'p.property_id')
                ->join('users as u', 'a.user_id', '=', 'u.user_id')
                ->leftJoin('users as owner', 'p.user_id', '=', 'owner.user_id')
                ->select(
                    'a.*',
                    'a.landlord_signature',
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
                ->where('a.user_id', $userId)
                // Allow export for applications that have been accepted or are active tenants
                ->whereIn('a.status', ['Contract Accepted', 'Active Tenant', 'approved'])
                ->first();
            
            Log::info('Application data retrieved: ' . json_encode($application));
            
            if (!$application) {
                Log::warning('PDF Export failed - Application not found or not authorized for User ID: ' . $userId . ', Application ID: ' . $applicationId);
                return response()->json(['success' => false, 'message' => 'Application not found or not authorized'], 404);
            }
            
            // Format the data for the PDF
            $contractData = [
                'application' => $application,
                'formatted_move_in_date' => $application->move_in_date ? date('F j, Y', strtotime($application->move_in_date)) : 'N/A'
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

    /**
     * Test simple PDF generation
     */
    public function testSimplePdf()
    {
        try {
            Log::info('Testing simple PDF generation');
            
            // Simple HTML content
            $html = '
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; }
                </style>
            </head>
            <body>
                <h1>Test PDF</h1>
                <p>This is a simple test PDF to verify DomPDF is working.</p>
            </body>
            </html>';
            
            // Generate PDF
            $pdf = Pdf::loadHTML($html)->setPaper('a4');
            
            Log::info('Simple PDF generated successfully');
            
            // Return PDF as download
            return $pdf->download("test-simple.pdf");
            
        } catch (\Exception $e) {
            Log::error('Simple PDF Error: ' . $e->getMessage());
            Log::error('Simple PDF Error Trace: ' . $e->getTraceAsString());
            return response()->json(['success' => false, 'message' => 'Error generating simple PDF: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Test PDF generation
     */
    public function testPdf()
    {
        try {
            // Create sample data
            $contractData = [
                'application' => (object)[
                    'owner_name' => 'John Landlord',
                    'owner_email' => 'landlord@example.com',
                    'owner_contact' => '09123456789',
                    'tenant_name' => 'Jane Tenant',
                    'tenant_email' => 'tenant@example.com',
                    'tenant_contact' => '09987654321',
                    'property_name' => 'Sample Apartment',
                    'property_location' => 'Sample Location',
                    'contract_duration' => 12,
                    'number_of_occupants' => 2,
                    'move_in_date' => '2025-12-01',
                    'monthly_rent' => 10000
                ],
                'formatted_move_in_date' => 'December 1, 2025'
            ];
            
            // Log that we're about to generate PDF
            Log::info('Generating test PDF with data: ' . json_encode($contractData));
            
            // Generate PDF
            $pdf = Pdf::loadView('client.contract_pdf', $contractData)
                     ->setPaper('a4');
            
            // Log successful PDF generation
            Log::info('Test PDF generated successfully');
            
            // Return PDF as download
            return $pdf->download("test-contract.pdf");
            
        } catch (\Exception $e) {
            Log::error('Test PDF Error: ' . $e->getMessage());
            Log::error('Test PDF Error Trace: ' . $e->getTraceAsString());
            return response()->json(['success' => false, 'message' => 'Error generating test PDF: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the client visit requests page
     */
    public function ClientVisitRequests(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        // Initialize user data with session data
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Fetch visit requests for the user with related property information
        $visitRequests = DB::table('visit_requests')
            ->join('addproperties', 'visit_requests.property_id', '=', 'addproperties.property_id')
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
                'addproperties.location as property_location'
            )
            ->where('visit_requests.user_id', $userId)
            ->orderBy('visit_requests.created_at', 'desc')
            ->get();

        // Count applications that need attention for notification badge
        $pendingApplicationsCount = DB::table('applications')
            ->where('user_id', $userId)
            ->whereIn('status', [
                'Pending for Admin Review',
                'approved',
                'Approved',
                'Payment Verified',
                'Active Tenant'
            ])
            ->count();

        return view('client.visitrequest', compact('user', 'visitRequests', 'pendingApplicationsCount'));
    }
    
    /**
     * Get detailed visit request information for client
     */
    public function getClientVisitRequestDetails(Request $request, $requestId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // If no user ID in session, return unauthorized
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }
            
            // Log the request
            \Illuminate\Support\Facades\Log::info('getClientVisitRequestDetails called', [
                'requestId' => $requestId,
                'userId' => $userId,
                'all_params' => $request->all()
            ]);
            
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Find the visit request with related data that belongs to the client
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
                    'visit_requests.rejection_notes',
                    'visit_requests.created_at',
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'clients.name as client_name',
                    'clients.email as client_email'
                )
                ->where('visit_requests.visit_request_id', $requestId)
                ->where('visit_requests.user_id', $userId)
                ->first();

            // Log the result
            \Illuminate\Support\Facades\Log::info('Visit request query result', [
                'requestId' => $requestId,
                'userId' => $userId,
                'visitRequest' => $visitRequest
            ]);

            if (!$visitRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Visit request not found or unauthorized.'
                ], 404);
            }

            // Format image paths
            if ($visitRequest->valid_id_path) {
                // Ensure the path is correctly formatted for web access
                if (strpos($visitRequest->valid_id_path, 'http') !== 0) {
                    // Handle different path formats
                    if (strpos($visitRequest->valid_id_path, 'public/') === 0) {
                        // If it starts with 'public/', replace with 'storage/'
                        $visitRequest->valid_id_path = asset(str_replace('public/', 'storage/', $visitRequest->valid_id_path));
                    } else if (strpos($visitRequest->valid_id_path, 'storage/') === 0) {
                        // If it starts with 'storage/', just make it absolute
                        $visitRequest->valid_id_path = asset($visitRequest->valid_id_path);
                    } else if (strpos($visitRequest->valid_id_path, 'images/') === 0) {
                        // If it starts with 'images/', it's already in the public directory
                        $visitRequest->valid_id_path = asset($visitRequest->valid_id_path);
                    } else if (strpos($visitRequest->valid_id_path, 'application/') === 0) {
                        // Handle new application directory paths
                        $visitRequest->valid_id_path = asset('storage/' . $visitRequest->valid_id_path);
                    } else {
                        // For any other path, assume it's in storage and make it absolute
                        $visitRequest->valid_id_path = asset('storage/' . ltrim($visitRequest->valid_id_path, '/'));
                    }
                }
            }            // Log successful response
            \Illuminate\Support\Facades\Log::info('Returning successful visit request details', [
                'requestId' => $requestId,
                'visitRequest' => $visitRequest
            ]);

            return response()->json([
                'success' => true,
                'visitRequest' => $visitRequest
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error in getClientVisitRequestDetails', [
                'requestId' => $requestId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while retrieving visit request details.'
            ], 500);
        }
    }

    public function getReportDetails(Request $request, $reportId)
{
    // Get user ID from session
    $userId = $request->session()->get('user_id');

    if (!$userId) {
        return response()->json([
            'success' => false,
            'message' => 'You must be logged in to view this report.'
        ], 401);
    }

    try {
        // Log the incoming request for debugging
        \Illuminate\Support\Facades\Log::info('getReportDetails called', [
            'reportId' => $reportId,
            'userId' => $userId
        ]);
        
        // Fetch the report for the user
        $report = DB::table('report_problem')
            ->leftJoin('addproperties', 'report_problem.property_id', '=', 'addproperties.property_id')
            ->leftJoin('applications', 'report_problem.application_id', '=', 'applications.application_id')
            ->where('report_problem.user_id', $userId)
            ->where('report_problem.report_id', $reportId)
            ->select(
                'report_problem.report_id',
                'report_problem.title',
                'report_problem.description',
                'report_problem.image_path',
                'report_problem.video_path',
                'report_problem.status',
                'report_problem.created_at',
                'report_problem.updated_at',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'applications.application_id'
            )
            ->first();
            
        // Log the result
        \Illuminate\Support\Facades\Log::info('Report query result', [
            'report' => $report
        ]);

        // If report not found
        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found.'
            ], 404);
        }

        // Add full URL for image
        if ($report->image_path) {
            // Log image path for debugging
            \Illuminate\Support\Facades\Log::info('Image path:', ['path' => $report->image_path]);
            // For paths starting with report_issue, use storage path
            if (strpos($report->image_path, 'report_issue/') === 0) {
                $report->image_url = asset('storage/' . $report->image_path);
            } else {
                $report->image_url = asset($report->image_path);
            }
            \Illuminate\Support\Facades\Log::info('Image URL:', ['url' => $report->image_url]);
        }

        // Add full URL for video
        if ($report->video_path) {
            // Log video path for debugging
            \Illuminate\Support\Facades\Log::info('Video path:', ['path' => $report->video_path]);
            // For paths starting with report_issue, use storage path
            if (strpos($report->video_path, 'report_issue/') === 0) {
                $report->video_url = asset('storage/' . $report->video_path);
            } else {
                $report->video_url = asset($report->video_path);
            }
            \Illuminate\Support\Facades\Log::info('Video URL:', ['url' => $report->video_url]);
        }
        return response()->json([
            'success' => true,
            'report' => $report
        ]);

    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Error in getReportDetails: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'An error occurred while fetching report details: ' . $e->getMessage()
        ], 500);
    }
}



}

   
    



   
    
