<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Show login form
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        return view('auth.login');
    }

    // Show registration form
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
            'dob' => 'required|date|before:'.now()->subYears(15)->toDateString(),
            'profile_pic' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',

            // Qualifications (array of titles)
            'qualifications' => 'nullable|array',
            'qualifications.*' => 'required|string|max:255',

            // Experiences (array of titles)
            'experiences' => 'nullable|array',
            'experiences.*' => 'required|string|max:255',

            // Permanent Address
            'permanent_line1' => 'required|string|max:255',
            'permanent_line2' => 'nullable|string|max:255',
            'permanent_city' => 'required|string|max:100',
            'permanent_state' => 'required|string|max:100',

            // Current Address
            'current_line1' => 'required|string|max:255',
            'current_line2' => 'nullable|string|max:255',
            'current_city' => 'required|string|max:100',
            'current_state' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Handle profile picture upload
        $path = null;
        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $sanitizedName = Str::slug($originalName);
            $filename = $sanitizedName . '_' . uniqid() . '.' . $extension;
            $path = $file->storeAs('profile_pics', $filename, 'public');
        }

        // Use database transaction for data integrity
        DB::beginTransaction();

        try {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'dob' => $request->dob,
                'profile_pic' => $path,
            ]);

            // Create qualifications
            if ($request->filled('qualifications') && is_array($request->qualifications)) {
                foreach ($request->qualifications as $qualificationTitle) {
                    if (!empty($qualificationTitle)) {
                        $user->qualifications()->create([
                            'title' => $qualificationTitle
                        ]);
                    }
                }
            }

            // Create experiences
            if ($request->has('experiences') && is_array($request->experiences)) {
                foreach ($request->experiences as $experienceTitle) {
                    if (!empty($experienceTitle)) {
                        $user->experiences()->create([
                            'title' => $experienceTitle
                        ]);
                    }
                }
            }

            // Create permanent address
            $user->permanentAdd()->create([
                'line1' => $request->permanent_line1,
                'line2' => $request->permanent_line2,
                'city' => $request->permanent_city,
                'state' => $request->permanent_state,
            ]);

            // Create current address
            $user->currentAdd()->create([
                'line1' => $request->current_line1,
                'line2' => $request->current_line2,
                'city' => $request->current_city,
                'state' => $request->current_state,
            ]);

            DB::commit();

            Auth::login($user);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login successful',
                    'redirect' => route('dashboard.index')
                ], 200);
            }

            return redirect()->route('dashboard.index')->with('success', 'Registration successful!');
        } catch (\Exception $e) {
            DB::rollBack();

            // Delete uploaded file if exists
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['error' => 'Registration failed. Please try again.'])
                ->withInput();
        }
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $validator = Validator::make($credentials, [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            // Check if it's an AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Attempt authentication
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Check if it's an AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login successful',
                    'redirect' => route('dashboard.index')
                ], 200);
            }

            return redirect()->intended(route('dashboard.index'))->with('success', 'Welcome back!');
        }

        // Authentication failed
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password'
            ], 401);
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out.');
    }
}
