<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;      
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use App\Helpers\ChatHelper;
use App\Helpers\NotificationHelper;
use Barryvdh\DomPDF\Facade\Pdf;

class OwnerController extends Controller
{
    public function Ownerdashboard(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Calculate property statistics
        $totalProperties = DB::table('addproperties')
                             ->where('user_id', $userId)
                             ->count();

        $newThisMonth = DB::table('addproperties')
                          ->where('user_id', $userId)
                          ->whereMonth('created_at', now()->month)
                          ->count();

        // Get properties for this owner - explicitly select all fields
        $properties = DB::table('addproperties')
                        ->select('*') // Explicitly select all fields
                        ->where('user_id', $userId)
                        ->get()
                        ->map(function($property) {
                            $property->images = $property->images ? json_decode($property->images, true) : [];
                            return $property;
                        });
        
        // Log properties for debugging
        \Illuminate\Support\Facades\Log::info('Dashboard properties count: ' . $properties->count());
        if ($properties->count() > 0) {
            $firstProperty = $properties->first();
            \Illuminate\Support\Facades\Log::info('First property keys: ' . json_encode(array_keys((array) $firstProperty)));
        }

        // Get user data
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];

        // Get applications for properties owned by this user
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->select('applications.*')
            ->where('addproperties.user_id', $userId)
            ->get();

        // Calculate application statistics
        $activeApplications = $applications->whereIn('status', ['approved', 'For Landlord Review', 'Awaiting Landlord Final Approval', 'Active Tenant'])->count();
        
        $applicationsThisWeek = $applications->filter(function ($application) {
            return $application->created_at >= now()->startOfWeek()->toDateTimeString();
        })->count();

        // Calculate revenue statistics from completed applications
        $monthlyRevenue = 0;
        $lastMonthRevenue = 0;
        $currentMonth = now()->month;
        $lastMonth = now()->subMonth()->month;
        $currentYear = now()->year;
        $lastMonthYear = now()->subMonth()->year;

        foreach ($applications as $application) {
            $applicationDate = \Carbon\Carbon::parse($application->created_at);
            $applicationMonth = $applicationDate->month;
            $applicationYear = $applicationDate->year;
            
            // For active tenant applications, add to revenue
            if ($application->status === 'Active Tenant') {
                // Calculate revenue based on property price and contract duration
                $property = DB::table('addproperties')->where('property_id', $application->property_id)->first();
                if ($property) {
                    $totalAmount = $property->price * ($application->contract_duration ?? 1);
                    
                    if ($applicationMonth == $currentMonth && $applicationYear == $currentYear) {
                        // Current month revenue
                        if (property_exists($property, 'rental_type') && $property->rental_type === 'Daily rentals') {
                            // For daily rentals, convert to monthly equivalent
                            $monthlyRevenue += $totalAmount / 30;
                        } else {
                            $monthlyRevenue += $totalAmount;
                        }
                    } else if ($applicationMonth == $lastMonth && $applicationYear == $lastMonthYear) {
                        // Last month revenue
                        if (property_exists($property, 'rental_type') && $property->rental_type === 'Daily rentals') {
                            $lastMonthRevenue += $totalAmount / 30;
                        } else {
                            $lastMonthRevenue += $totalAmount;
                        }
                    }
                }
            }
        }

        // Calculate revenue change percentage
        if ($lastMonthRevenue > 0) {
            $revenueChange = (($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100;
        } else {
            $revenueChange = $monthlyRevenue > 0 ? 100 : 0; // If last month was 0, show 100% increase if current month has revenue
        }

        // Calculate tenant statistics
        $totalTenants = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users', 'applications.user_id', '=', 'users.user_id')
            ->where('addproperties.user_id', $userId)
            ->where('applications.status', 'Active Tenant')
            ->distinct('users.user_id')
            ->count('users.user_id');

        $tenantsThisMonth = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users', 'applications.user_id', '=', 'users.user_id')
            ->where('addproperties.user_id', $userId)
            ->where('applications.status', 'Active Tenant')
            ->whereMonth('applications.created_at', now()->month)
            ->whereYear('applications.created_at', now()->year)
            ->distinct('users.user_id')
            ->count('users.user_id');

        return view('Owner.dashboard', compact(
            'properties', 
            'totalProperties', 
            'newThisMonth', 
            'userData',
            'activeApplications',
            'applicationsThisWeek',
            'monthlyRevenue',
            'revenueChange',
            'totalTenants',
            'tenantsThisMonth'
        ));
    }

    public function OwnerRental(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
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
            ->where('addproperties.user_id', $userId)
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

        return view('owner.rental', compact('userData', 'rentals'));
    }
    public function LandlordApplication(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database including avatar
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];

        // Fetch active and completed applications (rentals) for properties owned by this user
        $rentals = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->select(
                'applications.application_id',
                'applications.user_id',
                'applications.property_id',
                'applications.status',
                'applications.created_at',
             
                'applications.move_in_date',
                'applications.number_of_occupants',
                'applications.contract_duration',
                'applications.valid_id_path',
                'applications.income_document_path',
                'applications.income_document_type',
                'applications.message_to_landlord',
                'applications.rejection_reason',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type'
            )
            ->where('addproperties.user_id', $userId)
            ->whereIn('applications.status', ['Active Tenant', 'completed']) // Show both active and completed rentals
            ->orderBy('applications.created_at', 'desc')
            ->get();

        // Get applications for properties owned by this user
        // Show applications with "approved" or "For Landlord Review" status
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->select(
                'applications.application_id',
                'applications.user_id',
                'applications.property_id',
                'applications.status',
                'applications.created_at',
             
                'applications.move_in_date',
                'applications.number_of_occupants',
                'applications.contract_duration',
                'applications.valid_id_path',
                'applications.income_document_path',
                'applications.income_document_type',
                'applications.message_to_landlord',
                'applications.rejection_reason',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone'
            )
            ->where('addproperties.user_id', $userId)
            ->whereIn('applications.status', ['approved', 'For Landlord Review', 'Awaiting Landlord Final Approval', 'Pending Payment', 'Payment Verified', 'paid', 'Active Tenant'])            ->orderBy('applications.created_at', 'asc')
            ->get();

        // Calculate statistics
        $pendingRequests = $applications->whereIn('status', ['approved', 'For Landlord Review', 'Awaiting Landlord Final Approval', 'Pending Payment','Payment Verified', 'paid', 'Active Tenant'])->count();
        $activeApplications = $applications->whereIn('status', ['approved', 'For Landlord Review', 'Awaiting Landlord Final Approval', 'Pending Payment', 'Payment Verified', 'paid', 'Active Tenant'])->count();
        $thisMonth = $applications->filter(function ($application) {
            return $application->created_at >= now()->startOfMonth()->toDateTimeString();
        })->count();
        
        // Calculate occupancy rate (simplified)
        $totalProperties = DB::table('addproperties')
            ->where('user_id', $userId)
            ->count();
        $occupancyRate = $totalProperties > 0 ? round(($activeApplications / $totalProperties) * 100, 0) : 0;
        
        // Get notification count for the owner
        $ownerEmail = $request->session()->get('user_email');
        $notificationCount = NotificationHelper::getUnreadCount($userId);
        
        // Mark all new_application notifications as read when visiting the applications page
        NotificationHelper::markTypeAsRead($userId, 'new_application');

        return view('Owner.application', compact('userData', 'applications', 'pendingRequests', 'activeApplications', 'thisMonth', 'occupancyRate', 'notificationCount'));
    }

    public function OwnerProperty(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Update session to mark properties as viewed
        session()->put('properties_last_viewed', now());
        
        // Implement pagination - load 12 properties per page
        $properties = DB::table('addproperties')
            ->select('*')
            ->where('user_id', $userId)
            ->paginate(12); // Load 12 properties per page
        
        // Process images for each property
        $properties->getCollection()->map(function($property) {
            // Handle escaped slashes in JSON data
            if ($property->images) {
                // First decode to handle escaped characters
                $imagesArray = json_decode($property->images, true);
                if (is_null($imagesArray)) {
                    // If decoding failed, try to clean up escaped slashes and decode again
                    $cleanedImageString = str_replace('\\/', '/', $property->images);
                    $imagesArray = json_decode($cleanedImageString, true);
                }
                $property->images = is_array($imagesArray) ? $imagesArray : [];
            } else {
                $property->images = [];
            }
            return $property;
        });

        // Fetch user data from database including avatar
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];

        return view('Owner.property', compact('properties', 'userData'));
    }
    public function store(Request $request)
    {
        try {
            // Step 1: Validate input
            $request->validate([
                'apartment'     => 'required|string|max:255',
                'location'      => 'required|string|max:255',
                'latitude'      => 'nullable|numeric',
                'longitude'      => 'nullable|numeric',
                'rental_type'   => 'required|string|in:Long term rentals,Daily rentals',
                'property_type' => 'required|string|in:Apartment',
                'price'         => 'required|numeric',
                'bedrooms'      => 'required|integer',
                'bathrooms'      => 'required|integer',
                'area'          => 'required|integer',
                'images.*'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', 
                'description'   => 'nullable|string',
            ]);
            
            // Custom validation: if latitude is provided, longitude must also be provided and vice versa
            $latitude = $request->latitude;
            $longitude = $request->longitude;
            
            // Handle empty strings
            if ($latitude === '' || $latitude === null) $latitude = null;
            if ($longitude === '' || $longitude === null) $longitude = null;
            
            if (($latitude && !$longitude) || (!$latitude && $longitude)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Both latitude and longitude must be provided together.'
                ], 422);
            }
            
            // If both are null, set default coordinates
            if (!$latitude && !$longitude) {
                $latitude = 8.85;
                $longitude = 125.09;
            }

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Check if user is logged in
            if (!$userId) {
                Log::error('Property store failed: No logged-in user found.', ['request' => $request->all()]);
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to add a property.'
                ], 401);
            }
            
            // Get user details
            $user = DB::table('users')->where('user_id', $userId)->first();
            if (!$user) {
                Log::error('Property store failed: User not found in database.', ['user_id' => $userId]);
                return response()->json([
                    'success' => false,
                    'message' => 'User account not found.'
                ], 404);
            }
            
            $ownerName = $user->name;
            $ownerEmail = $user->email;

            // Handle image uploads
            $images = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    try {
                        $imageName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                        // Save to storage/app/public/landlord_properties directory
                        $file->move(storage_path('app/public/landlord_properties'), $imageName);

                        $images[] = 'storage/landlord_properties/' . $imageName;

                    } catch (\Exception $e) {
                        Log::error('Failed to upload image: ' . $e->getMessage(), [
                            'file' => $e->getFile(),
                            'line' => $e->getLine(),
                            'stack' => $e->getTraceAsString(),
                            'request' => $request->all()
                        ]);
                        return response()->json([
                            'success' => false,
                            'message' => 'One or more images failed to upload.'
                        ], 500);
                    }
                }
            }

            // GCash details are no longer stored with properties
            
            // Convert daily rate to monthly rate if rental type is "Daily rentals"
            $price = $request->price;
            if ($request->rental_type === 'Daily rentals') {
                // Convert daily rate to monthly rate (30 days per month)
                $price = $request->price * 30;
            }
            
            // Insert property into database
            $propertyId = DB::table('addproperties')->insertGetId([
                'user_id'        => $userId,
                'owner_name'     => $ownerName,
                'apartment'      => $request->apartment,
                'location'       => $request->location,
                'latitude'       => $latitude,
                'longitude'      => $longitude,
                'available_date' => now()->toDateString(), // Automatically set to today's date
                'rental_type'    => $request->rental_type,
                'property_type'  => $request->property_type,
                'price'          => $price, // Use converted price
                'bedrooms'       => $request->bedrooms,
                'bathrooms'      => $request->bathrooms,
                'area'           => $request->area,
                'images'         => json_encode($images), 
                'description'    => $request->description,
                'status'         => 'Pending',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // Create notification for admin about new property request
            NotificationHelper::createPropertyRequestNotification(
                $ownerName,
                $userId, // Fixed: was $ownerEmail, should be $userId
                [
                    'apartment' => $request->apartment,
                    'location' => $request->location,
                    'price' => $price, // Use converted price in notification
                    'property_type' => $request->property_type,
                    'rental_type' => $request->rental_type,
                    'bedrooms' => $request->bedrooms,
                    'bathrooms' => $request->bathrooms,
                    'area' => $request->area
                ]
            );

            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Property added successfully!',
                    'property_id' => $propertyId
                ]);
            }

            return redirect()->back()->with('success', 'Property added successfully!');

        } catch (\Illuminate\Validation\ValidationException $ve) {
            Log::warning('Property validation failed', [
                'errors' => $ve->errors(),
                'request' => $request->all()
            ]);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $ve->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($ve->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Unexpected error storing property: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong while saving the property. Please try again.'
                ], 500);
            }
            
            return redirect()->back()->withErrors(['error' => 'Something went wrong while saving the property.'])->withInput();
        }
    }


public function update(Request $request, $propertyId)
{
    try {
        // Step 1: Validate input
        $request->validate([
            'apartment'     => 'required|string|max:255',
            'location'      => 'required|string|max:255',
            'latitude'      => 'required|numeric',
            'longitude'     => 'required|numeric',
            'rental_type'   => 'required|string|in:Long term rentals,Daily rentals',
            'property_type' => 'required|string|in:Apartment',
            'price'         => 'required|numeric',
            'bedrooms'      => 'required|integer',
            'bathrooms'     => 'required|integer',
            'area'          => 'required|integer',
            'status'        => 'nullable|string|in:Pending,available,occupied',
        ]);

        // Get the current property before updating
        $currentProperty = DB::table('addproperties')->where('property_id', $propertyId)->first();
            
        // Convert daily rate to monthly rate if rental type is "Daily rentals"
        $price = $request->price;
        if ($request->rental_type === 'Daily rentals') {
            // Convert daily rate to monthly rate (30 days per month)
            $price = $request->price * 30;
        }
        
        $data = [
            'apartment'     => $request->apartment,
            'location'      => $request->location,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'price'         => $price, // Use converted price
            'bedrooms'      => $request->bedrooms,
            'bathrooms'     => $request->bathrooms,
            'area'          => $request->area,
            'rental_type'   => $request->rental_type,
            'property_type' => $request->property_type,
            'updated_at'    => now(),
        ];
        
        // Only update status if it's provided (not null)
        if ($request->has('status') && $request->status !== null) {
            $data['status'] = $request->status;
        }

        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            // Save to storage/app/public/landlord_properties directory
            $request->file('image')->move(storage_path('app/public/landlord_properties'), $imageName);
            $data['images'] = 'storage/landlord_properties/' . $imageName;
        }

        DB::table('addproperties')->where('property_id', $propertyId)->update($data);
        
        // If the status was manually changed, we should check if there are any active bookings
        if ($currentProperty && isset($request->status) && $currentProperty->status !== $request->status) {
            // Log this manual status change for debugging purposes
            Log::info('Property status manually changed', [
                'property_id' => $propertyId,
                'old_status' => $currentProperty->status,
                'new_status' => $request->status
            ]);
        }

        return response()->json([
            'success' => true,
            'image'   => isset($imageName) ? asset('storage/landlord_properties/'.$imageName) : null
        ]);
    } catch (\Illuminate\Validation\ValidationException $ve) {
        Log::warning('Property validation failed', [
            'errors' => $ve->errors(),
            'request' => $request->all(),
            'request_data_types' => [
                'apartment' => gettype($request->apartment),
                'location' => gettype($request->location),
                'latitude' => gettype($request->latitude),
                'longitude' => gettype($request->longitude),
                'price' => gettype($request->price),
                'bedrooms' => gettype($request->bedrooms),
                'bathrooms' => gettype($request->bathrooms),
                'area' => gettype($request->area),
                'rental_type' => gettype($request->rental_type),
                'property_type' => gettype($request->property_type),
                'status' => gettype($request->status),
            ]
        ]);
        return response()->json(['success' => false, 'errors' => $ve->errors()], 422);
    } catch (\Exception $e) {
        Log::error('Unexpected error updating property: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'stack' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}


public function updateImage(Request $request)
{
    Log::info('Starting updateImage', ['request' => $request->all()]);

    try {
        // Validation
        $request->validate([
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'index' => 'required|integer|min:0',
            'property_id' => 'required|integer|exists:addproperties,property_id',
        ]);

        Log::info('Validation passed');

        // Find property by ID (much more accurate)
        $property = DB::table('addproperties')
            ->where('property_id', $request->property_id)
            ->first();

        if (!$property) {
            Log::warning('Property not found', ['property_id' => $request->property_id]);
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }

        Log::info('Property found', ['property' => $property]);

        // Decode images
        $images = $property->images ? json_decode($property->images, true) : [];
        if (!is_array($images)) $images = [];

        // Handle file upload
        $filename = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if (!$file->isValid()) {
                Log::error('Uploaded file is not valid', ['file' => $file]);
                return response()->json([
                    'success' => false,
                    'message' => 'Uploaded file is not valid'
                ], 400);
            }

            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $destination = storage_path('app/public/landlord_properties');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
                Log::info('Created landlord_properties directory', ['path' => $destination]);
            }

            $file->move($destination, $filename);
            Log::info('File uploaded successfully', ['filename' => $filename, 'index' => $request->index]);

            // Update the specific image at the given index
            $images[$request->index] = 'storage/landlord_properties/' . $filename;
        }

        // Update property using ID
        $updated = DB::table('addproperties')
            ->where('property_id', $request->property_id)
            ->update([
                'images' => json_encode($images),
                'updated_at' => now()
            ]);

        if ($updated === 0) {
            Log::warning('Update failed - no rows affected', ['property_id' => $request->property_id]);
        } else {
            Log::info('Property images updated', ['property_id' => $request->property_id, 'images' => $images]);
        }

        return response()->json([
            'success' => true,
            'path' => $filename,
            'images' => $images
        ]);

    } catch (\Illuminate\Validation\ValidationException $ve) {
        Log::warning('Validation error in updateImage', [
            'errors' => $ve->errors(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => $ve->errors()
        ], 422);

    } catch (\Exception $e) {
        Log::error('Exception in updateImage', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function addMoreImages(Request $request)
{
    Log::info('Starting addMoreImages', ['request' => $request->all()]);

    try {
        // Validation
        $request->validate([
            'property_id' => 'required|integer|exists:addproperties,property_id',
            'new_images' => 'required|array|min:1',
            'new_images.*' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ]);

        Log::info('Validation passed');

        // Find property by ID
        $property = DB::table('addproperties')
            ->where('property_id', $request->property_id)
            ->first();

        if (!$property) {
            Log::warning('Property not found', ['property_id' => $request->property_id]);
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }

        Log::info('Property found', ['property' => $property]);

        // Decode current images
        $currentImages = $property->images ? json_decode($property->images, true) : [];
        if (!is_array($currentImages)) $currentImages = [];

        // Upload new images
        $newImagePaths = [];
        foreach ($request->file('new_images') as $index => $file) {
            if (!$file->isValid()) {
                Log::error('Invalid file at index ' . $index, ['file' => $file]);
                continue;
            }

            $filename = time() . '_' . $index . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $destination = storage_path('app/public/landlord_properties');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
                Log::info('Created landlord_properties directory', ['path' => $destination]);
            }

            $file->move($destination, $filename);
            $newImagePaths[] = 'storage/landlord_properties/' . $filename;
            Log::info('File uploaded successfully', ['filename' => $filename]);
        }

        if (empty($newImagePaths)) {
            return response()->json([
                'success' => false,
                'message' => 'No valid images were uploaded'
            ], 400);
        }

        // Merge current images with new images
        $allImages = array_merge($currentImages, $newImagePaths);

        // Update property with new images array
        $updated = DB::table('addproperties')
            ->where('property_id', $request->property_id)
            ->update([
                'images' => json_encode($allImages),
                'updated_at' => now()
            ]);

        if ($updated === 0) {
            Log::warning('Update failed - no rows affected', ['property_id' => $request->property_id]);
        } else {
            Log::info('Property images updated successfully', [
                'property_id' => $request->property_id, 
                'total_images' => count($allImages),
                'new_images_added' => count($newImagePaths)
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Images added successfully',
            'images_added' => count($newImagePaths),
            'total_images' => count($allImages),
            'all_images' => $allImages
        ]);

    } catch (\Illuminate\Validation\ValidationException $ve) {
        Log::warning('Validation error in addMoreImages', [
            'errors' => $ve->errors(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => $ve->errors()
        ], 422);

    } catch (\Exception $e) {
        Log::error('Exception in addMoreImages', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    public function deleteImage(Request $request)
    {
    // Add detailed logging for debugging
    Log::info('=== DELETE IMAGE REQUEST STARTED ===');
    Log::info('Request method: ' . $request->method());
    Log::info('Request URL: ' . $request->url());
    Log::info('Request IP: ' . $request->ip());
    Log::info('All request data:', $request->all());
    Log::info('Request headers:', $request->headers->all());

    try {
        // Validation
        $request->validate([
            'index' => 'required|integer|min:0',
            'property_id' => 'required|integer|exists:addproperties,property_id',
        ]);

        Log::info('Validation passed');

        // Find property by ID
        $property = DB::table('addproperties')
            ->where('property_id', $request->property_id)
            ->first();

        if (!$property) {
            Log::warning('Property not found', ['property_id' => $request->property_id]);
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }

        Log::info('Property found', ['property' => $property]);

        // Decode images
        $images = $property->images ? json_decode($property->images, true) : [];
        if (!is_array($images)) $images = [];

        // Check if index exists
        if (!isset($images[$request->index])) {
            Log::warning('Image index not found', [
                'index' => $request->index,
                'available_indices' => array_keys($images)
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Image not found at specified index'
            ], 404);
        }

        // Get the image filename to delete
        $imageToDelete = $images[$request->index];
        Log::info('Attempting to delete image', ['filename' => $imageToDelete]);

        // Delete the physical file if it exists
        // Extract just the filename from the path
        $fileName = basename($imageToDelete);
        $filePath = storage_path('app/public/landlord_properties/' . $fileName);
        if (file_exists($filePath)) {
            unlink($filePath);
            Log::info('Physical file deleted', ['path' => $filePath]);
        } else {
            Log::warning('Physical file not found', ['path' => $filePath]);
        }

        // Remove image from array
        array_splice($images, $request->index, 1);
        
        // Reindex the array to maintain sequential indices
        $images = array_values($images);

        Log::info('Updated images array', ['images' => $images, 'count' => count($images)]);

        // Update property with new images array
        $updated = DB::table('addproperties')
            ->where('property_id', $request->property_id)
            ->update([
                'images' => json_encode($images),
                'updated_at' => now()
            ]);

        if ($updated === 0) {
            Log::warning('Update failed - no rows affected', ['property_id' => $request->property_id]);
        } else {
            Log::info('Property images updated successfully', [
                'property_id' => $request->property_id, 
                'remaining_images' => count($images)
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully',
            'remaining_images' => count($images),
            'all_images' => $images
        ]);

    } catch (\Illuminate\Validation\ValidationException $ve) {
        Log::warning('Validation error in deleteImage', [
            'errors' => $ve->errors(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => $ve->errors()
        ], 422);

    } catch (\Exception $e) {
        Log::error('Exception in deleteImage', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Show owner chat interface
     */
    public function OwnerChat(Request $request, $admin_name = null)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database including avatar
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];

        // Get all conversations for this user (both admin conversations and client inquiries)
        $allConversations = ChatHelper::getOwnerAllConversations($request->session()->get('user_email'));

        // If admin_name is provided, we're viewing messages with a specific admin or client
        $selectedAdminName = $admin_name;
        $messages = collect(); // Initialize empty collection
        $isClientInquiry = false;
        $propertyId = null;

        if ($selectedAdminName) {
            // Check if this conversation is with a client
            $conversation = $allConversations->first(function($conv) use ($selectedAdminName) {
                return $conv->admin_name === $selectedAdminName;
            });
            
            if ($conversation && isset($conversation->is_client_inquiry) && $conversation->is_client_inquiry) {
                $isClientInquiry = true;
                // Get client inquiry messages
                $messages = ChatHelper::getOwnerMessagesWithAdminOrClient(
                    $request->session()->get('user_email'), 
                    $selectedAdminName, 
                    true // is client inquiry
                );
                // Store property ID for use in the view
                $propertyId = $conversation->property_id;
                
                // Mark client messages as read
                ChatHelper::markMessagesAsReadForClientInquiry($request->session()->get('user_email'), $selectedAdminName);
            } else {
                // Get admin conversation messages
                $messages = ChatHelper::getOwnerMessagesWithAdminOrClient(
                    $request->session()->get('user_email'), 
                    $selectedAdminName, 
                    false // not client inquiry
                );
                
                // Mark admin messages as read
                ChatHelper::markMessagesAsReadForAdmin($request->session()->get('user_email'), $selectedAdminName);
            }
        }

        return view('Owner.chat', compact('messages', 'allConversations', 'userData', 'selectedAdminName', 'isClientInquiry', 'propertyId'));
    }
    
    /**
     * Send message from owner to admin or client
     */
    public function sendMessage(Request $request)
    {
        try {
            // Validate the message
            $request->validate([
                'message' => 'required|string|max:1000',
                'admin_name' => 'required|string'
            ]);
            
            $ownerEmail = $request->session()->get('user_email');
            
            // Get current name from database instead of session
            $user = DB::table('users')->where('email', $ownerEmail)->first();
            $ownerName = $user ? $user->name : $request->session()->get('user_name');
            
            if (!$ownerEmail || !$ownerName) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to send messages.'
                ], 401);
            }
            
            // Ensure the messages table exists
            ChatHelper::ensureTableExists();
            
            // Check if this is a reply to a client inquiry
            // We need to check if this admin_name corresponds to a client inquiry
            // by looking at the conversations we have in the database
            $isClientInquiry = false;
            $clientName = null;
            
            // Get the owner's user_id
            $owner = DB::table('users')->where('email', $ownerEmail)->first();
            
            if ($owner) {
                // Get client inquiries to check if this admin_name matches a client
                $clientInquiries = DB::table('messages')
                    ->select('name as client_name')
                    ->where('user_id', $owner->user_id)
                    ->where('sender_type', 'client')
                    ->groupBy('name')
                    ->get();
                    
                foreach ($clientInquiries as $inquiry) {
                    if ($request->admin_name === $inquiry->client_name) {
                        $isClientInquiry = true;
                        $clientName = $inquiry->client_name;
                        break;
                    }
                }
            }
            
            if ($isClientInquiry) {
                // Get client email from messages table
                $clientMessage = DB::table('messages')
                    ->where('user_id', $owner->user_id)
                    ->where('name', $clientName)
                    ->where('sender_type', 'client')
                    ->first();
                
                if ($clientMessage) {
                    // Save owner's reply to the client
                    $data = [
                        'user_id' => $clientMessage->user_id, // Owner's user_id
                        'name' => $clientName, // Client's name
                        'message' => $request->message,
                        'sender_type' => 'owner_reply_to_client',
                        'is_read' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    
                    // Add property_id if provided or available in the original message
                    if ($request->has('property_id') && $request->property_id) {
                        $data['property_id'] = $request->property_id;
                    } elseif (isset($clientMessage->property_id) && $clientMessage->property_id) {
                        $data['property_id'] = $clientMessage->property_id;
                    }
                    
                    $success = DB::table('messages')->insert($data);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Client inquiry not found.'
                    ], 404);
                }
            } else {
                // Send the message with admin_name specified
                // Get admin email from users table
                $adminUser = DB::table('users')
                    ->where('name', $request->admin_name)
                    ->where(function($query) {
                        $query->where('role', 'admin')
                              ->orWhere('role', 'admin_support');
                    })
                    ->first();
                
                if (!$adminUser) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Admin user not found.'
                    ], 404);
                }
                
                // Use ChatHelper method to send message
                $success = ChatHelper::sendOwnerMessage($ownerEmail, $ownerName, $adminUser->name, $request->message);
            }
            
            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'Message sent successfully',
                    'data' => [
                        'message' => $request->message,
                        'name' => $ownerName,
                        'sender_name' => $ownerName,
                        'created_at' => now()->format('M j, Y g:i A'),
                        'sender_type' => $isClientInquiry ? 'owner_reply_to_client' : 'owner',
                        'is_client_inquiry' => $isClientInquiry
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send message'
                ], 500);
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Message and admin selection are required',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Owner chat send message error: ' . $e->getMessage(), [
                'owner_email' => $request->session()->get('user_email'),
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
     * Get notifications for owner
     */
    public function getNotifications(Request $request)
    {
        try {
            $ownerEmail = $request->session()->get('user_email');
            
            if (!$ownerEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to view notifications.'
                ], 401);
            }
            
            // Get user ID from email
            $user = DB::table('users')->where('email', $ownerEmail)->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }
            
            $notifications = NotificationHelper::getUserNotifications($user->user_id, 10);
            $unreadCount = NotificationHelper::getUnreadCount($user->user_id);
            
            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get notifications error: ' . $e->getMessage(), [
                'owner_email' => $request->session()->get('user_email'),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching notifications'
            ], 500);
        }
    }
    
    /**
     * Mark notification as read
     */
    public function markNotificationAsRead(Request $request, $notificationId)
    {
        try {
            $ownerEmail = $request->session()->get('user_email');
            
            if (!$ownerEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to manage notifications.'
                ], 401);
            }
            
            // Get user ID from email
            $user = DB::table('users')->where('email', $ownerEmail)->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }
            
            // Verify notification belongs to this user
            $notification = DB::table('notifications')
                ->where('notification_id', $notificationId)
                ->where('user_id', $user->user_id)
                ->first();
                
            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found or does not belong to you'
                ], 404);
            }
            
            NotificationHelper::markAsRead($notificationId);
            
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Mark notification as read error: ' . $e->getMessage(), [
                'notification_id' => $notificationId,
                'owner_email' => $request->session()->get('user_email'),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating notification'
            ], 500);
        }
    }
    
    /**
     * Mark all notifications as read
     */
    public function markAllNotificationsAsRead(Request $request)
    {
        try {
            $ownerEmail = $request->session()->get('user_email');
            
            if (!$ownerEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to manage notifications.'
                ], 401);
            }
            
            // Get user ID from email
            $user = DB::table('users')->where('email', $ownerEmail)->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }
            
            NotificationHelper::markAllAsRead($user->user_id);
            
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Mark all notifications as read error: ' . $e->getMessage(), [
                'owner_email' => $request->session()->get('user_email'),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating notifications'
            ], 500);
        }
    }
    
    /**
     * Show owner user details page
     */
    public function OwnerUserDetails(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        $ownerEmail = $request->session()->get('user_email');
        
        // If no user ID in session, redirect to login
        if (!$userId || !$ownerEmail) {
            return redirect()->route('login');
        }
        
        // Fetch user data from database
        $userData = DB::table('users')->where('user_id', $userId)->first();
        
        // If user not found, redirect to login
        if (!$userData) {
            return redirect()->route('login');
        }
        
        $user = [
            'id'    => $userData->user_id,
            'name'  => $userData->name,
            'email' => $userData->email,
            'role'  => $userData->role,
            'profile_picture' => $userData->profile_picture ? $this->getImageUrl($userData->profile_picture) : null,
            'contact_number' => $userData->contact_number,
            'gcash_qr_code' => $userData->gcash_qr_code ? $this->getImageUrl($userData->gcash_qr_code) : null,
            'gcash_account_name' => $userData->gcash_name,
            'gcash_account_number' => $userData->gcash_number
        ];
        
        return view('Owner.userdetails', compact('user'));
    }
    
    /**
     * Update owner profile information
     */
    public function updateOwnerProfile(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // If no user ID in session, redirect to login
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'User not authenticated.'], 401);
        }
        
        // Handle JSON data
        if ($request->isJson()) {
            $inputData = $request->json()->all();
        } else {
            $inputData = $request->all();
        }
        
        // Validate the request data
        $validatedData = [
            'firstName' => $inputData['firstName'] ?? '',
            'lastName' => $inputData['lastName'] ?? '',
            'phone' => $inputData['phone'] ?? null,
            'gcash_account_name' => $inputData['gcash_account_name'] ?? null,
            'gcash_account_number' => $inputData['gcash_account_number'] ?? null,
        ];
        
        // Manual validation since we're handling both JSON and form data
        if (empty($validatedData['firstName']) || empty($validatedData['lastName'])) {
            return response()->json([
                'success' => false, 
                'message' => 'First name and last name are required.'
            ], 422);
        }
        
        try {
            // Combine first and last name
            $fullName = $validatedData['firstName'] . ' ' . $validatedData['lastName'];
            
            // Handle avatar upload if provided
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                // Create directory if it doesn't exist
                $avatarDirectory = storage_path('app/public/landlord_details/profile_pictures');
                if (!file_exists($avatarDirectory)) {
                    mkdir($avatarDirectory, 0755, true);
                }
                $file->move($avatarDirectory, $filename);
                $avatarPath = 'landlord_details/profile_pictures/' . $filename;
            }
            
            // Handle GCash QR code upload if provided
            $gcashQrCodePath = null;
            if ($request->hasFile('gcash_qr_code')) {
                $file = $request->file('gcash_qr_code');
                $filename = time() . '_' . uniqid() . '_gcash_qr.' . $file->getClientOriginalExtension();
                // Create directory if it doesn't exist
                $qrCodeDirectory = storage_path('app/public/landlord_details/gcash_qr_codes');
                if (!file_exists($qrCodeDirectory)) {
                    mkdir($qrCodeDirectory, 0755, true);
                }
                $file->move($qrCodeDirectory, $filename);
                $gcashQrCodePath = 'landlord_details/gcash_qr_codes/' . $filename;
            }
            
            // Prepare update data
            $updateData = [
                'name' => $fullName,
                'contact_number' => $validatedData['phone'],
                'gcash_name' => $validatedData['gcash_account_name'] ?? null,
                'gcash_number' => $validatedData['gcash_account_number'] ?? null,
                'updated_at' => now()
            ];
            
            // Add avatar to update data if uploaded
            if ($avatarPath) {
                $updateData['profile_picture'] = $avatarPath;
            }
            
            // Add GCash QR code to update data if uploaded
            if ($gcashQrCodePath) {
                $updateData['gcash_qr_code'] = $gcashQrCodePath;
            }
            
            // Update user data in the database
            DB::table('users')
                ->where('user_id', $userId)
                ->update($updateData);
            
            // Update session data
            $request->session()->put('user_name', $fullName);
            
            // If avatar was updated, update session avatar too
            if ($avatarPath) {
                $request->session()->put('user_avatar', $this->getImageUrl($avatarPath));
            }
            
            // Prepare response data
            $responseData = [
                'name' => $fullName,
                'phone' => $validatedData['phone'],
                'gcash_name' => $validatedData['gcash_account_name'] ?? null,
                'gcash_number' => $validatedData['gcash_account_number'] ?? null,
                'profile_picture' => $avatarPath ? $this->getImageUrl($avatarPath) : null
            ];
            
            // Add GCash QR code to response if uploaded
            if ($gcashQrCodePath) {
                $responseData['gcash_qr_code'] = $this->getImageUrl($gcashQrCodePath);
            } else if (isset($updateData['gcash_qr_code'])) {
                $responseData['gcash_qr_code'] = $this->getImageUrl($updateData['gcash_qr_code']);
            }
            
            return response()->json([
                'success' => true, 
                'message' => 'Profile updated successfully!',
                'user' => $responseData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to update profile. Please try again.'
            ], 500);
        }
    }
    
    /**
     * Change owner password
     */
    public function changeOwnerPassword(Request $request)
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
            $user = DB::table('users')->where('user_id', $userId)->first();
            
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
                ->where('user_id', $userId)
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
     * Change user password
     */
    public function changePassword(Request $request)
    {
        try {
            $userId = $request->session()->get('user_id');
            $user = DB::table('users')->where('user_id', $userId)->first();

            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found.'], 404);
            }

            $validatedData = $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8',
                'confirm_password' => 'required|string|same:new_password',
            ]);

            // Check if current password is correct
            if (!Hash::check($validatedData['current_password'], $user->password)) {
                return response()->json(['success' => false, 'message' => 'Current password is incorrect.'], 422);
            }
            
            // Update password
            DB::table('users')
                ->where('user_id', $userId)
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
     * Reject a GCash payment
     */
    public function rejectGcashPayment(Request $request, $applicationId)
    {
        try {
            // Log the request for debugging
            Log::info('Reject GCash Payment Request', [
                'application_id' => $applicationId,
                'user_id' => $request->session()->get('user_id'),
                'session_data' => $request->session()->all()
            ]);
            
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Log user ID
            Log::info('User ID from session', ['user_id' => $userId]);
            
            // Get reason from JSON input
            $input = json_decode($request->getContent(), true);
            $reason = $input['reason'] ?? '';
            
            Log::info('Rejection reason', ['reason' => $reason]);
            
            if (empty($reason)) {
                Log::info('Rejection reason is empty');
                return response()->json([
                    'success' => false,
                    'message' => 'Rejection reason is required.'
                ], 400);
            }
            
            // Get the application with property relationship
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id')
                ->select(
                    'applications.*',
                    'payments.payment_status',
                    'payments.reservation_fee',
                    'payments.gcash_reference_number',
                    'payments.payment_receipt_path',
                    'addproperties.user_id as property_owner_id',
                    'addproperties.apartment as property_name'
                )
                ->where('applications.application_id', $applicationId)
                ->first();
            
            // Log application data
            Log::info('Application data for rejection', ['application' => $application]);
            
            if (!$application) {
                Log::info('Application not found for rejection', ['application_id' => $applicationId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }
            
            // Log property owner data
            Log::info('Property owner data for rejection', [
                'property_user_id' => $application->property_owner_id,
                'session_user_id' => $userId
            ]);
            
            // Check if the property belongs to the owner
            if ($application->property_owner_id != $userId) {
                Log::info('Permission denied for rejection', [
                    'property_user_id' => $application->property_owner_id,
                    'session_user_id' => $userId
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to reject this payment.'
                ], 403);
            }
            
            // Log payment data
            Log::info('Payment data for rejection', [
                'has_gcash_reference' => !empty($application->gcash_reference_number),
                'payment_status' => $application->payment_status
            ]);
            
            // Check if it's a GCash payment pending verification
            if (empty($application->gcash_reference_number) || $application->payment_status !== 'pending_verification') {
                Log::info('Payment cannot be rejected', [
                    'has_gcash_reference' => !empty($application->gcash_reference_number),
                    'payment_status' => $application->payment_status
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'This payment cannot be rejected. Either the GCash reference number is missing or the payment status is not pending verification.'
                ], 400);
            }
            
            // Log before updating application for rejection
            Log::info('Updating application payment status for rejection', [
                'application_id' => $applicationId,
                'current_payment_status' => $application->payment_status
            ]);
            
            // Update payment status to rejected
            DB::table('payments')
                ->where('application_id', $applicationId)
                ->update([
                    'payment_status' => 'rejected',
                    'updated_at' => now()
                ]);
            
            // Update application status to rejected with reason
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'status' => 'rejected',
                    'rejection_reason' => $reason,
                    'updated_at' => now()
                ]);
            
            // Log after updating application for rejection
            Log::info('Application updated successfully for rejection', [
                'application_id' => $applicationId,
                'new_payment_status' => 'rejected',
                'new_status' => 'rejected'
            ]);
            
            // Create notification for client
            $client = DB::table('users')->where('user_id', $application->user_id)->first();
            Log::info('Client data for rejection notification', ['client' => $client]);
            
            if ($client) {
                Log::info('Creating rejection notification for client', [
                    'client_user_id' => $client->user_id,
                    'application_id' => $applicationId,
                    'property_name' => $application->property_name
                ]);
                
                try {
                    \App\Helpers\NotificationHelper::createApplicationPaymentRejectedNotification(
                        $client->user_id,
                        $applicationId,
                        $application->property_name,
                        $reason
                    );
                    Log::info('Rejection notification created successfully');
                } catch (\Exception $e) {
                    Log::error('Error creating rejection notification', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
            
            Log::info('Payment rejection completed successfully', ['application_id' => $applicationId]);
            
            return response()->json([
                'success' => true,
                'message' => 'Payment rejected successfully! The application has been cancelled and the client has been notified.'
            ]);
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error rejecting GCash payment: ' . $e->getMessage(), [
                'application_id' => $applicationId,
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while rejecting the payment. Please try again.'
            ], 500);
        }
    }

    /**
     * Update application status by ID
     */
    public function updateBookingStatus(Request $request, $applicationId)
    {
        try {
            // Validate the request
            $request->validate([
                'status' => 'required|string|in:pending,approved,rejected,For Landlord Review,Active Tenant,Awaiting Landlord Final Approval,completed'
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');

            // Find the application
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->where('applications.application_id', $applicationId)
                ->where('addproperties.user_id', $userId)
                ->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or you do not have permission to update it.'
                ], 404);
            }

            // Update the application status
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'status' => $request->status,
                    'updated_at' => now()
                ]);

            // If the application is approved, make the property unavailable and reject other applications for the same property
            if ($request->status === 'approved') {
                // Make the property unavailable
                DB::table('addproperties')
                    ->where('property_id', $application->property_id)
                    ->update([
                        'status' => 'unavailable',
                        'updated_at' => now()
                    ]);

                // Reject all other pending applications for the same property with reason "Unit Already Taken"
                $rejectData = [
                    'status' => 'rejected',
                    'updated_at' => now()
                ];

                // Check if rejection_reason column exists before adding it to update data
                if (Schema::hasColumn('applications', 'rejection_reason')) {
                    $rejectData['rejection_reason'] = 'Unit Already Taken';
                }

                DB::table('applications')
                    ->where('property_id', $application->property_id)
                    ->where('application_id', '!=', $applicationId)
                    ->where('status', '!=', 'rejected') // Only update non-rejected applications
                    ->update($rejectData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Application status updated successfully.',
                'status' => $request->status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the application status.'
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
            strpos($path, 'contract_signature/landlord_signature/') !== false) {
            // For payment receipts, return as-is since they're already in the correct public path
            if (strpos($path, 'storage/application/payment_receipt/') !== false) {
                return '/' . $path;
            }
            // For visit requests, landlord signatures and other paths, use the storage path
            return '/storage/' . $path;        }
        
        // For other paths, use asset helper
        return asset($path);
    }
    /**
     * Update application status by ID
     */
    public function updateApplicationStatus(Request $request, $applicationId)
    {
        try {
            // Validate the request
            $request->validate([
                'status' => 'required|string|in:pending,approved,rejected,For Landlord Review,Active Tenant,Awaiting Landlord Final Approval'
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');

            // Find the application
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->where('applications.application_id', $applicationId)
                ->where('addproperties.user_id', $userId)
                ->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or you do not have permission to update it.'
                ], 404);
            }

            // Prepare update data
            $updateData = [
                'status' => $request->status,
                'updated_at' => now()
            ];

            // Update the application status
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update($updateData);

            // If the application is approved, make the property unavailable and reject other applications for the same property
            if ($request->status === 'approved') {
                // Make the property unavailable
                DB::table('addproperties')
                    ->where('property_id', $application->property_id)
                    ->update([
                        'status' => 'unavailable',
                        'updated_at' => now()
                    ]);

                // Reject all other pending applications for the same property with reason "Unit Already Taken"
                $rejectData = [
                    'status' => 'rejected',
                    'updated_at' => now()
                ];

                // Check if rejection_reason column exists before adding it to update data
                if (Schema::hasColumn('applications', 'rejection_reason')) {
                    $rejectData['rejection_reason'] = 'Unit Already Taken';
                }

                DB::table('applications')
                    ->where('property_id', $application->property_id)
                    ->where('application_id', '!=', $applicationId)
                    ->where('status', '!=', 'rejected') // Only update non-rejected applications
                    ->update($rejectData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Application status updated successfully.',
                'status' => $request->status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the application status.'
            ], 500);
        }
    }

    /**
     * Get application details by ID
     */
    public function getApplicationDetails(Request $request, $applicationId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Build the query with conditional selection of rejection_reason
            $query = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
                ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id') // Join with payments table
                ->select(
                    'applications.application_id',
                    'applications.user_id',
                    'applications.property_id',
                    'payments.payment_receipt_path', // Get from payments table instead of applications
                    'payments.gcash_reference_number', // Get from payments table instead of applications
                    'applications.status',
                    'applications.created_at',
                    'payments.reservation_fee', // Get from payments table instead of applications
                 
                    'applications.move_in_date',
                    'applications.number_of_occupants',
                    'applications.contract_duration',
                    'applications.valid_id_path',
                    'applications.income_document_path',
                    'applications.income_document_type',
                    'applications.message_to_landlord',
                    'applications.rejection_reason', // Always include this field
                    'applications.tenant_signature', // Include tenant signature
                    'applications.landlord_signature', // Include landlord signature
                    'applications.signature_type', // Include signature type
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.rental_type as rental_type',
                    'addproperties.price as total_amount', // Add property price as total_amount for contract calculation
                    'addproperties.user_id as landlord_user_id', // Include landlord user ID for verification
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_profile_phone'
                )
                ->where('applications.application_id', $applicationId)
                ->where('addproperties.user_id', $userId); // Ensure the property belongs to this landlord

            // Execute the query
            $application = $query->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or you do not have permission to view it.'
                ], 404);
            }

            // Format image paths
            if ($application->valid_id_path) {
                $application->valid_id_path = $this->formatImagePath($application->valid_id_path);
            }
            
            if ($application->income_document_path) {
                $application->income_document_path = $this->formatImagePath($application->income_document_path);
            }
            
            if ($application->payment_receipt_path) {
                $application->payment_receipt_path = $this->formatImagePath($application->payment_receipt_path);
            }
            
            if ($application->landlord_signature) {
                $application->landlord_signature = $this->formatImagePath($application->landlord_signature);
            }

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
     * Delete a completed rental
     */
    public function deleteCompletedRental(Request $request, $applicationId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');

            // Find the application
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->where('applications.application_id', $applicationId)
                ->where('addproperties.user_id', $userId)
                ->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or you do not have permission to delete it.'
                ], 404);
            }

            // Check if the application status is completed
            if ($application->status !== 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only completed rentals can be deleted.'
                ], 400);
            }

            // Delete the application
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Completed rental deleted successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the completed rental.'
            ], 500);
        }
    }

    /**
     * Show owner reports page
     */
    public function OwnerReports(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database including avatar
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];

        // Get properties owned by this user
        $properties = DB::table('addproperties')
            ->where('user_id', $userId)
            ->get();
            
        // Calculate total properties
        $totalProperties = $properties->count();

        // Get applications for properties owned by this user
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id')
            ->select(
                'applications.*',
                'payments.payment_status',
                DB::raw("(COALESCE(payments.security_deposit, 0) + COALESCE(payments.reservation_fee, 0) + COALESCE(addproperties.price, 0)) as total_amount"),
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'addproperties.price as price', // Add property price for daily rate calculations
                'clients.name as client_name',
                'clients.email as client_email'
            )
            ->where('addproperties.user_id', $userId)
            ->get();            
        // Calculate total applications
        $totalApplications = $applications->count();
        
        // Calculate active rentals (Active Tenant applications)
        $activeRentals = $applications->where('status', 'Active Tenant')->count();
        
        // Calculate total revenue from PAID applications (matching Admin approach)
        $totalRevenue = $applications->where('payment_status', 'paid')->sum('total_amount');        
        // Calculate monthly revenue for the past 6 months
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
        // Calculate occupancy data (simplified)
        $occupancyData = [];
        foreach ($properties as $property) {
            $propertyApplications = $applications->filter(function ($application) use ($property) {
                return $application->property_id == $property->property_id;
            });
            
            $activeApplications = $propertyApplications->where('status', 'Active Tenant')->count();
            $totalPropertyApplications = $propertyApplications->count();
            
            $occupancyRate = $totalPropertyApplications > 0 ? round(($activeApplications / $totalPropertyApplications) * 100, 2) : 0;
            
            $occupancyData[] = [
                'property_name' => $property->apartment,
                'occupancy_rate' => $occupancyRate
            ];
        }
        
        // Calculate status distribution
        $statusDistribution = [
            'Pending for Admin Review' => $applications->where('status', 'Pending for Admin Review')->count(),
            'approved' => $applications->where('status', 'approved')->count(),
            'For Landlord Review' => $applications->where('status', 'For Landlord Review')->count(),
            'Awaiting Landlord Final Approval' => $applications->where('status', 'Awaiting Landlord Final Approval')->count(),
            'Active Tenant' => $applications->where('status', 'Active Tenant')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
            'completed' => $applications->where('status', 'completed')->count()
        ];
        
        // Calculate top performing properties by revenue (from PAID applications)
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

        return view('Owner.reports', compact(
            'userData', 
            'properties', 
            'applications', 
            'totalProperties', 
            'totalApplications', 
            'activeRentals', 
            'totalRevenue', 
            'monthlyRevenue', 
            'occupancyData', 
            'statusDistribution', 
            'topProperties'
        ));
    }
    /**
     * Check if owner has GCash details
     */
    public function checkGcashDetails(Request $request)
    {
        try {
            $ownerEmail = $request->session()->get('user_email');
            $userId = $request->session()->get('user_id');
            
            if (!$ownerEmail && !$userId) {
                return response()->json([
                    'success' => false,
                    'has_gcash' => false,
                    'message' => 'User not authenticated'
                ]);
            }
            
            // Try to find user by email first, then by user_id
            $owner = null;
            if ($ownerEmail) {
                $owner = DB::table('users')->where('email', $ownerEmail)->first();
            }
            
            if (!$owner && $userId) {
                $owner = DB::table('users')->where('user_id', $userId)->first();
            }
            
            if (!$owner) {
                return response()->json([
                    'success' => false,
                    'has_gcash' => false,
                    'message' => 'User not found'
                ]);
            }
            
            // Check GCash details with trimming to handle whitespace
            $hasGcash = !empty(trim($owner->gcash_name ?? '')) && !empty(trim($owner->gcash_number ?? ''));
            
            return response()->json([
                'success' => true,
                'has_gcash' => $hasGcash,
                'message' => $hasGcash ? 'GCash details are set up' : 'GCash details are missing',
                'debug' => [
                    'gcash_account_name' => $owner->gcash_name,
                    'gcash_account_number' => $owner->gcash_number,
                    'name_length' => strlen(trim($owner->gcash_name ?? '')),
                    'number_length' => strlen(trim($owner->gcash_number ?? ''))
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'has_gcash' => false,
                'message' => 'An error occurred while checking GCash details: ' . $e->getMessage()
            ], 500);
        }
    }


    
    /**
     * Display GCash payment details for the owner
     */
    public function gcashPaymentDetails(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Fetch user data from database including GCash details
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
            'gcash_account_name' => $user ? $user->gcash_name : null,
            'gcash_account_number' => $user ? $user->gcash_number : null,
            'gcash_qr_code' => $user && $user->gcash_qr_code ? asset($user->gcash_qr_code) : null,
        ];
        
        // Get applications with GCash payments pending verification for this owner's properties
        $applications = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'applications.user_id', '=', 'clients.user_id')
            ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id')
            ->select(
                'applications.*',
                'payments.payment_status',
                'payments.security_deposit',
                'payments.reservation_fee',
                'payments.gcash_reference_number',
                'payments.payment_receipt_path',
                'addproperties.apartment as property_name',
                'addproperties.price as price',
                'clients.name as client_name',
                'clients.email as client_email'
            )
            ->where('addproperties.user_id', $userId)
            ->whereIn('payments.payment_status', ['pending_verification', 'landlord confirmation'])
            ->whereNotNull('payments.gcash_reference_number')
            ->orderBy('applications.created_at', 'desc')
            ->get();
            
        // Get payment history for this owner's properties
        $paymentHistory = $this->getPaymentHistory($userId);
        
        return view('Owner.gcash-payment-details', compact('userData', 'user', 'applications', 'paymentHistory'));
    }

    /**
     * Get payment history for owner's properties
     */
    private function getPaymentHistory($userId)
    {
        // Get paid applications for this owner's properties (using actual payment amounts from payments table)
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
            ->where('addproperties.user_id', $userId)
            ->where('payments.payment_status', 'paid')
            ->orderBy('payments.created_at', 'desc')
            ->get();
        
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
            ->where('addproperties.user_id', $userId)
            ->whereNotNull('payments.payment_receipt_path')
            ->where('payments.payment_status', '!=', 'paid')
            ->orderBy('payments.created_at', 'desc')
            ->get();
        
        // Combine all payments
        $allPayments = $paidApplications->merge($receiptApplications)->sortByDesc('payment_date');
        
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

    /**
     * Verify a GCash payment
     */
    public function verifyGcashPayment(Request $request, $applicationId)
    {
        try {
            // Log the request for debugging
            Log::info('Verify GCash Payment Request', [
                'application_id' => $applicationId,
                'user_id' => $request->session()->get('user_id'),
                'session_data' => $request->session()->all()
            ]);
            
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Log user ID
            Log::info('User ID from session', ['user_id' => $userId]);
            
            // Get the application with property relationship
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id')
                ->select(
                    'applications.*',
                    'payments.payment_status',
                    'payments.reservation_fee',
                    'payments.gcash_reference_number',
                    'payments.payment_receipt_path',
                    'addproperties.user_id as property_owner_id',
                    'addproperties.apartment as property_name'
                )
                ->where('applications.application_id', $applicationId)
                ->first();
            
            // Log application data
            Log::info('Application data', ['application' => $application]);
            
            if (!$application) {
                Log::info('Application not found', ['application_id' => $applicationId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }
            
            // Log property owner data
            Log::info('Property owner data', [
                'property_user_id' => $application->property_owner_id,
                'session_user_id' => $userId
            ]);
            
            // Check if the property belongs to the owner
            if ($application->property_owner_id != $userId) {
                Log::info('Permission denied', [
                    'property_user_id' => $application->property_owner_id,
                    'session_user_id' => $userId
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to verify this payment.'
                ], 403);
            }
            
            // Log payment data
            Log::info('Payment data', [
                'payment_status' => $application->payment_status
            ]);
            
            // Check if it's a GCash payment pending verification
            if (empty($application->gcash_reference_number) || $application->payment_status !== 'pending_verification') {
                Log::info('Payment cannot be verified', [
                    'has_gcash_reference' => !empty($application->gcash_reference_number),
                    'payment_status' => $application->payment_status
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'This payment cannot be verified. Either the GCash reference number is missing or the payment status is not pending verification.'
                ], 400);
            }
            
            // Log before updating application
            Log::info('Updating application payment status', [
                'application_id' => $applicationId,
                'current_payment_status' => $application->payment_status
            ]);
            
            // Update payment status to paid
            DB::table('payments')
                ->where('application_id', $applicationId)
                ->update([
                    'payment_status' => 'paid',
                    'updated_at' => now()
                ]);
            
            // Update application status to Awaiting Landlord Final Approval
            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'status' => 'Awaiting Landlord Final Approval',
                    'updated_at' => now()
                ]);
            
            // Log after updating application
            Log::info('Application updated successfully', [
                'application_id' => $applicationId,
                'new_payment_status' => 'paid',
                'new_status' => 'Awaiting Landlord Final Approval'
            ]);
            
            // Create notification for client
            $client = DB::table('users')->where('user_id', $application->user_id)->first();
            Log::info('Client data for notification', ['client' => $client]);
            
            if ($client) {
                Log::info('Creating notification for client', [
                    'client_user_id' => $client->user_id,
                    'application_id' => $applicationId,
                    'property_name' => $application->property_name
                ]);
                
                try {
                    \App\Helpers\NotificationHelper::createApplicationPaymentVerifiedNotification(
                        $client->user_id,
                        $applicationId,
                        $application->property_name
                    );
                    Log::info('Notification created successfully');
                } catch (\Exception $e) {
                    Log::error('Error creating notification', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
            
            Log::info('Payment verification completed successfully', ['application_id' => $applicationId]);
            
            return response()->json([
                'success' => true,
                'message' => 'paid successfully! The application is now awaiting your final approval.'
            ]);
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error verifying GCash payment: ' . $e->getMessage(), [
                'application_id' => $applicationId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify payment. Please try again later.'
            ]);
        }
    }

    /**
     * Confirm a GCash payment (landlord confirmation -> paid)
     */
   public function confirmGcashPayment(Request $request, $applicationId)
{
    try {

        Log::info('Confirm GCash Payment Request', [
            'application_id' => $applicationId,
            'user_id' => $request->session()->get('user_id'),
            'session_data' => $request->session()->all()
        ]);

        $userId = $request->session()->get('user_id');

        Log::info('User ID from session', ['user_id' => $userId]);

        // 🔥 FIX: GET LATEST PAYMENT ROW ONLY
        $application = DB::table('applications')
            ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
            ->leftJoin('payments', 'applications.application_id', '=', 'payments.application_id')
            ->select(
                'applications.*',
                'payments.payment_id',
                'payments.payment_status',
                'payments.security_deposit',
                'payments.reservation_fee',
                'payments.gcash_reference_number',
                'payments.payment_receipt_path',
                'addproperties.user_id as property_owner_id',
                'addproperties.apartment as property_name'
            )
            ->where('applications.application_id', $applicationId)
            ->orderBy('payments.payment_id', 'DESC') // 👈 MOST IMPORTANT FIX
            ->first();

        Log::info('Application data for confirmation', ['application' => $application]);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found.'
            ], 404);
        }

        Log::info('Property owner data for confirmation', [
            'property_user_id' => $application->property_owner_id,
            'session_user_id' => $userId
        ]);

        // Only the property owner can confirm
        if ($application->property_owner_id != $userId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to confirm this payment.'
            ], 403);
        }

        Log::info('Payment data for confirmation', [
            'payment_status' => $application->payment_status
        ]);

        // Must be "landlord confirmation"
        if ($application->payment_status !== 'landlord confirmation') {
            return response()->json([
                'success' => false,
                'message' => 'This payment cannot be confirmed. The payment status is not "landlord confirmation".'
            ], 400);
        }

        Log::info('Updating payment status to paid', [
            'payment_id' => $application->payment_id
        ]);

           DB::table('applications')
            ->where('application_id', $applicationId)
            ->where('status', '!=', 'Active Tenant')
            ->update([
                'status' => 'Payment Verified',
                'updated_at' => now()
            ]);


        DB::table('payments')
            ->where('payment_id', $application->payment_id)
            ->update([
                'payment_status' => 'paid',
                'updated_at' => now()
            ]);

        // Update application ONLY if not Active Tenant
        DB::table('applications')
            ->where('application_id', $applicationId)
            ->where('status', '!=', 'Active Tenant')
            ->update([
                'status' => 'Payment Verified',
                'updated_at' => now()
            ]);

        // Update ONLY Pending admin remittance records for this application to 'paid' status
        // Note: admin_remittance table uses application_id as the payment_id field
        DB::table('admin_remittance')
            ->where('payment_type', 'application')
            ->where('payment_id', $applicationId) // Use applicationId, not payment_id from payments table
            ->where('status', 'Pending') // Only update Pending records, not already paid ones
            ->update([
                'status' => 'paid',
                'updated_at' => now()
            ]);

        Log::info('Payment confirmation completed successfully', [
            'application_id' => $applicationId
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment status updated to paid successfully!'
        ]);

    } catch (\Exception $e) {

        Log::error('Error confirming GCash payment: ' . $e->getMessage(), [
            'application_id' => $applicationId,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to confirm payment. Please try again later.'
        ]);
    }
}


    /**
     * Send automatic rental completion message to client
     */
    private function sendRentalCompletionMessage($booking)
    {
        try {
            // Get owner information
            $owner = DB::table('users')->where('user_id', $booking->owner_id)->first();
            if (!$owner) {
                return false;
            }
            
            // Get client information
            $client = DB::table('users')->where('user_id', $booking->client_id)->first();
            if (!$client) {
                return false;
            }
            
            // Get property name
            $propertyName = $booking->property_name ?? ($booking->property->apartment ?? 'the property');
            
            // Create the automatic message with plain text
            $message = "Hello {$client->name},\n\n" .
                      "We're writing to inform you that your rental for \"{$propertyName}\" has been completed.\n\n" .
                      "If you'd like to continue renting this property, please check your account for renting requests.\n\n" .
                      "If you have any questions or need assistance, please don't hesitate to reach out.\n\n" .
                      "Thank you for choosing our property management service!";
            
            // Ensure the messages table exists
            ChatHelper::ensureTableExists();
            
            // Save the automatic message to the client
            $data = [
                'user_id' => $owner->user_id, // Owner's user_id
                'name' => $client->name, // Client's name
                'message' => $message,
                'sender_type' => 'owner_reply_to_client',
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
                'property_id' => $booking->property_id
            ];
            
            return DB::table('messages')->insert($data);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error sending rental completion message: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Display the visit request management page for owners
     */
    public function OwnerRequestVisit(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Get all visit requests for properties owned by this user with related property and client information
        // Show requests with 'for landlord review', 'approved', and 'completed' statuses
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
            ->where('addproperties.user_id', $userId)
            ->whereIn('visit_requests.status', ['for landlord review', 'approved', 'completed', 'rejected'])
            ->orderBy('visit_requests.created_at', 'asc')
            ->get();

        // Get user data
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->profile_picture : null,
        ];

        return view('Owner.request_visit', compact('visitRequests', 'userData'));
    }
    
    /**
     * Get detailed visit request information for owner
     */
    public function getOwnerVisitRequestDetails(Request $request, $requestId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Find the visit request with related data that belongs to owner's properties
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
                    'addproperties.price as price',
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_profile_phone'
                )
                ->where('visit_requests.visit_request_id', $requestId)
                ->where('addproperties.user_id', $userId)
                ->first();

            if (!$visitRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Visit request not found or unauthorized.'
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
    
    /**
     * Update visit request status for owner
     */
   public function updateOwnerVisitRequestStatus(Request $request, $requestId)
{
    try {
        // Get owner ID
        $userId = $request->session()->get('user_id');

        // Validate status
        $request->validate([
            'status' => 'required|string|in:for landlord review,approved,rejected,completed'
        ]);

        // Get the visit request owned by the landlord
        $visitRequest = DB::table('visit_requests')
            ->join('addproperties', 'visit_requests.property_id', '=', 'addproperties.property_id')
            ->where('visit_requests.visit_request_id', $requestId)
            ->where('addproperties.user_id', $userId)
            ->select('visit_requests.*')
            ->first();

        if (!$visitRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Visit request not found or unauthorized.'
            ], 404);
        }

        // Update the selected request status
        DB::table('visit_requests')
            ->where('visit_request_id', $requestId)
            ->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($request->status === 'approved') {

            $duplicateRequests = DB::table('visit_requests')
                ->join('addproperties', 'visit_requests.property_id', '=', 'addproperties.property_id')
                ->where('visit_requests.property_id', $visitRequest->property_id)
                ->where('visit_requests.preferred_date', $visitRequest->preferred_date)
                ->where('visit_requests.visit_request_id', '!=', $requestId)
                ->whereIn('visit_requests.status', ['pending', 'for landlord review'])
                ->where('addproperties.user_id', $userId)
                ->select('visit_requests.visit_request_id')
                ->get();

            foreach ($duplicateRequests as $duplicate) {
                DB::table('visit_requests')
                    ->where('visit_request_id', $duplicate->visit_request_id)
                    ->update([
                        'status' => 'rejected',
                        'rejection_notes' => 'Sorry, the selected date is no longer available. Someone has already booked that schedule, so overlapping reservations are not allowed. Please choose another available date. Thank you for your understanding',
                        'updated_at' => now()
                    ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Visit request status updated successfully.',
            'status' => $request->status,
            'status_text' => $this->getOwnerVisitRequestStatusText($request->status)
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while updating visit request status.',
            'error' => $e->getMessage()
        ], 500);
    }
}
 
    /**
     * Helper function to get status text for owner visit requests
     */
    private function getOwnerVisitRequestStatusText($status) {
        $statusTexts = [
            'pending' => 'Pending',
            'for landlord review' => 'For Landlord Review',
            'approved' => 'Approved',
            'completed' => 'Completed',
            'rejected' => 'Rejected'
        ];
        return $statusTexts[$status] ?? ucfirst($status);
    }

    /**
     * Display owner report problem page
     */
    public function reportproblem(Request $request)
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

        // Get all properties owned by this landlord
        $properties = DB::table('addproperties')
            ->where('user_id', $userId)
            ->pluck('property_id')
            ->toArray();

        // Get all problem reports for properties owned by this landlord
        $reports = DB::table('report_problem')
            ->leftJoin('addproperties', 'report_problem.property_id', '=', 'addproperties.property_id')
            ->leftJoin('applications', 'report_problem.application_id', '=', 'applications.application_id')
            ->leftJoin('users as clients', 'report_problem.user_id', '=', 'clients.user_id')
            ->whereIn('report_problem.property_id', $properties)
            ->select(
                'report_problem.report_id',
                'report_problem.title',
                'report_problem.description',
                'report_problem.status',
                'report_problem.created_at',
                'addproperties.apartment as property_name',
                'clients.name as client_name',
                'applications.application_id'
            )
            ->orderBy('report_problem.created_at', 'desc')
            ->get();

        return view('owner.reportproblem', compact('user', 'reports'));
    }

    /**
     * Dismiss property notification badge
     */
    public function dismissPropertyNotification(Request $request)
    {
        try {
            // Only update session if we're actually on the properties page
            if ($request->has('mark_as_viewed') && $request->input('mark_as_viewed') === true) {
                // Store in session that the user has viewed their properties
                session()->put('properties_last_viewed', now());
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Property notification processed'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process notification'
            ], 500);
        }
    }

    /**
     * Get report details for owner
     */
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
            // Get all properties owned by this landlord
            $properties = DB::table('addproperties')
                ->where('user_id', $userId)
                ->pluck('property_id')
                ->toArray();

            // Fetch the report for properties owned by the landlord
            $report = DB::table('report_problem')
                ->leftJoin('addproperties', 'report_problem.property_id', '=', 'addproperties.property_id')
                ->leftJoin('applications', 'report_problem.application_id', '=', 'applications.application_id')
                ->leftJoin('users as clients', 'report_problem.user_id', '=', 'clients.user_id')
                ->whereIn('report_problem.property_id', $properties)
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
                    'clients.name as client_name',
                    'applications.application_id'
                )
                ->first();
                
            // If report not found
            if (!$report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Report not found.'
                ], 404);
            }

            // Add full URL for image
            if ($report->image_path) {
                // For paths starting with report_issue, use storage path
                if (strpos($report->image_path, 'report_issue/') === 0) {
                    $report->image_url = asset('storage/' . $report->image_path);
                } else {
                    $report->image_url = asset($report->image_path);
                }
            }

            // Add full URL for video
            if ($report->video_path) {
                // For paths starting with report_issue, use storage path
                if (strpos($report->video_path, 'report_issue/') === 0) {
                    $report->video_url = asset('storage/' . $report->video_path);
                } else {
                    $report->video_url = asset($report->video_path);
                }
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

    /**
     * Update report status
     */
    public function updateReportStatus(Request $request, $reportId)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to update this report.'
            ], 401);
        }

        try {
            // Get the status from the request (either from JSON body or form data)
            $status = $request->input('status');
            
            // Validate the status
            if (!$status || !in_array($status, ['in_progress', 'resolved', 'rejected'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid status provided.'
                ], 400);
            }

            // Get all properties owned by this landlord
            $properties = DB::table('addproperties')
                ->where('user_id', $userId)
                ->pluck('property_id')
                ->toArray();

            // Check if the report belongs to a property owned by the landlord
            $report = DB::table('report_problem')
                ->whereIn('property_id', $properties)
                ->where('report_id', $reportId)
                ->first();

            if (!$report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Report not found or you do not have permission to update it.'
                ], 404);
            }

            // Update the report status
            DB::table('report_problem')
                ->where('report_id', $reportId)
                ->update([
                    'status' => $status,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Report status updated successfully.',
                'status' => $status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating report status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save landlord signature for a contract
     *
     * @param Request $request
     * @param string $applicationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveLandlordSignature(Request $request, $applicationId)
    {
        try {
            // Validate request
            $request->validate([
                'signature' => 'required|string',
                'signature_type' => 'required|string'
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');

            // Check if application exists and belongs to this landlord
            $application = DB::table('applications')
                ->join('addproperties', 'applications.property_id', '=', 'addproperties.property_id')
                ->where('applications.application_id', $applicationId)
                ->where('addproperties.user_id', $userId)
                ->select('applications.*')
                ->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or you do not have permission to access it.'
                ], 404);
            }

            // Process signature data
            $signatureData = $request->input('signature');
            $signatureType = $request->input('signature_type');

            // Define the directory for landlord signatures
            $signatureDirectory = storage_path('app/public/contract_signature/landlord_signature');

            // Create directory if it doesn't exist
            if (!file_exists($signatureDirectory)) {
                mkdir($signatureDirectory, 0755, true);
            }

            // Generate filename
            $filename = 'landlord_signature_' . $applicationId . '_' . time() . '.png';
            $fullPath = $signatureDirectory . '/' . $filename;

            // Decode and save the signature data
            if (strpos($signatureData, 'data:image/png;base64,') === 0) {
                $imageData = substr($signatureData, strlen('data:image/png;base64,'));
                $decodedData = base64_decode($imageData);
                file_put_contents($fullPath, $decodedData);
            } else {
                // Handle case where data is already base64 encoded
                $decodedData = base64_decode($signatureData);
                file_put_contents($fullPath, $decodedData);
            }

            // Save signature path to database and update status to Active Tenant
            $signaturePath = 'contract_signature/landlord_signature/' . $filename;

            DB::table('applications')
                ->where('application_id', $applicationId)
                ->update([
                    'landlord_signature' => $signaturePath,
                    'status' => 'Active Tenant',
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Landlord signature saved successfully.',
                'signature_path' => $signaturePath
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error saving landlord signature: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving the signature: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Export contract as PDF for Active Tenants
     */
    public function exportContractAsPdf(Request $request, $applicationId)
    {
        try {
            Log::info('Owner PDF Export Request - Application ID: ' . $applicationId);
            
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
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
                ->where('p.user_id', $userId) // Ensure the property belongs to this owner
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
                'formatted_move_in_date' => $application->move_in_date ? date('F j, Y', strtotime($application->move_in_date)) : 'N/A',
                'formatted_monthly_rent' => $application->monthly_rent ? '₱' . number_format($application->monthly_rent, 2) : '₱0.00',
                'security_deposit' => $application->monthly_rent ? '₱' . number_format($application->monthly_rent, 2) : '₱0.00',
                'reservation_fee' => $application->monthly_rent ? '₱' . number_format($application->monthly_rent * 0.15, 2) : '₱0.00',
                'total_amount' => $application->monthly_rent ? '₱' . number_format(($application->monthly_rent * 2) + ($application->monthly_rent * 0.15), 2) : '₱0.00'
            ];
            
            Log::info('Contract data formatted: ' . json_encode($contractData));
            
            // Generate PDF
            Log::info('Generating PDF for application ID: ' . $applicationId);
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('client.contract_pdf', $contractData)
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
     * Generate proper image URL based on the image path
     *
     * @param string $imagePath
     * @return string|null
     */
    private function getImageUrl($imagePath)
    {
        if (!$imagePath) {
            return null;
        }
        
        // Check if it's already a full URL
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return $imagePath;
        }
        
        // For landlord profile pictures and GCash QR codes, use the correct path
        if (strpos($imagePath, 'landlord_details/profile_pictures/') === 0 ||
            strpos($imagePath, 'landlord_details/gcash_qr_codes/') === 0) {
            return asset('storage/' . $imagePath);
        }
        
        // For other images in landlord_properties directory
        if (strpos($imagePath, 'landlord_properties/') === 0) {
            return asset('storage/' . $imagePath);
        }
        
        // For images in uploads directory (backward compatibility)
        if (strpos($imagePath, 'uploads/') === 0) {
            return asset($imagePath);
        }
        
        // Default case - assume it's in landlord_properties
        return asset('storage/landlord_properties/' . $imagePath);
    }

}
