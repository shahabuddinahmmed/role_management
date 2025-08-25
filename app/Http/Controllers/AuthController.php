<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use Auth;
use Hash;
use App\Models\User; // Import the User model

class AuthController extends Controller
{
    // Login view
    public function login(){
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // Process login
    public function auth_login(AuthRequest $request){
        $remember = $request->filled('remember');
        
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            return redirect()->route('dashboard');
        } else {
            return redirect()->back()->with('error', 'Invalid email or password.');
        }
    }

    // Registration view
    public function register() {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function auth_register(AuthRequest $request)
    {
        // dd($request->all()); 
        
        // Proceed with user creation if no issues
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password
        ]);

        // Log the user in
        Auth::login($user);

        // Redirect to dashboard or any other route after successful registration
        return redirect()->route('dashboard')->with('success', 'Registration successful.');
    }



    // Logout the user
    public function logout(){
        Auth::logout();
        return redirect()->route('login');
    }
}
