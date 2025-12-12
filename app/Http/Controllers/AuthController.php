<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('Login.login'); 
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = DB::table('users')->where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Check if user account is approved
            if (strtolower($user->role) === 'landlord' && strtolower($user->status) !== 'approved') {
                return back()->withErrors([
                    'email' => 'Your landlord account is pending approval. Please wait for admin approval before logging in.',
                ])->withInput($request->only('email'));
            }
            
            $request->session()->put('user_id', $user->user_id);
            $request->session()->put('user_name', $user->name);
            $request->session()->put('user_email', $user->email);
            $request->session()->put('user_role', $user->role);
            $request->session()->put('user_avatar', $user->profile_picture); // Store avatar in session

            if (strtolower($user->role) === 'landlord') {
                return redirect('/owner/dashboard');
            } elseif (strtolower($user->role) === 'client') {
                return redirect('/');
            } elseif (strtolower($user->role) === 'admin') {
                return redirect('/admin/dashboard');
            } else {
                return redirect('/'); 
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        // Clear all session data
        $request->session()->flush();
        
        // Regenerate session ID for security
        $request->session()->regenerate();
        
        // Redirect to login page
        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }

    public function showRegisterForm()
    {
        return view('Login.register'); 
    }

    public function showLandlordRegisterForm()
    {
        return view('Login.landlord-register'); 
    }
  
    public function registerLandlord(Request $request)
    {
        try {
            Log::info('Landlord registration attempt', ['request_data' => $request->all()]);

            // Validate input
            $request->validate([
                // Personal Information
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone_number' => 'required|string|max:20',
                'password' => 'required|string|min:6|confirmed',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',

                // Identity Verification
                'valid_id_type' => 'nullable|string|max:50',
                'valid_id_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
                'selfie_with_id' => 'nullable|file|mimes:jpeg,png,jpg|max:5120',
                'proof_of_billing' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',

                // Property Ownership Verification
                'ownership_type' => 'nullable|string|in:owner,manager',
                'land_title_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
                'lease_authority_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
                'business_permit_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',

                // Business Details
                'business_name' => 'nullable|string|max:255',
                'tin_number' => 'nullable|string|max:50',
                'number_of_rental_units' => 'nullable|integer|min:1',
                'primary_property_location' => 'nullable|string|max:255',

                // Payout Details
                'gcash_name' => 'required|string|max:255',
                'gcash_number' => 'required|string|max:20',
                'gcash_qr_code' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            Log::info('Validation passed for landlord registration');

            // Handle file uploads
            $profilePicturePath = null;
            $validIdDocumentPath = null;
            $selfieWithIdPath = null;
            $proofOfBillingPath = null;
            $landTitleDocumentPath = null;
            $leaseAuthorityDocumentPath = null;
            $businessPermitDocumentPath = null;
            $gcashQrCodePath = null;

            // Create directories if they don't exist
            $directories = [
                'landlord_details/profile_pictures',
                'landlord_details/valid_ids',
                'landlord_details/selfies',
                'landlord_details/proof_of_billing',
                'landlord_details/land_titles',
                'landlord_details/lease_authority',
                'landlord_details/business_permits',
                'landlord_details/gcash_qr_codes'
            ];

            foreach ($directories as $directory) {
                $path = storage_path('app/public/' . $directory);
                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }
            }

            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/landlord_details/profile_pictures'), $fileName);
                $profilePicturePath = 'landlord_details/profile_pictures/' . $fileName;
            }

            if ($request->hasFile('valid_id_document')) {
                $file = $request->file('valid_id_document');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/landlord_details/valid_ids'), $fileName);
                $validIdDocumentPath = 'landlord_details/valid_ids/' . $fileName;
            }

            if ($request->hasFile('selfie_with_id')) {
                $file = $request->file('selfie_with_id');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/landlord_details/selfies'), $fileName);
                $selfieWithIdPath = 'landlord_details/selfies/' . $fileName;
            }

            if ($request->hasFile('proof_of_billing')) {
                $file = $request->file('proof_of_billing');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/landlord_details/proof_of_billing'), $fileName);
                $proofOfBillingPath = 'landlord_details/proof_of_billing/' . $fileName;
            }

            if ($request->hasFile('land_title_document')) {
                $file = $request->file('land_title_document');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/landlord_details/land_titles'), $fileName);
                $landTitleDocumentPath = 'landlord_details/land_titles/' . $fileName;
            }

            if ($request->hasFile('lease_authority_document')) {
                $file = $request->file('lease_authority_document');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/landlord_details/lease_authority'), $fileName);
                $leaseAuthorityDocumentPath = 'landlord_details/lease_authority/' . $fileName;
            }

            if ($request->hasFile('business_permit_document')) {
                $file = $request->file('business_permit_document');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/landlord_details/business_permits'), $fileName);
                $businessPermitDocumentPath = 'landlord_details/business_permits/' . $fileName;
            }

            if ($request->hasFile('gcash_qr_code')) {
                $file = $request->file('gcash_qr_code');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/landlord_details/gcash_qr_codes'), $fileName);
                $gcashQrCodePath = 'landlord_details/gcash_qr_codes/' . $fileName;
            }

            // Insert data into users table
            $insertData = [
                'name' => $request->full_name,
                'email' => $request->email,
                'contact_number' => $request->phone_number,
                'role' => 'landlord',
                'password' => Hash::make($request->password),
                'profile_picture' => $profilePicturePath,
                'valid_id_type' => $request->valid_id_type,
                'valid_id_document' => $validIdDocumentPath,
                'selfie_with_id' => $selfieWithIdPath,
                'proof_of_billing' => $proofOfBillingPath,
                'ownership_type' => $request->ownership_type,
                'land_title_document' => $landTitleDocumentPath,
                'lease_authority_document' => $leaseAuthorityDocumentPath,
                'business_permit_document' => $businessPermitDocumentPath,
                'business_name' => $request->business_name,
                'tin_number' => $request->tin_number,
                'number_of_rental_units' => $request->number_of_rental_units,
                'primary_property_location' => $request->primary_property_location,
                'gcash_name' => $request->gcash_name,
                'gcash_number' => $request->gcash_number,
                'gcash_qr_code' => $gcashQrCodePath,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            Log::info('Inserting landlord data', ['data' => $insertData]);

            DB::table('users')->insert($insertData);

            // Return to the same page with a success flag
            return redirect()->back()->with('registration_success', true)->with('success_message', 'Landlord account created successfully! Please login.');
        } catch (\Exception $e) {
            Log::error('Landlord registration error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return back()->withErrors([
                'error' => 'An error occurred during registration. Please try again. Error: ' . $e->getMessage()
            ])->withInput($request->except('password', 'password_confirmation'));
        }
    }
    
    public function registerTenant(Request $request)
    {
        try {
            // Validate input
            $request->validate([
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone_number' => 'required|string|max:20',
                'password' => 'required|string|min:6|confirmed',
                'valid_id_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
            ]);

            // Handle file upload for valid ID
            $validIdDocumentPath = null;
            if ($request->hasFile('valid_id_document')) {
                $validIdDocumentPath = $request->file('valid_id_document')->store('images/tenant_ids', 'public');
            }

            // Insert data into users table
            $insertData = [
                'name' => $request->full_name,
                'email' => $request->email,
                'contact_number' => $request->phone_number,
                'role' => 'client',
                'password' => Hash::make($request->password),
                'valid_id_document' => $validIdDocumentPath,
                'status' => 'approved', // Tenants are automatically approved
                'created_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('users')->insert($insertData);

            // Return to the same page with a success flag
            return redirect()->back()->with('registration_success', true)->with('success_message', 'Tenant account created successfully! Please login.');
        } catch (\Exception $e) {
            Log::error('Tenant registration error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return back()->withErrors([
                'error' => 'An error occurred during registration. Please try again. Error: ' . $e->getMessage()
            ])->withInput($request->except('password', 'password_confirmation'));
        }
    }
    
    public function showTenantRegisterForm()
    {
        return view('Login.tenant-register'); 
    }
}