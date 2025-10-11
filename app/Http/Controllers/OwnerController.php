<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;      
use Illuminate\Support\Facades\Storage;
use App\Helpers\ChatHelper;
use App\Helpers\NotificationHelper;
use App\Models\Booking; // Add this import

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
            'avatar' => $user ? $user->avatar : null,
        ];

        // Get bookings for properties owned by this user
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->select('bookings.*')
            ->where('addproperties.user_id', $userId)
            ->get();

        // Calculate booking statistics
        $activeBookings = $bookings->whereIn('status', ['reserved', 'active'])->count();
        
        $bookingsThisWeek = $bookings->filter(function ($booking) {
            return $booking->created_at >= now()->startOfWeek()->toDateTimeString();
        })->count();

        // Calculate revenue statistics
        $monthlyRevenue = 0;
        $lastMonthRevenue = 0;
        $currentMonth = now()->month;
        $lastMonth = now()->subMonth()->month;
        $currentYear = now()->year;
        $lastMonthYear = now()->subMonth()->year;

        foreach ($bookings as $booking) {
            $bookingDate = \Carbon\Carbon::parse($booking->created_at);
            $bookingMonth = $bookingDate->month;
            $bookingYear = $bookingDate->year;
            
            // For completed bookings, add to revenue
            if ($booking->status === 'completed') {
                if ($bookingMonth == $currentMonth && $bookingYear == $currentYear) {
                    // Current month revenue
                    if (property_exists($booking, 'rental_type') && $booking->rental_type === 'Daily rentals') {
                        // For daily rentals, we need to calculate based on actual stay
                        // This is a simplified calculation - in reality, you might want to check move_in_date and move_out_date
                        $monthlyRevenue += $booking->total_amount; // Using total_amount which should be correctly calculated
                    } else {
                        $monthlyRevenue += $booking->total_amount;
                    }
                } else if ($bookingMonth == $lastMonth && $bookingYear == $lastMonthYear) {
                    // Last month revenue
                    if (property_exists($booking, 'rental_type') && $booking->rental_type === 'Daily rentals') {
                        $lastMonthRevenue += $booking->total_amount;
                    } else {
                        $lastMonthRevenue += $booking->total_amount;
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
        $totalTenants = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users', 'bookings.client_id', '=', 'users.user_id')
            ->where('addproperties.user_id', $userId)
            ->where('bookings.status', 'completed')
            ->distinct('users.user_id')
            ->count('users.user_id');

        $tenantsThisMonth = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users', 'bookings.client_id', '=', 'users.user_id')
            ->where('addproperties.user_id', $userId)
            ->where('bookings.status', 'completed')
            ->whereMonth('bookings.created_at', now()->month)
            ->whereYear('bookings.created_at', now()->year)
            ->distinct('users.user_id')
            ->count('users.user_id');

        return view('Owner.dashboard', compact(
            'properties', 
            'totalProperties', 
            'newThisMonth', 
            'userData',
            'activeBookings',
            'bookingsThisWeek',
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
        
        // Fetch user data from database including avatar
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->avatar : null,
        ];
        
        // Fetch active and completed bookings for properties owned by this user
        $rentals = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
            ->select(
                'bookings.*',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'bookings.contact_number as booking_phone',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type'
            )
            ->where('addproperties.user_id', $userId)
            ->whereIn('bookings.status', ['active', 'completed']) // Show both active and completed rentals
            ->orderBy('bookings.created_at', 'desc')
            ->get();
        
        return view('Owner.rental', compact('userData', 'rentals'));
    }

    public function OwnerBooking(Request $request)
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
            'avatar' => $user ? $user->avatar : null,
        ];

        // Fetch active and completed bookings (rentals) for properties owned by this user
        $rentals = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
            ->select(
                'bookings.*',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'bookings.contact_number as booking_phone',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type'
            )
            ->where('addproperties.user_id', $userId)
            ->whereIn('bookings.status', ['active', 'completed']) // Show both active and completed rentals
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        // Get bookings for properties owned by this user
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'clients.name as client_name',
                'clients.email as client_email',
                'clients.contact_number as client_profile_phone',
                'bookings.contact_number as booking_phone'
            )
            ->where('addproperties.user_id', $userId)
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        // Calculate statistics
        $pendingRequests = $bookings->where('status', 'pending')->count();
        $activeBookings = $bookings->where('status', 'reserved')->count();
        $thisMonth = $bookings->filter(function ($booking) {
            return $booking->created_at >= now()->startOfMonth()->toDateTimeString();
        })->count();
        
        // Calculate occupancy rate (simplified)
        $totalProperties = DB::table('addproperties')
            ->where('user_id', $userId)
            ->count();
        $occupancyRate = $totalProperties > 0 ? round(($activeBookings / $totalProperties) * 100, 0) : 0;
        
        // Get notification count for the owner
        $ownerEmail = $request->session()->get('user_email');
        $notificationCount = NotificationHelper::getUnreadCount($userId);
        
        // Mark all new_booking notifications as read when visiting the bookings page
        NotificationHelper::markTypeAsRead($userId, 'new_booking');

        return view('Owner.booking', compact('userData', 'bookings', 'pendingRequests', 'activeBookings', 'thisMonth', 'occupancyRate', 'notificationCount'));
    }

    public function OwnerProperty(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Implement pagination - load 12 properties per page
        $properties = DB::table('addproperties')
            ->select('*')
            ->where('user_id', $userId)
            ->paginate(12); // Load 12 properties per page
        
        // Process images for each property
        $properties->getCollection()->map(function($property) {
            $property->images = $property->images ? json_decode($property->images, true) : [];
            return $property;
        });

        // Fetch user data from database including avatar
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        $userData = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $user ? $user->avatar : null,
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
                return redirect()->back()->withErrors(['coordinates' => 'Both latitude and longitude must be provided together.'])->withInput();
            }
            
            // If both are null, set default coordinates
            if (!$latitude && !$longitude) {
                $latitude = 8.85;
                $longitude = 125.09;
            }

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Check if owner has GCash details before allowing property creation
            // Check if owner has required GCash information
            if ($userId) {
                $owner = DB::table('users')->where('user_id', $userId)->first();
                
                // Check GCash details with trimming to handle whitespace
                if (!$owner || empty(trim($owner->gcash_account_name ?? '')) || empty(trim($owner->gcash_account_number ?? ''))) {
                    return redirect()->back()->withErrors([
                        'gcash' => 'You must set up your GCash account details in your profile before adding properties. Please update your GCash information in Account Settings.'
                    ])->withInput();
                }
            }

                $images = [];
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $file) {
                        try {
                            $imageName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                            $file->move(public_path('uploads'), $imageName);

                            $images[] = 'uploads/' . $imageName;

                        } catch (\Exception $e) {
                            Log::error('Failed to upload image: ' . $e->getMessage(), [
                                'file' => $e->getFile(),
                                'line' => $e->getLine(),
                                'stack' => $e->getTraceAsString(),
                                'request' => $request->all()
                            ]);
                            return redirect()->back()->withErrors([
                                'images' => 'One or more images failed to upload.'
                            ])->withInput();
                        }
                    }
                }

                $ownerName  = $request->session()->get('user_name');
                $ownerEmail = $request->session()->get('user_email');

                if (!$ownerName || !$ownerEmail) {
                    Log::error('Property store failed: No logged-in user found.', ['request' => $request->all()]);
                    return redirect()->back()->withErrors(['auth' => 'You must be logged in to add a property.'])->withInput();
                }
                
                // Get owner's GCash details to store with property
                $ownerGcashDetails = [
                    'gcash_account_name' => null,
                    'gcash_account_number' => null,
                    'gcash_qr_code' => null
                ];
                
                if ($userId) {
                    $owner = DB::table('users')->where('user_id', $userId)->first();
                    if ($owner) {
                        $ownerGcashDetails['gcash_account_name'] = $owner->gcash_account_name;
                        $ownerGcashDetails['gcash_account_number'] = $owner->gcash_account_number;
                        $ownerGcashDetails['gcash_qr_code'] = $owner->gcash_qr_code;
                    }
                }
                
                // Convert daily rate to monthly rate if rental type is "Daily rentals"
                $price = $request->price;
                if ($request->rental_type === 'Daily rentals') {
                    // Convert daily rate to monthly rate (30 days per month)
                    $price = $request->price * 30;
                }
                
                try {
                    DB::table('addproperties')->insert([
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
                        'gcash_account_name' => $ownerGcashDetails['gcash_account_name'],
                        'gcash_account_number' => $ownerGcashDetails['gcash_account_number'],
                        'gcash_qr_code' => $ownerGcashDetails['gcash_qr_code'],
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
            } catch (\Exception $e) {
                Log::error('Database insert failed: ' . $e->getMessage(), [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'stack' => $e->getTraceAsString(),
                    'request' => $request->all()
                ]);
                return redirect()->back()->withErrors(['error' => 'Failed to save property in database.'])->withInput();
            }

            return redirect()->back()->with('success', 'Property added successfully!');

        } catch (\Illuminate\Validation\ValidationException $ve) {
            Log::warning('Property validation failed', [
                'errors' => $ve->errors(),
                'request' => $request->all()
            ]);
            return redirect()->back()->withErrors($ve->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Unexpected error storing property: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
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
            $request->file('image')->move(public_path('uploads'), $imageName);
            $data['images'] = 'uploads/' . $imageName;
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
            'image'   => isset($imageName) ? asset('uploads/'.$imageName) : null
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
            $destination = public_path('uploads');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
                Log::info('Created uploads directory', ['path' => $destination]);
            }

            $file->move($destination, $filename);
            Log::info('File uploaded successfully', ['filename' => $filename, 'index' => $request->index]);

            // Update the specific image at the given index
            $images[$request->index] = 'uploads/' . $filename;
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
            $destination = public_path('uploads');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
                Log::info('Created uploads directory', ['path' => $destination]);
            }

            $file->move($destination, $filename);
            $newImagePaths[] = 'uploads/' . $filename;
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
        $filePath = public_path('uploads/' . $imageToDelete);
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
            'avatar' => $user ? $user->avatar : null,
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
                        'sender_name' => $ownerName,
                        'created_at' => now()->format('M j, Y g:i A'),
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
            'avatar' => $userData->avatar,
            'contact_number' => $userData->contact_number,
            'gcash_qr_code' => $userData->gcash_qr_code,
            'gcash_account_name' => $userData->gcash_account_name,
            'gcash_account_number' => $userData->gcash_account_number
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
        
        // Validate the request data
        $validatedData = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'gcash_account_name' => 'nullable|string|max:255',
            'gcash_account_number' => 'nullable|string|max:20',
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
            
            // Handle GCash QR code upload if provided
            $gcashQrCodePath = null;
            if ($request->hasFile('gcash_qr_code')) {
                $file = $request->file('gcash_qr_code');
                $filename = time() . '_' . uniqid() . '_gcash_qr.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads'), $filename);
                $gcashQrCodePath = 'uploads/' . $filename;
            }
            
            // Prepare update data
            $updateData = [
                'name' => $fullName,
                'contact_number' => $validatedData['phone'],
                'gcash_account_name' => $validatedData['gcash_account_name'] ?? null,
                'gcash_account_number' => $validatedData['gcash_account_number'] ?? null,
                'updated_at' => now()
            ];
            
            // Add avatar to update data if uploaded
            if ($avatarPath) {
                $updateData['avatar'] = $avatarPath;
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
                $request->session()->put('user_avatar', asset($avatarPath));
            }
            
            // Prepare response data
            $responseData = [
                'name' => $fullName,
                'phone' => $validatedData['phone'],
                'gcash_account_name' => $validatedData['gcash_account_name'] ?? null,
                'gcash_account_number' => $validatedData['gcash_account_number'] ?? null,
                'avatar' => $avatarPath ? asset($avatarPath) : null
            ];
            
            // Add GCash QR code to response if uploaded
            if ($gcashQrCodePath) {
                $responseData['gcash_qr_code'] = asset($gcashQrCodePath);
            } else if (isset($updateData['gcash_qr_code'])) {
                $responseData['gcash_qr_code'] = asset($updateData['gcash_qr_code']);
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
    public function rejectGcashPayment(Request $request, $bookingId)
    {
        try {
            // Log the request for debugging
            Log::info('Reject GCash Payment Request', [
                'booking_id' => $bookingId,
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
            
            // Get the booking using Eloquent model to ensure events are triggered
            $booking = Booking::with('property')->find($bookingId);
            
            // Log booking data
            Log::info('Booking data for rejection', ['booking' => $booking]);
            
            if (!$booking) {
                Log::info('Booking not found for rejection', ['booking_id' => $bookingId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }
            
            // Log booking property data
            Log::info('Booking property data for rejection', ['property' => $booking->property]);
            
            // Check if the booking has a property relationship
            if (!$booking->property) {
                Log::info('Property not found for booking rejection', ['booking_id' => $bookingId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Property not found for this booking.'
                ], 404);
            }
            
            // Log property owner data
            Log::info('Property owner data for rejection', [
                'property_user_id' => $booking->property->user_id,
                'session_user_id' => $userId
            ]);
            
            // Check if the property belongs to the owner
            if ($booking->property->user_id != $userId) {
                Log::info('Permission denied for rejection', [
                    'property_user_id' => $booking->property->user_id,
                    'session_user_id' => $userId
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to reject this payment.'
                ], 403);
            }
            
            // Log payment data
            Log::info('Payment data for rejection', [
                'payment_method' => $booking->payment_method,
                'payment_status' => $booking->payment_status
            ]);
            
            // Check if it's a GCash payment pending verification
            if ($booking->payment_method !== 'gcash' || $booking->payment_status !== 'pending_verification') {
                Log::info('Payment cannot be rejected', [
                    'payment_method' => $booking->payment_method,
                    'payment_status' => $booking->payment_status
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'This payment cannot be rejected.'
                ], 400);
            }
            
            // Log before updating booking for rejection
            Log::info('Updating booking status for rejection', [
                'booking_id' => $bookingId,
                'current_payment_status' => $booking->payment_status,
                'current_status' => $booking->status
            ]);
            
            // Update booking status to rejected using Eloquent to trigger events
            $booking->payment_status = 'rejected';
            $booking->status = 'rejected';
            $booking->rejection_reason = $reason;
            $booking->save();
            
            // Log after updating booking for rejection
            Log::info('Booking updated successfully for rejection', [
                'booking_id' => $bookingId,
                'new_payment_status' => $booking->payment_status,
                'new_status' => $booking->status
            ]);
            
            // The property status is automatically updated to 'available' by the Booking model event listener
            
            // Create notification for client
            $client = DB::table('users')->where('user_id', $booking->client_id)->first();
            Log::info('Client data for rejection notification', ['client' => $client]);
            
            if ($client) {
                Log::info('Creating rejection notification for client', [
                    'client_user_id' => $client->user_id,
                    'booking_id' => $booking->booking_id,
                    'property_name' => $booking->property->apartment
                ]);
                
                try {
                    \App\Helpers\NotificationHelper::create(
                        $client->user_id,
                        'booking_payment_rejected',
                        'Payment Rejected ⚠️',
                        "Your GCash payment for booking #{$booking->booking_id} has been rejected. Reason: {$reason}",
                        [
                            'booking_id' => $booking->booking_id,
                            'booking_reference' => $booking->booking_id,
                            'property_name' => $booking->property->apartment,
                            'rejection_reason' => $reason
                        ]
                    );
                    Log::info('Rejection notification created successfully');
                } catch (\Exception $e) {
                    Log::error('Error creating rejection notification', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
            
            Log::info('Payment rejection completed successfully', ['booking_id' => $bookingId]);
            
            return response()->json([
                'success' => true,
                'message' => 'Payment rejected successfully! The booking has been cancelled and the client has been notified.'
            ]);
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error rejecting GCash payment: ' . $e->getMessage(), [
                'booking_id' => $bookingId,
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
     * Update booking status by ID
     */
    public function updateBookingStatus(Request $request, $bookingId)
    {
        try {
            // Validate the request
            $request->validate([
                'status' => 'required|string|in:pending,reserved,active,confirmed,cancelled,rejected,completed'
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');

            // Find the booking using Eloquent model to ensure events are triggered
            $booking = Booking::with('property')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                ->where('bookings.booking_id', $bookingId)
                ->where('addproperties.user_id', $userId) // Use user_id instead of email
                ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found or you do not have permission to update it.'
                ], 404);
            }

            // Store the old status
            $oldStatus = $booking->status;
            
            // Update the booking status using Eloquent to trigger events
            $booking->status = $request->status;
            $booking->save();

            // If status changed to completed, send notification and message to tenant
            if ($oldStatus !== 'completed' && $request->status === 'completed') {
                // Get client information
                $client = DB::table('users')
                    ->where('user_id', $booking->client_id)
                    ->first();
                
                if ($client) {
                    // Create rental completion notification for client
                    NotificationHelper::createRentalCompletionNotification(
                        $booking->client_id,
                        [
                            'property_id' => $booking->property_id,
                            'property_name' => $booking->property_name
                        ]
                    );
                    
                    // Send automatic message to client
                    $this->sendRentalCompletionMessage($booking);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Booking status updated successfully.',
                'status' => $request->status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the booking status.'
            ], 500);
        }
    }

    /**
     * Get booking details by ID
     */
    public function getBookingDetails(Request $request, $bookingId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Find the booking with related data
            $booking = DB::table('bookings')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
                ->select(
                    'bookings.*',
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.rental_type as rental_type',
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_profile_phone',
                    'bookings.contact_number as booking_phone'
                )
                ->where('bookings.booking_id', $bookingId)
                ->where('addproperties.user_id', $userId) // Use user_id instead of email
                ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found or you do not have permission to view it.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'booking' => $booking
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching owner booking details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching booking details.'
            ], 500);
        }
    }

    /**
     * Delete a completed rental
     */
    public function deleteCompletedRental(Request $request, $bookingId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');

            // Find the booking
            $booking = DB::table('bookings')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                ->where('bookings.booking_id', $bookingId)
                ->where('addproperties.user_id', $userId)
                ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found or you do not have permission to delete it.'
                ], 404);
            }

            // Check if the booking status is completed
            if ($booking->status !== 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only completed rentals can be deleted.'
                ], 400);
            }

            // Delete the booking
            DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->delete();

            // If property_id and client_id were provided, we could use them for additional actions
            if ($request->has('property_id') && $request->has('client_id')) {
                $propertyId = $request->get('property_id');
                $clientId = $request->get('client_id');
                
                // Additional actions could be performed here if needed
                // For example, logging the deletion or sending notifications
            }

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
            'avatar' => $user ? $user->avatar : null,
        ];

        // Get properties owned by this user
        $properties = DB::table('addproperties')
            ->where('user_id', $userId)
            ->get();
            
        // Calculate total properties
        $totalProperties = $properties->count();

        // Get bookings for properties owned by this user
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type',
                'addproperties.price as property_price', // Add property price for daily rate calculations
                'clients.name as client_name',
                'clients.email as client_email'
            )
            ->where('addproperties.user_id', $userId)
            ->get();
            
        // Calculate total bookings
        $totalBookings = $bookings->count();
        
        // Calculate active rentals (active bookings)
        $activeRentals = $bookings->where('status', 'active')->count();
        
        // Calculate total revenue from completed bookings
        $totalRevenue = $bookings->where('status', 'completed')->sum('total_amount');
        
        // Calculate monthly revenue for the past 6 months
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->startOfMonth();
            $monthEnd = $month->endOfMonth();
            
            $revenue = $bookings
                ->where('status', 'completed')
                ->filter(function ($booking) use ($monthStart, $monthEnd) {
                    $bookingDate = \Carbon\Carbon::parse($booking->created_at);
                    return $bookingDate->between($monthStart, $monthEnd);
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
            $propertyBookings = $bookings->filter(function ($booking) use ($property) {
                return $booking->property_id == $property->property_id;
            });
            
            $completedBookings = $propertyBookings->where('status', 'completed')->count();
            $totalPropertyBookings = $propertyBookings->count();
            
            $occupancyRate = $totalPropertyBookings > 0 ? round(($completedBookings / $totalPropertyBookings) * 100, 2) : 0;
            
            $occupancyData[] = [
                'property_name' => $property->apartment,
                'occupancy_rate' => $occupancyRate
            ];
        }
        
        // Calculate status distribution
        $statusDistribution = [
            'pending_verification' => $bookings->where('payment_status', 'pending_verification')->count(),
            'reserved' => $bookings->where('status', 'reserved')->where('payment_status', 'paid')->count(),
            'active' => $bookings->where('status', 'active')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
            'rejected' => $bookings->where('status', 'rejected')->count()
        ];
        
        // Calculate top performing properties by revenue
        $topProperties = [];
        foreach ($properties as $property) {
            $propertyRevenue = $bookings
                ->filter(function ($booking) use ($property) {
                    return $booking->property_id == $property->property_id && $booking->status == 'completed';
                })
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
            $hasGcash = !empty(trim($owner->gcash_account_name ?? '')) && !empty(trim($owner->gcash_account_number ?? ''));
            
            return response()->json([
                'success' => true,
                'has_gcash' => $hasGcash,
                'message' => $hasGcash ? 'GCash details are set up' : 'GCash details are missing',
                'debug' => [
                    'gcash_account_name' => $owner->gcash_account_name,
                    'gcash_account_number' => $owner->gcash_account_number,
                    'name_length' => strlen(trim($owner->gcash_account_name ?? '')),
                    'number_length' => strlen(trim($owner->gcash_account_number ?? ''))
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
            'avatar' => $user ? $user->avatar : null,
            'gcash_account_name' => $user ? $user->gcash_account_name : null,
            'gcash_account_number' => $user ? $user->gcash_account_number : null,
            'gcash_qr_code' => $user && $user->gcash_qr_code ? asset($user->gcash_qr_code) : null,
        ];
        
        // Get bookings with GCash payments pending verification for this owner's properties
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'clients.name as client_name',
                'clients.email as client_email'
            )
            ->where('addproperties.user_id', $userId)
            ->where('bookings.payment_method', 'gcash')
            ->where('bookings.payment_status', 'pending_verification')
            ->orderBy('bookings.created_at', 'desc')
            ->get();
        
        return view('Owner.gcash-payment-details', compact('userData', 'user', 'bookings'));
    }

    /**
     * Verify a GCash payment
     */
    public function verifyGcashPayment(Request $request, $bookingId)
    {
        try {
            // Log the request for debugging
            Log::info('Verify GCash Payment Request', [
                'booking_id' => $bookingId,
                'user_id' => $request->session()->get('user_id'),
                'session_data' => $request->session()->all()
            ]);
            
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // Log user ID
            Log::info('User ID from session', ['user_id' => $userId]);
            
            // Get the booking using Eloquent model to ensure events are triggered
            $booking = Booking::with('property')->find($bookingId);
            
            // Log booking data
            Log::info('Booking data', ['booking' => $booking]);
            
            if (!$booking) {
                Log::info('Booking not found', ['booking_id' => $bookingId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }
            
            // Log booking property data
            Log::info('Booking property data', ['property' => $booking->property]);
            
            // Check if the booking has a property relationship
            if (!$booking->property) {
                Log::info('Property not found for booking', ['booking_id' => $bookingId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Property not found for this booking.'
                ], 404);
            }
            
            // Log property owner data
            Log::info('Property owner data', [
                'property_user_id' => $booking->property->user_id,
                'session_user_id' => $userId
            ]);
            
            // Check if the property belongs to the owner
            if ($booking->property->user_id != $userId) {
                Log::info('Permission denied', [
                    'property_user_id' => $booking->property->user_id,
                    'session_user_id' => $userId
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to verify this payment.'
                ], 403);
            }
            
            // Log payment data
            Log::info('Payment data', [
                'payment_method' => $booking->payment_method,
                'payment_status' => $booking->payment_status
            ]);
            
            // Check if it's a GCash payment pending verification
            if ($booking->payment_method !== 'gcash' || $booking->payment_status !== 'pending_verification') {
                Log::info('Payment cannot be verified', [
                    'payment_method' => $booking->payment_method,
                    'payment_status' => $booking->payment_status
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'This payment cannot be verified.'
                ], 400);
            }
            
            // Log before updating booking
            Log::info('Updating booking status', [
                'booking_id' => $bookingId,
                'current_payment_status' => $booking->payment_status,
                'current_status' => $booking->status
            ]);
            
            // Update booking status to paid and reserved using Eloquent to trigger events
            $booking->payment_status = 'paid';
            $booking->status = 'reserved';
            $booking->save();
            
            // Log after updating booking
            Log::info('Booking updated successfully', [
                'booking_id' => $bookingId,
                'new_payment_status' => $booking->payment_status,
                'new_status' => $booking->status
            ]);
            
            // The property status is automatically updated to 'reserved' by the Booking model event listener
            
            // Create notification for client
            $client = DB::table('users')->where('user_id', $booking->client_id)->first();
            Log::info('Client data for notification', ['client' => $client]);
            
            if ($client) {
                Log::info('Creating notification for client', [
                    'client_user_id' => $client->user_id,
                    'booking_id' => $booking->booking_id,
                    'property_name' => $booking->property->apartment
                ]);
                
                try {
                    \App\Helpers\NotificationHelper::create(
                        $client->user_id,
                        'booking_payment_verified',
                        'Payment Verified! 🎉',
                        "Your GCash payment for booking #{$booking->booking_id} has been verified. Your apartment is now reserved!",
                        [
                            'booking_id' => $booking->booking_id,
                            'booking_reference' => $booking->booking_id,
                            'property_name' => $booking->property->apartment
                        ]
                    );
                    Log::info('Notification created successfully');
                } catch (\Exception $e) {
                    Log::error('Error creating notification', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
            
            // Create automatic chat between owner and client when payment is verified
            if ($client) {
                // Get owner details
                $owner = DB::table('users')->where('user_id', $userId)->first();
                
                Log::info('Owner data for chat', ['owner' => $owner]);
                
                if ($owner) {
                    // Create a welcome message in the chat
                    $moveInDate = $booking->move_in_date ? $booking->move_in_date->format('F j, Y') : 'the date you specified';
                    $message = "Hello {$client->name}! Your payment for booking #{$booking->booking_id} has been verified. " .
                              "Your apartment reservation is confirmed and you can move in on {$moveInDate}. " .
                              "If you have any questions or need assistance, feel free to message me here. " .
                              "Thank you for choosing our property!";
                    
                    Log::info('Creating chat message', [
                        'user_id' => $owner->user_id,
                        'name' => $client->name,
                        'property_id' => $booking->property_id
                    ]);
                    
                    try {
                        // Insert the chat message
                        DB::table('messages')->insert([
                            'user_id' => $owner->user_id, // Owner's user ID
                            'name' => $client->name,  // Client's name
                            'message' => $message,
                            'sender_type' => 'owner_reply_to_client',
                            'is_read' => false,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'property_id' => $booking->property_id
                        ]);
                        Log::info('Chat message created successfully');
                    } catch (\Exception $e) {
                        Log::error('Error creating chat message', [
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);
                    }
                }
            }
            
            Log::info('Payment verification completed successfully', ['booking_id' => $bookingId]);
            
            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully! The booking is now reserved and a chat has been created with the client.'
            ]);
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error verifying GCash payment: ' . $e->getMessage(), [
                'booking_id' => $bookingId,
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
}
