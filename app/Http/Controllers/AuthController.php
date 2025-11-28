<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
Use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyEmail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //show register form
    public function showRegister()
    {
        return view('auth.register');
    }

    //register user
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        //create user with token
        $token = Str::random(32);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'verification_token' => $token
        ]);

        //send verification email
        Mail::to($user->email)->send(new VerifyEmail($user));

        return redirect()->route('login')->with('success', 'Registration successful! Please check your email to verify your account.');
    }

    //verify email
    public function verifyEmail($token)
    {
        $user = User::where('verification_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid verification token.');
        }

        $user->email_verified_at = now();
        $user->verification_token = null;
        $user->save();

        return redirect()->route('login')->with('success', 'Email verified successfully. You can now log in.');
    
    }

    //show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    //handle login
    public function login(Request $request)
    {
        $credentials = $request->only(['email','password']);

        if (Auth::attempt($credentials)) {
            if (is_null(Auth::user()->email_verified_at)) {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Please verify your email first.');
            }
            return redirect()->intended('/home');
        }

        return back()->with([
            'error' => 'Invalid credentials.',
        ]);
    }

    //handle logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }
}