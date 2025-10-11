<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function googleLogin()
    {
        return Socialite::driver('google')->redirect();
    }

    public function googleAuthentication(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Check if user exists with google_id or email
            $user = DB::table('users')
                        ->where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if ($user) {
                // If existing user but no google_id, update it
                if (!$user->google_id) {
                    DB::table('users')
                        ->where('user_id', $user->user_id)
                        ->update([
                            'google_id' => $googleUser->id,
                            'avatar' => $googleUser->avatar, // Store Google avatar
                            'updated_at' => now(),
                        ]);

                    // Refresh record
                    $user = DB::table('users')->where('user_id', $user->user_id)->first();
                } else {
                    // Update avatar if it's not already set or if Google provides a new one
                    if ($googleUser->avatar && $googleUser->avatar != $user->avatar) {
                        DB::table('users')
                            ->where('user_id', $user->user_id)
                            ->update([
                                'avatar' => $googleUser->avatar,
                                'updated_at' => now(),
                            ]);
                        
                        // Refresh record
                        $user = DB::table('users')->where('user_id', $user->user_id)->first();
                    }
                }
            } else {
                // Insert new user with default role = client
                $userId = DB::table('users')->insertGetId([
                    'name'       => $googleUser->name,
                    'email'      => $googleUser->email,
                    'password'   => Hash::make('Password@1234'), // Default password for social login
                    'google_id'  => $googleUser->id,
                    'avatar'     => $googleUser->avatar, // Store Google avatar
                    'role'       => 'client',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $user = DB::table('users')->where('user_id', $userId)->first();
            }

            // Save session (instead of Auth::login)
            $request->session()->put('user_id', $user->user_id);
            $request->session()->put('user_name', $user->name);
            $request->session()->put('user_email', $user->email);
            $request->session()->put('user_role', $user->role);
            $request->session()->put('user_avatar', $user->avatar); // Store avatar in session

            // Redirect based on role
            if (strtolower($user->role) === 'landlord') {
                return redirect('/owner/dashboard')->with('success', 'Successfully logged in with Google!');
            } elseif (strtolower($user->role) === 'client') {
                return redirect('/')->with('success', 'Successfully logged in with Google!');
            } elseif (strtolower($user->role) === 'admin') {
                return redirect('/admin/dashboard')->with('success', 'Successfully logged in with Google!');
            } else {
                return redirect('/')->with('success', 'Successfully logged in with Google!');
            }

        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Google authentication error: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Google authentication failed. Please try again.');
        }
    }
}