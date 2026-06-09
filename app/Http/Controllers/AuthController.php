<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $userService = new UserService();
        $userService->register($request);

        return redirect('/login')->with('success', 'Account created. Please log in.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $userService = new UserService();

        if (! $userService->login($request)) {
            return back()->withErrors(['email' => 'Invalid credentials or inactive account.'])->withInput();
        }

        return redirect('/')->with('success', 'Welcome back!');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out.');
    }
}
