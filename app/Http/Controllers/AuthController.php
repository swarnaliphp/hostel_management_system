<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    /* ================= LOGIN ================= */

    public function login()
    {
        return view('auth.login');
    }

    public function loginpost(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

         $remember = $request->filled('remember');

        if (!Auth::attempt(
            $request->only('email', 'password'),
            $remember
        )) {
            return back()->withErrors([
                'email' => 'Invalid credentials',
            ]);
        }

        

        // 🚫 Block unverified users
        if (!Auth::user()->hasVerifiedEmail()) {
            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Please verify your email before login.']);
        }

        $request->session()->regenerate();

        // 🚦 Role based redirect
        return $this->redirectByRole(Auth::user());
    }

    /* ================= REGISTER ================= */

    public function register()
    {
        return view('auth.register');
    }

    public function registersave(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:admin,staff,student',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
            'is_active'=> 1,
        ]);

        // // 🔹 If user is student, create a linked student profile
        //     if ($data['role'] === 'student') {
        //         Student::create([
        //             'user_id' => $user->id,
        //             // Add any other fields here if required (like class, roll_no, etc.)
        //         ]);
        //     }

        // 📩 Send verification email
        event(new Registered($user));

        return redirect()->route('login')
            ->with('success', 'Registration successful. Please verify your email.');
    }

    /* ================= LOGOUT ================= */

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /* ================= ROLE REDIRECT ================= */

    private function redirectByRole($user)
    {
        return match ($user->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'staff'   => redirect()->route('staff.dashboard'),
            'student' => redirect()->route('home'),
            default   => redirect()->route('login'),
        };
    }
}
