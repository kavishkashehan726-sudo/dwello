<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show the register page (resources/views/auth/register.blade.php)
    public function showRegister()
    {
        return view('auth.register');
    }

    // Runs when the register form is submitted
    public function register(Request $request)
    {
        // 1. Check the input. If anything fails, Laravel goes back to the
        //    form and shows the errors automatically.
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users', // no duplicate emails
            'password' => 'required|string|min:8|confirmed',     // must match password_confirmation
        ]);

        // 2. Save the user. Hash::make scrambles the password,
        //    so the real password is never stored in the database.
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // 3. Log them in straight away and send them to the listings page
        Auth::login($user);
        return redirect()->route('properties.index');
    }

    // Show the login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Runs when the login form is submitted
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt checks the email and password against the database
        if (Auth::attempt($credentials)) {
            // Make a new session ID (a security step against session hijacking)
            $request->session()->regenerate();
            return redirect()->intended(route('properties.index'));
        }

        // Wrong email or password: go back with an error, keeping the email typed
        return back()
            ->withErrors(['email' => 'These credentials do not match our records.'])
            ->onlyInput('email');
    }

    // Runs when the Logout button is pressed
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();      // destroy the old session
        $request->session()->regenerateToken(); // new CSRF token
        return redirect()->route('home');
    }
}