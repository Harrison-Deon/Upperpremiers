<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Show /admin page: either create form or login form
    public function show()
    {
        $hasAdmin = Admin::exists();
        return view('admin', ['hasAdmin' => $hasAdmin]);
    }

    // Create the first superadmin
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required','email','max:255', Rule::unique('admins','email')],
            'password' => ['required','string','min:8'],
        ]);

        $admin = Admin::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Log them in by storing admin id in session
        session()->put('admin_id', $admin->id);

        // Update last_login since they're created+logged in now
        $admin->update(['last_login' => now()]);

        return redirect()->route('dashboard');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string'],
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (! $admin || ! Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }

        // Set session and update last_login
        session()->put('admin_id', $admin->id);
        $admin->update(['last_login' => now()]);

        return redirect()->route('dashboard');
    }

    // Logout
    public function logout()
    {
        session()->forget('admin_id');
        session()->regenerate(); // security
        return redirect()->route('admin');
    }
}
