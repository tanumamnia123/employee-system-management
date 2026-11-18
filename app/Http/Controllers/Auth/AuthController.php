<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    // login page show 
      public function showLogin()
    {
        return view('auth.login');
    }

    // Login 
   public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        // Logged-in user ko variable mein store kiya
        $user = Auth::user();

        // HR Login
       if ($user->hasRole('Human Resource')) {
    return redirect('/hr/dashboard');
}

        // Manager Login
        if ($user->hasRole('Manager')) {
            return redirect('/manager/dashboard');
        }

        // Employee Login
        if ($user->hasRole('Employee')) {
            return redirect('/employee/dashboard');
        }

        Auth::logout();

        return back()->withErrors([
            'email' => 'You are not authorized to access this login.',
        ]);
    }

    return back()->withErrors([
        'email' => 'Email or password is incorrect.',
    ])->onlyInput('email');
}

    // Logout 
    public function logout(Request $request)
    {
        // dd($request);
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

}
