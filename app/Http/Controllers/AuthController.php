<?php

namespace App\Http\Controllers;

use App\Models\AiCredit;
use App\Models\Department;
use App\Models\University;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            $msg = 'Welcome back, ' . $user->name . '!';
            return redirect()->intended(route('dashboard'))->with('success', $msg);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        $universities = University::where('is_active', true)->get();
        return view('auth.register', compact('universities'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,club_rep,designer,supplier',
            'phone' => 'nullable|string|max:20',
            'university_id' => 'nullable|exists:universities,id',
            'student_id' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'university_id' => $validated['university_id'] ?? null,
            'student_id' => $validated['student_id'] ?? null,
            'status' => 'active',
        ]);

        // Allocate starter AI credits
        AiCredit::create([
            'user_id' => $user->id,
            'balance' => 25,
            'total_used' => 0,
            'tier' => $user->role === 'club_rep' ? 'club' : ($user->role === 'designer' ? 'pro' : 'standard'),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Account created successfully! 25 free AI generation credits have been added to your studio.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'You have been logged out.');
    }
}

