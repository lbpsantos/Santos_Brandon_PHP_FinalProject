<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * AuthController handles user authentication (login/logout)
 * Manages user session creation and termination
 */
class AuthController extends Controller
{
    /**
     * Display the login form
     * Redirects authenticated users to home
     * 
     * @return \Illuminate\View\View The login view
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Authenticate user credentials and create session
     * Validates username and password against database
     * 
     * @param LoginRequest $request Validated login form data
     * @return \Illuminate\Http\RedirectResponse Redirect to home on success or back on failure
     */
    public function login(LoginRequest $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        // Try to find the user by username
        $user = User::where('username', $username)->first();

        if ($user && Hash::check($password, $user->password)) {
            // Set user in session
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Welcome back!');
        }

        return back()->withInput($request->only('username'))->with('error', 'Invalid username or password.');
    }

    /**
     * Logout user and destroy session
     * Clears all session data and redirects to login page
     * 
     * @return \Illuminate\Http\RedirectResponse Redirect to login page
     */
    public function logout()
    {
        Auth::logout();
        session()->flush();
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
