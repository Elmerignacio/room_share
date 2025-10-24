<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Booking;
use App\Models\addproperties;
use App\Models\users;
use App\Helpers\NotificationHelper;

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
            ->where('property_id', $propertyId)
            ->where('status', 'available')
            ->first();
            
        // If property not found or not available, redirect to finding apartment page
        if (!$property) {
            return redirect()->route('client.findingapartment');
        }
        
        $property->avatar = !empty($ownerUser->avatar) ? asset($ownerUser->avatar) : null;

        $property->images = $property->images ? json_decode($property->images, true) : [];

        $property->email = isset($ownerUser->email) ? $ownerUser->email : null;
        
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
            $property->contact_number = $ownerUser->contact_number ?? null;
            $property->email = $ownerUser->email ?? null; // Add this line to include owner's email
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
                'property_id' => 'required|exists:addproperties,property_id',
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
            
            // Get owner details for GCash information
            $ownerUser = users::where('user_id', $property->user_id)->where('role', 'landlord')->first();
            
            // Prepare GCash details
            $gcashDetails = [
                'account_name' => null,
                'account_number' => null,
                'qr_code' => null
            ];
            
            // Check if property has its own GCash details
            if (!empty($property->gcash_account_name) || !empty($property->gcash_account_number) || !empty($property->gcash_qr_code)) {
                $gcashDetails['account_name'] = $property->gcash_account_name ?? null;
                $gcashDetails['account_number'] = $property->gcash_account_number ?? null;
                $gcashDetails['qr_code'] = $property->gcash_qr_code ? asset($property->gcash_qr_code) : null;
            } else if ($ownerUser) {
                // Use owner's GCash details
                $gcashDetails['account_name'] = $ownerUser->gcash_account_name ?? null;
                $gcashDetails['account_number'] = $ownerUser->gcash_account_number ?? null;
                $gcashDetails['qr_code'] = $ownerUser->gcash_qr_code ? asset($ownerUser->gcash_qr_code) : null;
            }
            
            // Create booking record with initial status
            $bookingData = [
                'property_id' => $property->property_id,
                'client_id' => $userId,
                'owner_id' => $ownerUser ? $ownerUser->user_id : null,
                'move_in_date' => $validatedData['move_in_date'],
                'duration_months' => $durationValue,
                'number_of_guests' => $validatedData['number_of_guests'],
                'contact_number' => $validatedData['contact_number'],
                'special_requirements' => $validatedData['special_requirements'],
                'total_amount' => $totalAmount,
                'deposit_amount' => $depositAmount,
                'status' => 'reserved',
                'payment_status' => 'pending'
            ];
            
            // Create the booking in the database
            $booking = Booking::create($bookingData);
            
            // Log the created booking for debugging
            Log::info('Booking created:', ['booking' => $booking]);
            
            // Send notification to property owner about new booking
            if ($ownerUser) {
                try {
                    // Prepare property data for notification
                    $propertyData = [
                        'id' => $property->property_id,
                        'apartment' => $property->apartment,
                        'location' => $property->location
                    ];
                    
                    // Log data being sent to notification
                    Log::info('Preparing notification data:', [
                        'owner_user_id' => $ownerUser->user_id,
                        'property_data' => $propertyData,
                        'booking_data_keys' => array_keys($booking->toArray())
                    ]);
                    
                    // Send notification to property owner
                    Log::info('Sending notification to owner');
                    NotificationHelper::createNewBookingNotification(
                        $ownerUser->user_id,
                        $propertyData,
                        $booking->toArray()
                    );
                    Log::info('Notification sent successfully');
                } catch (\Exception $e) {
                    Log::error('Error sending notification:', [
                        'message' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    // Continue with booking creation even if notification fails
                }
            } else {
                Log::warning('Owner user not found for property', ['property_id' => $property->property_id, 'user_id' => $property->user_id]);
            }
            
            // Return booking details for payment processing
            return response()->json([
                'success' => true,
                'message' => 'Booking details validated. Please proceed with payment.',
                'booking_data' => $booking,
                'booking_id' => $booking->booking_id, // Explicitly include booking_id
                'property_name' => $property->apartment,
                'property_location' => $property->location,
                'total_amount' => $totalAmount,
                'deposit_amount' => $depositAmount,
                'gcash_details' => $gcashDetails
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            // Log validation errors
            Log::warning('Booking validation failed', [
                'errors' => $ve->errors(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Validation failed: ' . implode(', ', \Illuminate\Support\Arr::flatten($ve->errors()))
            ], 422);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Booking processing error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'An error occurred during booking processing. Please try again later. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function processPayment(Request $request)
    {
        try {
            // Log the incoming request for debugging
            Log::info('Payment request data:', $request->all());
            
            // Log raw input for debugging
            Log::info('Raw input data:', ['input' => $request->input()]);
            
            // Validate the request
            $validatedData = $request->validate([
                'booking_id' => 'required|exists:bookings,booking_id', // Add booking_id validation
                'payment_method' => 'required|string|in:gcash', // Only allow GCash
                'payment_reference' => 'required|string|max:255' // For GCash reference number
            ]);

            // Log validated data
            Log::info('Validated data:', $validatedData);

            // Get user ID from session
            $userId = $request->session()->get('user_id');
            Log::info('User ID from session:', ['user_id' => $userId]);
            
            // If user is not logged in, redirect to login
            if (!$userId) {
                Log::warning('User not logged in during payment processing');
                return response()->json(['success' => false, 'message' => 'Please log in to make a payment.'], 401);
            }
            
            // Get the booking record
            Log::info('Looking up booking with ID:', ['booking_id' => $validatedData['booking_id']]);
            $booking = Booking::find($validatedData['booking_id']);
            Log::info('Booking lookup result:', ['booking' => $booking]);
            
            // Verify that the booking belongs to the user
            if (!$booking || $booking->client_id != $userId) {
                Log::warning('Unauthorized access to booking:', [
                    'booking_id' => $validatedData['booking_id'],
                    'user_id' => $userId,
                    'booking_client_id' => $booking ? $booking->client_id : null
                ]);
                return response()->json(['success' => false, 'message' => 'Unauthorized access to booking.'], 403);
            }
            
            // Get property details
            Log::info('Looking up property with ID:', ['property_id' => $booking->property_id]);
            $property = addproperties::find($booking->property_id);
            Log::info('Property lookup result:', ['property' => $property]);
            
            if (!$property) {
                Log::error('Property not found for booking', ['property_id' => $booking->property_id, 'booking_id' => $booking->booking_id]);
                return response()->json(['success' => false, 'message' => 'Property not found.'], 404);
            }
            
            // For payment processing, the property should be unavailable (since we have a booking)
            // This is expected behavior as the property was made unavailable when the booking was created
            
            // Handle GCash payment
            // Validate that reference number is provided
            if (empty($validatedData['payment_reference'])) {
                Log::warning('Empty payment reference provided');
                return response()->json(['success' => false, 'message' => 'Please enter the GCash reference number you received after making the payment.'], 422);
            }
            
            // Basic validation of GCash reference number format (more flexible pattern)
            // GCash reference numbers can contain letters and numbers, not just digits
            Log::info('Validating payment reference:', ['reference' => $validatedData['payment_reference'], 'length' => strlen($validatedData['payment_reference'])]);
            if (!preg_match('/^[A-Za-z0-9]{8,20}$/', $validatedData['payment_reference'])) {
                Log::warning('Invalid payment reference format:', ['reference' => $validatedData['payment_reference']]);
                return response()->json(['success' => false, 'message' => 'Invalid GCash reference number format. Please enter a valid reference number (8-20 characters).'], 422);
            }
            
            // Update booking with payment details
            Log::info('Updating booking with payment details');
            $booking->payment_method = $validatedData['payment_method'];
            $booking->payment_date = now();
            $booking->payment_status = 'pending_verification'; // For GCash, wait for verification
            $booking->payment_reference = $validatedData['payment_reference'];
            $booking->save();
            Log::info('Booking updated successfully');
            
            // Notification already sent when booking was created, no need to send again
            
            // Generate a booking reference for the response
            $bookingReference = 'BK-' . strtoupper(uniqid());
            
            // Prepare response message
            $message = 'GCash payment reference submitted successfully! The property owner will verify your payment shortly. You can check the status of your booking in your account.';
            
            Log::info('Payment processed successfully', [
                'booking_id' => $booking->booking_id,
                'booking_reference' => $bookingReference
            ]);
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'booking_reference' => $bookingReference,
                'payment_amount' => $booking->deposit_amount,
                'payment_method' => $validatedData['payment_method'],
                'redirect_url' => route('client.bookings') // Use correct route name
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            // Log validation errors
            Log::warning('Payment validation failed', [
                'errors' => $ve->errors(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Validation failed: ' . implode(', ', \Illuminate\Support\Arr::flatten($ve->errors()))
            ], 422);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Payment processing error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'An error occurred during payment processing. Please try again later. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function submitInquiry(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'property_id' => 'required|exists:addproperties,property_id', // Changed from 'id' to 'property_id'
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:20',
            'message' => 'required|string|max:1000'
        ]);

        // Get the property details
        $property = DB::table('addproperties')->where('property_id', $validatedData['property_id'])->first(); // Changed to use where with property_id
        
        if (!$property) {
            return response()->json(['success' => false, 'message' => 'Property not found.'], 404);
        }

        // Get the property owner's email from the users table using user_id
        $ownerUser = DB::table('users')->where('user_id', $property->user_id)->first();
        
        if (!$ownerUser) {
            return response()->json(['success' => false, 'message' => 'Property owner not found.'], 404);
        }

        // Create notification for the property owner
        $notificationData = [
            'property_id' => $property->property_id, // Changed from 'id' to 'property_id'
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
            $ownerUser->user_id, // Owner's user ID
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
            'user_id' => $ownerUser->user_id, // Owner's user_id from users table
            'name' => $validatedData['name'], // Client's name
            'message' => $inquiryMessage,
            'sender_type' => 'client', // New sender type for inquiries
            'property_id' => $property->property_id, // Changed from 'id' to 'property_id'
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
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        $user = [
            'id'    => $userId,
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'), // Add avatar
        ];

        // Get count of pending rental requests for notification badge (if user is logged in)
        $pendingRentalRequestsCount = 0;
        if ($userId) {
            $pendingRentalRequestsCount = DB::table('bookings')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                ->where('bookings.client_id', $userId)
                ->where('bookings.status', 'completed')
                ->count();
        }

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

        return view('Client/landingpage', compact('user', 'properties', 'locations', 'rentalTypes', 'pendingRentalRequestsCount'));
    }


    public function ClientFindingApartment(Request $request)
    {
        // Get user ID from session
        $userId = $request->session()->get('user_id');
        
        // Get user data from session
        $user = [
            'id'    => $userId,
            'name'  => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'role'  => $request->session()->get('user_role'),
            'avatar' => $request->session()->get('user_avatar'), // Add avatar
        ];
        
        // Get count of pending rental requests for notification badge (if user is logged in)
        $pendingRentalRequestsCount = 0;
        if ($userId) {
            $pendingRentalRequestsCount = DB::table('bookings')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                ->where('bookings.client_id', $userId)
                ->where('bookings.status', 'completed')
                ->count();
        }
        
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

        return view('Client/findingapartment', compact('user', 'properties', 'locations', 'rentalTypes', 'propertyTypes', 'pendingRentalRequestsCount'));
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

        // Get count of pending rental requests for notification badge
        $pendingRentalRequestsCount = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->where('bookings.client_id', $userId)
            ->where('bookings.status', 'completed')
            ->count();

        return view('client.dashboard', compact('user', 'pendingRentalRequestsCount'));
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

        // Get rental requests for completed rentals where the client might want to continue renting
        $rentalRequests = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->select(
                'bookings.booking_id',
                'bookings.property_id',
                'bookings.status',
                'bookings.created_at',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location'
            )
            ->where('bookings.client_id', $userId)
            ->where('bookings.status', 'completed')
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        // Get count of pending rental requests for notification badge
        $pendingRentalRequestsCount = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->where('bookings.client_id', $userId)
            ->where('bookings.status', 'completed')
            ->count();

        return view('client.account', compact('user', 'rentalRequests', 'pendingRentalRequestsCount'));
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
                ->where('user_id', $userId)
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
            'avatar' => $request->session()->get('user_avatar'),
        ];
        
        // Get all bookings for this client
        $bookings = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->select(
                'bookings.*',
                'addproperties.apartment as property_name',
                'addproperties.location as property_location',
                'addproperties.rental_type as rental_type'
            )
            ->where('bookings.client_id', $userId)
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        // Get count of pending rental requests for notification badge
        $pendingRentalRequestsCount = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->where('bookings.client_id', $userId)
            ->where('bookings.status', 'completed')
            ->count();

        return view('client.mybookings', compact('user', 'bookings', 'pendingRentalRequestsCount'));
    }
    
    /**
     * Get booking details by ID for client
     */
    public function getClientBookingDetails(Request $request, $bookingId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to view booking details.'
                ], 401);
            }
            
            // Find the booking with related data
            $booking = DB::table('bookings')
                ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
                ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
                ->leftJoin('users as owners', 'bookings.owner_id', '=', 'owners.user_id')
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
                ->where('bookings.booking_id', $bookingId)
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
            \Illuminate\Support\Facades\Log::error('Error fetching client booking details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching booking details.'
            ], 500);
        }
    }

    public function inquiry(Request $request)
    {
        // Get user data from session
        $userId = $request->session()->get('user_id');
        $userEmail = $request->session()->get('user_email');
        $userName = $request->session()->get('user_name');
        
        // Check if user is logged in
        if (!$userId || !$userEmail || !$userName) {
            return redirect()->route('login')->withErrors(['auth' => 'Please log in to view inquiries.']);
        }
        
        // Get user details
        $user = DB::table('users')->where('user_id', $userId)->first();
        
        if (!$user) {
            return redirect()->route('login')->withErrors(['auth' => 'User not found.']);
        }
        
        // Check if user is a client
        if (strtolower($user->role) !== 'client') {
            // Redirect based on role
            if (strtolower($user->role) === 'landlord') {
                return redirect()->route('owner.dashboard');
            } elseif (strtolower($user->role) === 'admin') {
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
                'users.email as owner_email',
                DB::raw('MAX(messages.created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN messages.is_read = 0 AND messages.sender_type NOT IN ("client", "owner_reply_to_client") THEN 1 END) as unread_count'),
                DB::raw('MIN(addproperties.property_id) as property_id'),
                DB::raw('MIN(addproperties.owner_name) as owner_name')
            )
            ->leftJoin('users', 'messages.user_id', '=', 'users.user_id')
            ->leftJoin('addproperties', 'users.user_id', '=', 'addproperties.user_id')
            ->where('messages.name', $userName) // Client's name
            ->where(function($query) {
                $query->where('messages.sender_type', 'client')
                      ->orWhere('messages.sender_type', 'owner_reply_to_client');
            })
            ->groupBy('users.email', 'messages.name')
            ->orderBy('last_message_time', 'desc')
            ->get();
            
        // Get count of pending rental requests for notification badge
        $pendingRentalRequestsCount = DB::table('bookings')
            ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
            ->where('bookings.client_id', $userId)
            ->where('bookings.status', 'completed')
            ->count();
            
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
            $property = DB::table('addproperties')->where('property_id', $propertyId)->first();
            
            if ($property) {
                $selectedPropertyId = $propertyId;
                
                // Try to get additional owner information from users table
                $ownerUser = DB::table('users')
                    ->where('user_id', $property->user_id) // Changed from email to user_id
                    ->where('role', 'landlord')
                    ->first();
                
                // If we found the owner in users table, add their information to the property object
                if ($ownerUser) {
                    $property->contact_number = $ownerUser->contact_number ?? null;
                    $property->email = $ownerUser->email ?? null; // Add this line to include owner's email
                    // Convert avatar path to full URL if it exists
                    // Avatar is stored as 'uploads/filename' in the database, so we can use asset() directly
                    $property->avatar = $ownerUser->avatar ? asset($ownerUser->avatar) : null;
                }
                
                // Get the owner's user_id
                $owner = DB::table('users')->where('user_id', $property->user_id)->first(); // Changed from email to user_id
                
                // Get all messages for this property inquiry
                // This should include both client messages and owner replies
                if ($owner) {
                    $messages = DB::table('messages')
                        ->where('user_id', $owner->user_id) // Owner's user_id
                        ->where('name', $userName) // Client's name
                        ->where(function($query) {
                            $query->where('sender_type', 'client')
                                  ->orWhere('sender_type', 'owner_reply_to_client');
                        })
                        ->orderBy('created_at', 'asc')
                        ->get();
                    
                    // Mark owner messages as read for the client
                    DB::table('messages')
                        ->where('user_id', $owner->user_id)
                        ->where('name', $userName)
                        ->where('sender_type', 'owner_reply_to_client')
                        ->update(['is_read' => true, 'updated_at' => now()]);
                }
                    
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

        return view('client.inquiry', compact('user', 'allInquiries', 'selectedPropertyId', 'property', 'messages', 'pendingRentalRequestsCount'));
    }
    
    // Method to handle client inquiry replies
    public function replyToInquiry(Request $request)
    {
        try {
            // Validate the request
            $validatedData = $request->validate([
                'message' => 'required|string|max:1000',
                'property_id' => 'required|exists:addproperties,property_id', // Changed from 'id' to 'property_id'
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
            $property = DB::table('addproperties')->where('property_id', $validatedData['property_id'])->first(); // Changed to use where with property_id

            if (!$property) {
                return response()->json([
                    'success' => false,
                    'message' => 'Property not found.'
                ], 404);
            }

            // Get the owner's user_id from the property's user_id field
            $owner = DB::table('users')->where('user_id', $property->user_id)->first();

            if (!$owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Owner not found.'
                ], 404);
            }

            // Save client's reply to the messages table
            $data = [
                'user_id' => $owner->user_id, // Owner's user_id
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
                        'created_at' => date('M j, Y g:i A')
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send message. Please try again.'
                ], 500);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error in replyToInquiry: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while sending the message. Please try again.'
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
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to cancel bookings.'
                ], 401);
            }
            
            // Find the booking
            $booking = DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->where('client_id', $userId)
                ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found or you do not have permission to cancel it.'
                ], 404);
            }

            // Check if booking can be cancelled (only pending or reserved bookings)
            if (!in_array($booking->status, ['pending', 'reserved'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This booking cannot be cancelled at this stage.'
                ], 400);
            }

            // Update the booking status
            DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Booking cancelled successfully.'
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error cancelling booking: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while cancelling the booking.'
            ], 500);
        }
    }
    
    public function deleteBooking(Request $request, $bookingId)
    {
        try {
            // Get user ID from session
            $userId = $request->session()->get('user_id');
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to delete bookings.'
                ], 401);
            }
            
            // Find the booking
            $booking = DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->where('client_id', $userId)
                ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found or you do not have permission to delete it.'
                ], 404);
            }

            // Check if booking can be deleted (only cancelled bookings)
            if ($booking->status !== 'cancelled') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only cancelled bookings can be deleted.'
                ], 400);
            }

            // Delete the booking
            DB::table('bookings')
                ->where('booking_id', $bookingId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Booking deleted successfully.'
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting booking: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the booking.'
            ], 500);
        }
    }

    /**
     * Handle tenant's response to continue renting
     */
    public function continueRenting(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'property_id' => 'required|integer|exists:addproperties,property_id',
                'response' => 'required|string|in:yes,no'
            ]);

            // Get user ID from session
            $userId = $request->session()->get('user_id');

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to continue.'
                ], 401);
            }

            // Get the property
            $property = DB::table('addproperties')
                ->where('property_id', $request->property_id)
                ->first();

            if (!$property) {
                return response()->json([
                    'success' => false,
                    'message' => 'Property not found.'
                ], 404);
            }

            if ($request->response === 'yes') {
                // Redirect to booking page for this property
                return response()->json([
                    'success' => true,
                    'redirect' => route('client.booking', ['property_id' => $request->property_id]),
                    'message' => 'Redirecting to booking page...'
                ]);
            } else {
                // Tenant does not want to continue renting
                // The property status will be automatically set to 'available' when the booking status is completed
                // This is handled by the BookingStatusManager
                
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you for your response. The property will be made available for other tenants.'
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request.'
            ], 500);
        }
    }

}