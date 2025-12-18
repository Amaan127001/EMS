<?php

namespace App\Http\Controllers;

use App\Models\Qualification;
use App\Models\User;
use App\Models\Experience;
use App\Models\PermanentAdd;
use App\Models\CurrentAdd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DashboardController extends \Illuminate\Routing\Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show profile/dashboard page (user + relations)
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user()->load(['qualifications', 'experiences', 'permanentAdd', 'currentAdd']);
        return view('dashboard.profile', compact('user'));
    }

    /**
     * Update profile fields (name, dob, profile_pic).
     * Supports AJAX requests with JSON response.
     */
    public function updateProfile(Request $request, User $user)
    {
        $rules = [
            'name' => 'nullable|string|max:255',
            'dob' => 'nullable|date|before:'.now()->subYears(15)->toDateString(),
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->filled('name')) {
            $user->name = $request->name;
        }

        if ($request->filled('dob')) {
            $user->dob = $request->dob;
        }

        if ($request->hasFile('profile_pic')) {
            // delete old
            if ($user->profile_pic && Storage::disk('public')->exists($user->profile_pic)) {
                Storage::disk('public')->delete($user->profile_pic);
            }
            $file = $request->file('profile_pic');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $sanitizedName = Str::slug($originalName);
            $filename = $sanitizedName . '_' . uniqid() . '.' . $extension;
            $path = $file->storeAs('profile_pics', $filename, 'public');
            $user->profile_pic = $path;
        }

        $user->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'profile_pic_url' => $user->profile_pic ? asset('storage/' . $user->profile_pic) : null
            ]);
        }

        return redirect()->back()->with('success', 'Profile updated.');
    }

    /**
     * Update addresses (permanent and/or current).
     * Supports AJAX requests with JSON response.
     */
    public function updateAddresses(Request $request, User $user)
    {
        $rules = [
            'permanent.line1' => 'nullable|string|max:255',
            'permanent.line2' => 'nullable|string|max:255',
            'permanent.city' => 'nullable|string|max:100',
            'permanent.state' => 'nullable|string|max:100',

            'current.line1' => 'nullable|string|max:255',
            'current.line2' => 'nullable|string|max:255',
            'current.city' => 'nullable|string|max:100',
            'current.state' => 'nullable|string|max:100',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Permanent address
        if ($request->filled('permanent')) {
            $perm = $user->permanentAdd;
            $data = $request->input('permanent');
            if ($perm) {
                $perm->update(array_filter($data, fn($v) => !is_null($v) && trim($v) !== ''));
            } else {
                $user->permanentAdd()->create(array_filter($data, fn($v) => !is_null($v) && trim($v) !== ''));
            }
        }

        // Current address
        if ($request->has('current')) {
            $curr = $user->currentAdd;
            $data = $request->input('current');
            if ($curr) {
                $curr->update(array_filter($data, fn($v) => !is_null($v) && trim($v) !== ''));
            } else {
                $user->currentAdd()->create(array_filter($data, fn($v) => !is_null($v) && trim($v) !== ''));
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Address updated successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Addresses updated.');
    }

    /**
     * QUALIFICATIONS
     */

    public function addQualification(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $qualification = new Qualification(['title' => $request->title]);
        $user->qualifications()->save($qualification);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Qualification added successfully',
                'qualification' => $qualification
            ]);
        }

        return redirect()->back()->with('success', 'Qualification added.');
    }

    public function updateQualification(Request $request, Qualification $qualification)
    {
        $user = Auth::user();
        if ($qualification->user_id !== $user->id && !$user->is_admin) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $qualification->update(['title' => $request->title]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Qualification updated successfully',
                'qualification' => $qualification
            ]);
        }

        return redirect()->back()->with('success', 'Qualification updated.');
    }

    public function removeQualification(Qualification $qualification)
    {
        $user = Auth::user();
        if ($qualification->user_id !== $user->id && !$user->is_admin) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $qualification->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Qualification deleted successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Qualification removed.');
    }

    /**
     * EXPERIENCES
     */

    public function addExperience(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $experience = new Experience(['title' => $request->title]);
        $user->experiences()->save($experience);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Experience added successfully',
                'experience' => $experience
            ]);
        }

        return redirect()->back()->with('success', 'Experience added.');
    }

    public function updateExperience(Request $request, Experience $experience)
    {
        $user = Auth::user();
        if ($experience->user_id !== $user->id && !$user->is_admin) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $experience->update(['title' => $request->title]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Experience updated successfully',
                'experience' => $experience
            ]);
        }

        return redirect()->back()->with('success', 'Experience updated.');
    }

    public function removeExperience(Experience $experience)
    {
        $user = Auth::user();
        if ($experience->user_id !== $user->id && !$user->is_admin) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $experience->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Experience deleted successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Experience removed.');
    }

}