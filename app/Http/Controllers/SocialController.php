<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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

        $user = DB::table('users')
                    ->where('google_id', $googleUser->id)
                    ->orWhere('email', $googleUser->email)
                    ->first();

        if ($user) {
            // If existing user but no google_id, update it
            if (!$user->google_id) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar, // Store Google avatar
                        'updated_at' => now(),
                    ]);

                // refresh record
                $user = DB::table('users')->where('id', $user->id)->first();
            } else {
                // Update avatar if it's not already set
                if (!$user->avatar) {
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update([
                            'avatar' => $googleUser->avatar,
                            'updated_at' => now(),
                        ]);
                    
                    // refresh record
                    $user = DB::table('users')->where('id', $user->id)->first();
                }
            }
        } else {
            // Insert new user with default role = client
            $userId = DB::table('users')->insertGetId([
                'name'       => $googleUser->name,
                'email'      => $googleUser->email,
                'password'   => Hash::make('Password@1234'),
                'google_id'  => $googleUser->id,
                'avatar'     => $googleUser->avatar, // Store Google avatar
                'role'       => 'client',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $user = DB::table('users')->where('id', $userId)->first();
        }

        // ✅ Save session (instead of Auth::login)
        $request->session()->put('user_id', $user->id);
        $request->session()->put('user_name', $user->name);
        $request->session()->put('user_email', $user->email);
        $request->session()->put('user_role', $user->role);
        $request->session()->put('user_avatar', $user->avatar); // Store avatar in session

        // ✅ Redirect based on role
        if (strtolower($user->role) === 'landlord') {
            return redirect('/owner/dashboard');
        } elseif (strtolower($user->role) === 'client') {
            return redirect('/'); 
        } elseif (strtolower($user->role) === 'admin') {
            return redirect('/admin/dashboard');
        }

    } catch (\Exception $e) {
        // Log the error for debugging
        \Log::error('Google authentication error: ' . $e->getMessage());
        return redirect('/login')->with('error', 'Google authentication failed.');
    }
}
}