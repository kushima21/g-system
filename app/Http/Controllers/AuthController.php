<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /* =========================
        LOGIN (VIEW)
    ========================== */
    public function login()
    {
        return view('auth.login');
    }

    /* =========================
        LOGIN (POST)
    ========================== */
    public function LoginPost(Request $request)
    {
        $request->validate([
            'login'    => 'required',
            'password' => 'required',
        ]);

        $login    = $request->login;
        $password = $request->password;

        // Check if email or studentID
        $isEmail = filter_var($login, FILTER_VALIDATE_EMAIL);

        $user = $isEmail
            ? User::where('email', $login)->first()
            : User::where('studentID', $login)->first();

        if (!$user) {
            return back()->withErrors([
                'login' => 'No account found for the provided email or student ID.'
            ]);
        }

        // Email domain check
        if ($isEmail && !str_ends_with($login, '@ckcm.edu.ph')) {
            return back()->withErrors([
                'login' => 'Only @ckcm.edu.ph emails are allowed.'
            ]);
        }

        // Password check
        if (!Hash::check($password, $user->password)) {
            return back()->withErrors([
                'password' => 'Incorrect password.'
            ]);
        }

        Auth::login($user);
        return redirect()->route('index')->with('success', 'Login Success');
    }

    /* =========================
        REGISTER (VIEW)
    ========================== */
    public function register()
    {
        $departments = Department::all();
        return view('auth.register', compact('departments'));
    }

    /* =========================
        REGISTER (POST)
    ========================== */
    public function RegisterPost(Request $request)
    {
        $request->validate([
            'studentID'        => 'required',
            'name'             => 'required',
            'gender'           => 'required',
            'email'            => 'required|email',
            'department'       => 'nullable',
            'password'         => 'required|min:4',
            'confirm_password' => 'required|same:password',
            'role'             => 'required',
        ]);

        User::create([
            'studentID'  => $request->studentID,
            'name'       => $request->name,
            'gender'     => $request->gender,
            'email'      => $request->email,
            'department' => $request->department,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
        ]);

        return redirect()->route('login')
            ->with('success', 'Account Created Successfully');
    }

    /* =========================
        GOOGLE LOGIN REDIRECT
    ========================== */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->redirect();
    }

    /* =========================
        GOOGLE CALLBACK
    ========================== */public function handleGoogleCallback()
{
    try {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->user();

        // CKCM email only
        if (!str_ends_with($googleUser->getEmail(), '@ckcm.edu.ph')) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Only @ckcm.edu.ph emails are allowed.']);
        }

        // Check if already registered
        $existingUser = User::where('email', $googleUser->getEmail())->first();

        // If user already completed registration → login & go dashboard
        if ($existingUser && $existingUser->studentID) {
            Auth::login($existingUser);
            return redirect()->route('index')
                ->with('success', 'Welcome back!');
        }

        // Store Google data in session
        session([
            'google_register' => [
                'name'      => $googleUser->getName(),
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]
        ]);

        // 🔥 DIRECT TO REGISTER PAGE
        return redirect()->route('register')
            ->with('info', 'Please complete your registration.');

    } catch (\Exception $e) {
        Log::error('Google Auth Error: ' . $e->getMessage());

        return redirect()->route('login')->withErrors([
            'error' => 'Google authentication failed.'
        ]);
    }
}

}
