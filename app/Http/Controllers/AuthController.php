<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
            $request->session()->put('user_id', $user->user_id);
            $request->session()->put('user_name', $user->name);
            $request->session()->put('user_email', $user->email);
            $request->session()->put('user_role', $user->role);
            $request->session()->put('user_avatar', $user->avatar); // Store avatar in session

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

    public function showRegisterForm()
    {
        return view('Login.register'); 
    }

    public function register(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'birthdate' => 'required|string|',
            'phoneNumber' => 'required|integer|',
            'password' => 'required|string|min:6|confirmed', 
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'birthdate' => $request->birthdate,
            'contact_number' => $request->phoneNumber,
            'password' => Hash::make($request->password),
            'role' => 'client',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully! Please login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'You have been logged out!');
    }
}