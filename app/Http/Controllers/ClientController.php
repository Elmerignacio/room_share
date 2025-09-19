<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\addproperties;
use App\Models\users;

class ClientController extends Controller
{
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
            ->where('id', $propertyId)
            ->where('status', 'available')
            ->first();
            
        // If property not found or not available, redirect to finding apartment page
        if (!$property) {
            return redirect()->route('client.findingapartment');
        }
        
        // Decode images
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
            $userData = DB::table('users')->where('id', $userId)->first();
            if ($userData) {
                $user['contact_number'] = $userData->contact_number;
            }
        }
        
        // Fetch owner details from users table
        $ownerUser = DB::table('users')
            ->where('email', $property->email)
            ->where('role', 'landlord')
            ->first();
            
        // If owner found in users table, add their information to the property object
        if ($ownerUser) {
            $property->contact_number = $ownerUser->contact_number ?? null;
            // Convert avatar path to full URL if it exists
            // Avatar is stored as 'uploads/filename' in the database, so we can use asset() directly
            $property->avatar = $ownerUser->avatar ? asset($ownerUser->avatar) : null;
            
            // Add GCash information to property object
            $property->gcash_account_name = $ownerUser->gcash_account_name ?? null;
            $property->gcash_account_number = $ownerUser->gcash_account_number ?? null;
            $property->gcash_qr_code = $ownerUser->gcash_qr_code ? asset($ownerUser->gcash_qr_code) : null;
        }
        
        // Also check if property has its own GCash details
        if (!empty($property->gcash_account_name) || !empty($property->gcash_account_number) || !empty($property->gcash_qr_code)) {
            // Property has its own GCash details, use those instead
            $property->gcash_account_name = $property->gcash_account_name ?? null;
            $property->gcash_account_number = $property->gcash_account_number ?? null;
            $property->gcash_qr_code = $property->gcash_qr_code ? asset($property->gcash_qr_code) : null;
        } else {
            // Property doesn't have GCash details, use owner's details (already set above)
        }
        
        return view('client.booking', compact('property', 'user'));
    }

    public function processBooking(Request $request)
    {
        try {
            // Validate the request
            $validatedData = $request->validate([
                'property_id' => 'required|exists:addproperties,id',
                'move_in_date' => 'required|date|after:today',
                'duration' => 'required|integer|min:1',
                'number_of_guests' => 'required|integer|min:1',
                'contact_number' => 'required|string|max:20',
                'special_requirements' => 'nullable|string|max:1000'
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // If user is not logged in, redirect to login
            if (!$userId) {
                return response()->json(['success' => false, 'message' => 'Please log in to make a booking.'], 401);
            }
            
            // Get property details
            $property = addproperties::find($validatedData['property_id']);
            
            if (!$property) {
                return response()->json(['success' => false, 'message' => 'Property not found.'], 404);
            }
            
            // Check if property is available
            if ($property->status !== 'available') {
                return response()->json(['success' => false, 'message' => 'This property is no longer available for booking.'], 400);
            }
            
            // Calculate total amount and deposit based on rental type
            $durationValue = $validatedData['duration'];
            if ($property->rental_type === 'Daily rentals') {
                // For daily rentals, calculate based on nightly rate
                $nightlyRate = $property->price / 30;
                $totalAmount = $nightlyRate * $durationValue;
            } else {
                // For monthly rentals, standard calculation
                $totalAmount = $property->price * $durationValue;
            }
            
            $depositAmount = $totalAmount * 0.20; // 20% deposit
            
            // Generate unique booking ID
            $bookingId = 'BK-' . strtoupper(uniqid());
            
            // Don't create the booking yet, just return the details for payment processing
            return response()->json([
                'success' => true,
                'message' => 'Booking details validated. Please proceed with payment.',
                'booking_data' => [
                    'property_id' => $property->id,
                    'client_id' => $userId,
                    'booking_id' => $bookingId,
                    'move_in_date' => $validatedData['move_in_date'],
                    'duration_months' => $durationValue,
                    'number_of_guests' => $validatedData['number_of_guests'],
                    'contact_number' => $validatedData['contact_number'],
                    'special_requirements' => $validatedData['special_requirements'],
                    'total_amount' => $totalAmount,
                    'deposit_amount' => $depositAmount,
                    'status' => 'reserved',
                    'payment_status' => 'pending'
                ],
                'property_name' => $property->apartment,
                'property_location' => $property->location,
                'total_amount' => $totalAmount,
                'deposit_amount' => $depositAmount
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Booking processing error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'An error occurred during booking processing. Please try again later.'
            ], 500);
        }
    }

    public function processPayment(Request $request)
    {
        try {
            // Log the incoming request for debugging
            Log::info('Payment request data:', $request->all());
            
            // Validate the request
            $validatedData = $request->validate([
                'booking_data' => 'required|string', // Changed from array to string
                'payment_method' => 'required|string|in:gcash', // Only allow GCash
                'payment_amount' => 'required|numeric|min:0',
                'payment_reference' => 'required|string|max:255' // For GCash reference number
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // If user is not logged in, redirect to login
            if (!$userId) {
                return response()->json(['success' => false, 'message' => 'Please log in to make a payment.'], 401);
            }
            
            // Decode booking data from JSON string
            $bookingData = json_decode($validatedData['booking_data'], true);
            
            // Check if JSON decoding was successful
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('JSON decode error: ' . json_last_error_msg());
                return response()->json(['success' => false, 'message' => 'Invalid booking data format.'], 400);
            }
            
            // Verify that the booking belongs to the user
            if (!isset($bookingData['client_id']) || $bookingData['client_id'] != $userId) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access to booking.'], 403);
            }
            
            // Get property details
            $propertyId = $bookingData['property_id'];
            $property = addproperties::find($propertyId);
            
            if (!$property) {
                return response()->json(['success' => false, 'message' => 'Property not found.'], 404);
            }
            
            // Check if property is available
            if ($property->status !== 'available') {
                return response()->json(['success' => false, 'message' => 'This property is no longer available for booking.'], 400);
            }
            
            // Handle GCash payment
            // Validate that reference number is provided
            if (empty($validatedData['payment_reference'])) {
                return response()->json(['success' => false, 'message' => 'Please enter the GCash reference number.'], 422);
            }
            
            // Basic validation of GCash reference number format (12-15 digits)
            if (!preg_match('/^\d{12,15}$/', $validatedData['payment_reference'])) {
                return response()->json(['success' => false, 'message' => 'Invalid GCash reference number format. Please enter a valid 12-15 digit reference number.'], 422);
            }
            
            // Get owner user
            $ownerUser = users::where('email', $property->email)->where('role', 'landlord')->first();
            
            // Update booking data with payment details
            $bookingData['owner_id'] = $ownerUser ? $ownerUser->id : null;
            $bookingData['payment_method'] = $validatedData['payment_method'];
            $bookingData['payment_date'] = now();
            $bookingData['payment_status'] = 'pending_verification'; // For GCash, wait for verification
            $bookingData['payment_reference'] = $validatedData['payment_reference'];
            
            // Log the booking data before creating
            Log::info('Creating booking with data:', $bookingData);
            
            // Create booking record with payment details
            $booking = Booking::create($bookingData);
            
            // Send notification to property owner about new booking
            if ($property && $property->email) {
                // Prepare property data for notification
                $propertyData = [
                    'id' => $property->id,
                    'apartment' => $property->apartment,
                    'location' => $property->location
                ];
                
                // Send notification to property owner
                NotificationHelper::createNewBookingNotification(
                    $property->email,
                    $propertyData,
                    $bookingData
                );
            }
            
            // Prepare response message
            $message = 'GCash payment initiated successfully! Please wait for the owner to verify your payment using the reference number you provided.';
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'booking_reference' => $booking->booking_id,
                'payment_amount' => $validatedData['payment_amount'],
                'payment_method' => $validatedData['payment_method'],
                'redirect_url' => route('client.bookings') // Use correct route name
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Payment processing error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'An error occurred during payment processing. Please try again later.'
            ], 500);
        }
    }

    public function submitInquiry(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'property_id' => 'required|exists:addproperties,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:20',
            'message' => 'required|string|max:1000'
        ]);

        // Get the property details
        $property = DB::table('addproperties')->find($validatedData['property_id']);
        
        if (!$property) {
            return response()->json(['success' => false, 'message' => 'Property not found.'], 404);
        }

        // Create notification for the property owner
        $notificationData = [
            'property_id' => $property->id,
            'property_name' => $property->apartment,
            'inquirer_name' => $validatedData['name'],
            'inquirer_email' => $validatedData['email'],
            'inquirer_mobile' => $validatedData['mobile'],
            'inquiry_message' => $validatedData['message']
        ];

        $title = 'New Inquiry for Your Property! 📩';
        $message = "You have received a new inquiry for your property '{$property->apartment}' located at {$property->location}.\n\n" .
                   "From: {$validatedData['name']} ({$validatedData['email']})\n" .
                   "Mobile: {$validatedData['mobile']}\n" .
                   "Message: {$validatedData['message']}";

        // Send notification to property owner
        NotificationHelper::create(
            $property->email, // Owner's email
            'property_inquiry',
            $title,
            $message,
            $notificationData
        );

        // Save inquiry to messages table for chat functionality
        $inquiryMessage = "New inquiry for property: {$property->apartment}\n" .
                          "Location: {$property->location}\n" .
                          "From: {$validatedData['name']} ({$validatedData['email']})\n" .
                          "Mobile: {$validatedData['mobile']}\n" .
                          "Message: {$validatedData['message']}";

        DB::table('messages')->insert([
            'email' => $property->email, // Owner's email as recipient
            'name' => $validatedData['name'], // Client's name
            'message' => $inquiryMessage,
            'sender_type' => 'client', // New sender type for inquiries
            'property_id' => $property->id, // Add property ID for tracking
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Your inquiry has been sent successfully! The property owner will contact you soon.'
        ]);
    }

    public function ClientLandingPage(Request $request)
    {
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'), // Add avatar
        ];

        // Get search parameters
        $location = $request->get('location');
        $rentalType = $request->get('rental_type');
        $search = $request->get('search');

        // Build query for properties (exclude Pending status)
        $query = DB::table('addproperties')
                   ->where('status', '!=', 'Pending');

        // Apply location filter if provided
        if ($location) {
            $query->where('location', 'LIKE', "%{$location}%");
        }

        // Apply rental type filter if provided
        if ($rentalType) {
            $query->where('rental_type', $rentalType);
        }

        // Apply general search if provided
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('apartment', 'LIKE', "%{$search}%")
                  ->orWhere('location', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Get filtered properties
        $properties = $query->orderBy('created_at', 'desc')->get();

        // Get unique locations for dropdown (exclude Pending)
        $locations = DB::table('addproperties')
                       ->where('status', '!=', 'Pending')
                       ->distinct()
                       ->pluck('location')
                       ->filter()
                       ->sort()
                       ->values();

        // Get unique rental types for dropdown (exclude Pending)
        $rentalTypes = DB::table('addproperties')
                         ->where('status', '!=', 'Pending')
                         ->distinct()
                         ->pluck('rental_type')
                         ->filter()
                         ->sort()
                         ->values();

        return view('Client/landingpage', compact('user', 'properties', 'locations', 'rentalTypes'));
    }


    public function ClientFindingApartment(Request $request)
    {
        // Get user data from session
        $user = [
            'id'    => $request->session()->get('user_id'),
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'), // Add avatar
        ];
        
        // Get search parameters
        $location = $request->get('location');
        $rentalType = $request->get('rental_type');
        $propertyType = $request->get('property_type');
        $minBedrooms = $request->get('min_bedrooms');
        $maxBedrooms = $request->get('max_bedrooms');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $latitude = $request->get('latitude');
        $longitude = $request->get('longitude');
        $sort = $request->get('sort');

        // Build query for properties (only available properties)
        $query = DB::table('addproperties')
                   ->where('status', 'available');

        // Apply location filter if provided and not "ALL PART OF GINGOOG CITY"
        if ($location && $location !== 'ALL PART OF GINGOOG CITY') {
            $query->where('location', 'LIKE', "%{$location}%");
        }

        // Apply rental type filter if provided and not "ALL RENTAL TYPE"
        if ($rentalType && $rentalType !== 'ALL RENTAL TYPE') {
            $query->where('rental_type', $rentalType);
        }

        // Apply property type filter if provided
        if ($propertyType) {
            $query->where('property_type', $propertyType);
        }

        // Apply bedroom filters
        if ($minBedrooms !== null) {
            $query->where('bedrooms', '>=', $minBedrooms);
        }

        if ($maxBedrooms !== null) {
            $query->where('bedrooms', '<=', $maxBedrooms);
        }

        // Apply price filters
        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        // Get filtered properties
        $properties = $query->get();

        // If latitude and longitude are provided, calculate distances
        if ($latitude !== null && $longitude !== null) {
            $lat1 = deg2rad($latitude);
            $lon1 = deg2rad($longitude);
            
            $properties = $properties->map(function ($property) use ($lat1, $lon1) {
                // Calculate distance using Haversine formula
                $lat2 = deg2rad($property->latitude);
                $lon2 = deg2rad($property->longitude);
                
                $dlon = $lon2 - $lon1;
                $dlat = $lat2 - $lat1;
                
                $a = pow(sin($dlat/2), 2) + cos($lat1) * cos($lat2) * pow(sin($dlon/2), 2);
                $c = 2 * asin(sqrt($a));
                
                // Earth radius in kilometers
                $r = 6371;
                
                // Calculate the result in kilometers
                $distance = $c * $r;
                
                // Add distance to property object
                $property->distance = round($distance, 2);
                
                return $property;
            });
            
            // Sort by distance if requested
            if ($sort === 'distance') {
                $properties = $properties->sortBy('distance')->values();
            } else {
                // Default sort by created_at
                $properties = $properties->sortByDesc('created_at')->values();
            }
        } else {
            // Sort by other criteria if no coordinates provided
            switch ($sort) {
                case 'price_asc':
                    $properties = $properties->sortBy('price')->values();
                    break;
                case 'price_desc':
                    $properties = $properties->sortByDesc('price')->values();
                    break;
                default:
                    $properties = $properties->sortByDesc('created_at')->values();
                    break;
            }
        }

        // Get unique locations for dropdown (only available properties)
        $locations = DB::table('addproperties')
                       ->where('status', 'available')
                       ->distinct()
                       ->pluck('location')
                       ->filter()
                       ->sort()
                       ->values();

        // Get unique rental types for dropdown (only available properties)
        $rentalTypes = DB::table('addproperties')
                         ->where('status', 'available')
                         ->distinct()
                         ->pluck('rental_type')
                         ->filter()
                         ->sort()
                         ->values();

        // Get unique property types for dropdown (only available properties)
        $propertyTypes = DB::table('addproperties')
                           ->where('status', 'available')
                           ->distinct()
                           ->pluck('property_type')
                           ->filter()
                           ->sort()
                           ->values();

        return view('client.findingapartment', compact('user', 'properties', 'locations', 'rentalTypes', 'propertyTypes'));
    }

    public function ClientDashboard(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // If no user ID in session, redirect to login
        if (!$userId) {
            return redirect()->route('login');
        }
        
        // Fetch user data from database
        $userData = DB::table('users')->where('id', $userId)->first();
        
        // If user not found, redirect to login
        if (!$userData) {
            return redirect()->route('login');
        }
        
        $user = [
            'id'    => $userData->id,
            'name'  => $userData->name,
            'email' => $userData->email,
            'role'  => $userData->role,
            'avatar' => $request->session()->get('user_avatar'), // Add avatar
            'contact_number' => $userData->contact_number // Add contact number
        ];

        // Check if user role is client (case-insensitive)
        if (strtolower($user['role']) !== 'client') {
            // Redirect based on role
            if (strtolower($user['role']) === 'landlord') {
                return redirect()->route('owner.dashboard');
            } elseif (strtolower($user['role']) === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // For any other role, redirect to home
            return redirect('/');
        }

        return view('client.dashboard', compact('user'));
    }
    
    public function ClientAccount(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // If no user ID in session, redirect to login
        if (!$userId) {
            return redirect()->route('login');
        }
        
        // Fetch user data from database
        $userData = DB::table('users')->where('id', $userId)->first();
        
        // If user not found, redirect to login
        if (!$userData) {
            return redirect()->route('login');
        }
        
        $user = [
            'id'    => $userData->id,
            'name'  => $userData->name,
            'email' => $userData->email,
            'role'  => $userData->role,
            'avatar' => $request->session()->get('user_avatar'), // Add avatar
            'contact_number' => $userData->contact_number // Add contact number
        ];

        // Check if user role is client (case-insensitive)
        if (strtolower($user['role']) !== 'client') {
            // Redirect based on role
            if (strtolower($user['role']) === 'landlord') {
                return redirect()->route('owner.dashboard');
            } elseif (strtolower($user['role']) === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // For any other role, redirect to home
            return redirect('/');
        }

        return view('client.account', compact('user'));
    }
    
    public function updateProfile(Request $request)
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
            'notifications' => 'boolean',
            'offers' => 'boolean',
            'newsletter' => 'boolean',
        ]);
        
        try {
            // Combine first and last name
            $fullName = $validatedData['firstName'] . ' ' . $validatedData['lastName'];
            
            // Update user data in the database
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'name' => $fullName,
                    'contact_number' => $validatedData['phone'],
                    'updated_at' => now()
                ]);
            
            // Update session data
            $request->session()->put('user_name', $fullName);
            
            return response()->json([
                'success' => true, 
                'message' => 'Profile updated successfully!',
                'user' => [
                    'name' => $fullName,
                    'phone' => $validatedData['phone']
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to update profile. Please try again.'
            ], 500);
        }
    }
    
    public function ClientBookings(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // If no user ID in session, redirect to login
        if (!$userId) {
            return redirect()->route('login');
        }
        
        // Fetch user data from database
        $userData = DB::table('users')->where('id', $userId)->first();
        
        // If user not found, redirect to login
        if (!$userData) {
            return redirect()->route('login');
        }
        
        $user = [
            'id'    => $userData->id,
            'name'  => $userData->name,
            'email' => $userData->email,
            'role'  => $userData->role,
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Check if user role is client (case-insensitive)
        if (strtolower($user['role']) !== 'client') {
            // Redirect based on role
            if (strtolower($user['role']) === 'landlord') {
                return redirect()->route('owner.dashboard');
            } elseif (strtolower($user['role']) === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // For any other role, redirect to home
            return redirect('/');
        }

        // Get all bookings for this client
        $bookings = Booking::with('property')
            ->where('client_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('client.mybookings', compact('user', 'bookings'));
    }
    
    /**
     * Get booking details by ID for client
     */
    public function getClientBookingDetails(Request $request, $bookingId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // If no user ID in session, return unauthorized
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to view booking details.'
                ], 401);
            }
            
            // Find the booking with related data
            $booking = DB::table('bookings')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.id')
                ->join('users as clients', 'bookings.client_id', '=', 'clients.id')
                ->leftJoin('users as owners', 'bookings.owner_id', '=', 'owners.id')
                ->select(
                    'bookings.*',
                    'addproperties.apartment as property_name',
                    'addproperties.location as property_location',
                    'addproperties.rental_type as rental_type',
                    'addproperties.price as property_price',
                    'clients.name as client_name',
                    'clients.email as client_email',
                    'clients.contact_number as client_phone',
                    'owners.name as owner_name',
                    'owners.email as owner_email',
                    'owners.contact_number as owner_phone'
                )
                ->where('bookings.id', $bookingId)
                ->where('bookings.client_id', $userId) // Ensure client can only view their own bookings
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
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching booking details.'
            ], 500);
        }
    }

    public function ClientInquiry(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        $userEmail = $request->session()->get('user_email');
        $userName = $request->session()->get('user_name');
        
        // If no user ID in session, redirect to login
        if (!$userId || !$userEmail || !$userName) {
            return redirect()->route('login');
        }
        
        // Fetch user data from database
        $userData = DB::table('users')->where('id', $userId)->first();
        
        // If user not found, redirect to login
        if (!$userData) {
            return redirect()->route('login');
        }
        
        $user = [
            'id'    => $userData->id,
            'name'  => $userData->name,
            'email' => $userData->email,
            'role'  => $userData->role,
            'avatar' => $request->session()->get('user_avatar'),
        ];

        // Check if user role is client (case-insensitive)
        if (strtolower($user['role']) !== 'client') {
            // Redirect based on role
            if (strtolower($user['role']) === 'landlord') {
                return redirect()->route('owner.dashboard');
            } elseif (strtolower($user['role']) === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // For any other role, redirect to home
            return redirect('/');
        }

        // Get property_id from query parameter if provided
        $propertyId = $request->query('property_id');
        
        // Get all inquiries for this client (properties they've inquired about)
        // First, let's get all messages where the client is the sender or recipient
        $allInquiries = DB::table('messages')
            ->select(
                'messages.name as property_name',
                'messages.email as owner_email',
                DB::raw('MAX(messages.created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN messages.is_read = 0 AND messages.sender_type NOT IN ("client", "owner_reply_to_client") THEN 1 END) as unread_count'),
                DB::raw('MIN(addproperties.id) as property_id'),
                DB::raw('MIN(addproperties.owner_name) as owner_name')
            )
            ->leftJoin('addproperties', 'messages.email', '=', 'addproperties.email')
            ->where('messages.name', $userName) // Client's name
            ->where(function($query) {
                $query->where('messages.sender_type', 'client')
                      ->orWhere('messages.sender_type', 'owner_reply_to_client');
            })
            ->groupBy('messages.email', 'messages.name')
            ->orderBy('last_message_time', 'desc')
            ->get();
            
        // Debug information
        Log::info('ClientInquiry Debug Info', [
            'user_id' => $userId,
            'user_name' => $userName,
            'user_email' => $userEmail,
            'all_inquiries_count' => $allInquiries->count(),
            'all_inquiries' => $allInquiries->toArray()
        ]);
            
        $selectedPropertyId = null;
        $property = null;
        $messages = collect();
        
        // If a property is selected, get the conversation
        if ($propertyId) {
            $property = DB::table('addproperties')->find($propertyId);
            
            if ($property) {
                $selectedPropertyId = $propertyId;
                
                // Try to get additional owner information from users table
                $ownerUser = DB::table('users')
                    ->where('email', $property->email)
                    ->where('role', 'landlord')
                    ->first();
                
                // If we found the owner in users table, add their information to the property object
                if ($ownerUser) {
                    $property->contact_number = $ownerUser->contact_number ?? null;
                    // Convert avatar path to full URL if it exists
                    // Avatar is stored as 'uploads/filename' in the database, so we can use asset() directly
                    $property->avatar = $ownerUser->avatar ? asset($ownerUser->avatar) : null;
                }
                
                // Get all messages for this property inquiry
                // This should include both client messages and owner replies
                $messages = DB::table('messages')
                    ->where('email', $property->email) // Owner's email
                    ->where('name', $userName) // Client's name
                    ->where(function($query) {
                        $query->where('sender_type', 'client')
                              ->orWhere('sender_type', 'owner_reply_to_client');
                    })
                    ->orderBy('created_at', 'asc')
                    ->get();
                
                // Mark owner messages as read for the client
                DB::table('messages')
                    ->where('email', $property->email)
                    ->where('name', $userName)
                    ->where('sender_type', 'owner_reply_to_client')
                    ->update(['is_read' => true, 'updated_at' => now()]);
                    
                // Debug information
                Log::info('Selected Property Messages', [
                    'property_id' => $propertyId,
                    'property_name' => $property->apartment,
                    'messages_count' => $messages->count(),
                    'messages' => $messages->toArray()
                ]);
            }
        }

        // Additional debug information
        Log::info('ClientInquiry Final Data', [
            'user' => $user,
            'all_inquiries_count' => $allInquiries->count(),
            'selected_property_id' => $selectedPropertyId,
            'property' => $property,
            'messages_count' => $messages->count()
        ]);

        return view('client.inquiry', compact('user', 'allInquiries', 'selectedPropertyId', 'property', 'messages'));
    }
    
    // Method to handle client inquiry replies
    public function replyToInquiry(Request $request)
    {
        try {
            // Validate the request
            $validatedData = $request->validate([
                'message' => 'required|string|max:1000',
                'property_id' => 'required|exists:addproperties,id',
                'owner_email' => 'required|email'
            ]);
            
            // Get user data from session
            $userId = $request->session()->get('user_id');
            $userEmail = $request->session()->get('user_email');
            $userName = $request->session()->get('user_name');
            
            // Check if user is logged in
            if (!$userId || !$userEmail || !$userName) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to send messages.'
                ], 401);
            }
            
            // Get property details
            $property = DB::table('addproperties')->find($validatedData['property_id']);
            
            if (!$property) {
                return response()->json([
                    'success' => false,
                    'message' => 'Property not found.'
                ], 404);
            }
            
            // Save client's reply to the messages table
            $data = [
                'email' => $validatedData['owner_email'], // Owner's email
                'name' => $userName, // Client's name
                'message' => $validatedData['message'],
                'sender_type' => 'client',
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            // Add property_id to the message
            $data['property_id'] = $validatedData['property_id'];
            
            $success = DB::table('messages')->insert($data);
            
            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'Message sent successfully',
                    'data' => [
                        'message' => $validatedData['message'],
                        'sender_name' => $userName,
                        'created_at' => now()->format('M j, Y g:i A')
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
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while sending the message'
            ], 500);
        }
    }

    /**
     * Cancel a booking
     */
    public function cancelBooking(Request $request, $bookingId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // If user is not logged in, return unauthorized
            if (!$userId) {
                return response()->json(['success' => false, 'message' => 'Please log in to cancel a booking.'], 401);
            }
            
            // Find the booking
            $booking = Booking::where('id', $bookingId)
                ->where('client_id', $userId)
                ->first();
            
            // If booking not found or doesn't belong to user, return error
            if (!$booking) {
                return response()->json(['success' => false, 'message' => 'Booking not found or you do not have permission to cancel it.'], 404);
            }
            
            // Check if booking can be cancelled
            if (!in_array($booking->status, ['pending', 'reserved'])) {
                return response()->json(['success' => false, 'message' => 'This booking cannot be cancelled at its current status.'], 400);
            }
            
            // Update booking status to cancelled
            $booking->status = 'cancelled';
            $booking->save();
            
            // Also update payment status if needed
            if (in_array($booking->payment_status, ['pending', 'pending_verification'])) {
                $booking->payment_status = 'cancelled';
                $booking->save();
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Booking has been successfully cancelled.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Booking cancellation error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'booking_id' => $bookingId,
                'user_id' => $userId ?? null
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while cancelling the booking. Please try again later.'
            ], 500);
        }
    }

    /**
     * Delete a cancelled booking
     */
    public function deleteBooking(Request $request, $bookingId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            // If user is not logged in, return unauthorized
            if (!$userId) {
                return response()->json(['success' => false, 'message' => 'Please log in to delete a booking.'], 401);
            }
            
            // Find the booking
            $booking = Booking::where('id', $bookingId)
                ->where('client_id', $userId)
                ->first();
            
            // If booking not found or doesn't belong to user, return error
            if (!$booking) {
                return response()->json(['success' => false, 'message' => 'Booking not found or you do not have permission to delete it.'], 404);
            }
            
            // Check if booking is cancelled
            if ($booking->status !== 'cancelled') {
                return response()->json(['success' => false, 'message' => 'Only cancelled bookings can be deleted.'], 400);
            }
            
            // Delete the booking
            $booking->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Booking has been successfully deleted.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Booking deletion error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'booking_id' => $bookingId,
                'user_id' => $userId ?? null
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the booking. Please try again later.'
            ], 500);
        }
    }

}