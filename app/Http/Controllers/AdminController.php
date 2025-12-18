<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminController extends \Illuminate\Routing\Controller
{

    /**
     * Show admin login form
     */
    public function showLogin()
    {
        // Redirect if already authenticated as admin
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $credentials = $request->only('email', 'password');

        // Attempt to authenticate
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();

            // Check if user is admin
            if (!$user->is_admin) {
                Auth::logout();

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized. Admin access only.',
                        'errors' => ['email' => ['Unauthorized. Admin access only.']]
                    ], 403);
                }

                return redirect()->back()
                    ->withErrors(['email' => 'Unauthorized. Admin access only.'])
                    ->withInput($request->only('email'));
            }

            $request->session()->regenerate();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login successful',
                    'redirect' => route('admin.dashboard')
                ]);
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Not Authorised',
                'errors' => ['email' => ['Not Authorised']]
            ], 401);
        }

        return redirect()->back()
            ->withErrors(['email' => 'Not Authorised'])
            ->withInput($request->only('email'));
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully',
                'redirect' => route('admin.login')
            ]);
        }

        return redirect()->route('admin.login');
    }

    /**
     * Show admin dashboard with users list
     */
    public function dashboard(Request $request)
    {

        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('admin.login');
        }

        // Get all users except current admin with their qualifications
        $query = User::with(['qualifications', 'experiences'])
            ->where('id', '!=', Auth::id())
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $users = $query->paginate($perPage);

        // For Ajax requests (datatables, etc.)
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $users->map(function ($user) {
                    $qualifications = $user->qualifications;
                    $firstQual = $qualifications->first();
                    $remainingCountQual = $qualifications->count() - 1;
                    $experiences = $user->experiences;
                    $firstExp = $experiences->first();
                    $remainingCountExp = $experiences->count() - 1;

                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'profile_pic' => $user->profile_pic ? asset('storage/' . $user->profile_pic) : null,
                        'qualification_display' => $firstQual
                            ? $firstQual->title . ($remainingCountQual > 0 ? " +{$remainingCountQual}" : '')
                            : 'No qualifications',
                        'qualifications_count' => $qualifications->count(),
                        'experience_display' => $firstExp
                            ? $firstExp->title . ($remainingCountExp > 0 ? " +{$remainingCountExp}" : '')
                            : 'No qualifications',
                        'experience_count' => $experiences->count(),
                        'created_at' => $user->created_at->format('d M Y'),
                    ];
                }),
                'pagination' => [
                    'total' => $users->total(),
                    'per_page' => $users->perPage(),
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'from' => $users->firstItem(),
                    'to' => $users->lastItem(),
                ]
            ]);
        }

        return view('admin.dashboard', compact('users'));
    }

    /**
     * View specific user details
     */
    public function viewUser(Request $request, $id)
    {
        $user = User::with(['qualifications', 'experiences', 'permanentAdd', 'currentAdd'])
            ->findOrFail($id);

        // Prevent viewing own profile through this route
        if ($user->id === Auth::id()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot view your own profile through admin panel'
                ], 403);
            }
            abort(403, 'Cannot view your own profile through admin panel');
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'dob' => $user->dob ? $user->dob->format('d M Y') : null,
                    'age' => $user->age,
                    'profile_pic' => $user->profile_pic ? asset('storage/' . $user->profile_pic) : null,
                    'is_admin' => $user->is_admin,
                    'qualifications' => $user->qualifications->map(function ($qual) {
                        return [
                            'id' => $qual->id,
                            'title' => $qual->title,
                        ];
                    }),
                    'experiences' => $user->experiences->map(function ($exp) {
                        return [
                            'id' => $exp->id,
                            'title' => $exp->title,
                        ];
                    }),
                    'current_address' => $user->currentAdd ? [
                        'line1' => $user->currentAdd->line1,
                        'line2' => $user->currentAdd->line2,
                        'city' => $user->currentAdd->city,
                        'state' => $user->currentAdd->state,
                    ] : null,
                    'permanent_address' => $user->permanentAdd ? [
                        'line1' => $user->permanentAdd->line1,
                        'line2' => $user->permanentAdd->line2,
                        'city' => $user->permanentAdd->city,
                        'state' => $user->permanentAdd->state,
                    ] : null,
                    'created_at' => $user->created_at->format('d M Y, h:i A'),
                    'updated_at' => $user->updated_at->format('d M Y, h:i A'),
                ]
            ]);
        }

        // return view('admin.users.show', compact('user'));
        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * Delete user and all related data
     */
    public function deleteUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting own account
        if ($user->id === Auth::id()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete your own account'
                ], 403);
            }
            return redirect()->back()->with('error', 'Cannot delete your own account');
        }

        // Prevent deleting other admins (optional - remove if you want admins to delete other admins)
        if ($user->is_admin) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete admin accounts'
                ], 403);
            }
            return redirect()->back()->with('error', 'Cannot delete admin accounts');
        }

        try {
            // Delete profile picture if exists
            if ($user->profile_pic && Storage::disk('public')->exists($user->profile_pic)) {
                Storage::disk('public')->delete($user->profile_pic);
            }

            // Delete user (cascade will handle related records if configured)
            // Otherwise, manually delete related records
            // $user->qualifications()->delete();
            // $user->experiences()->delete();
            // $user->permanentAdd()->delete();
            // $user->currentAdd()->delete();

            $user->delete();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User deleted successfully'
                ]);
            }

            return redirect()->route('admin.dashboard')
                ->with('success', 'User deleted successfully');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete user: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to delete user');
        }
    }

    /**
     * Get users statistics (optional - for dashboard widgets)
     */
    public function getStats(Request $request)
    {
        $totalUsers = User::where('is_admin', false)->count();
        $adminUsers = User::where('is_admin', true)->count();
        $recentUsers = User::where('is_admin', false)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'total_users' => $totalUsers,
                    'admin_users' => $adminUsers,
                    'recent_users' => $recentUsers,
                ]
            ]);
        }

        return response()->json([
            'total_users' => $totalUsers,
            'admin_users' => $adminUsers,
            'recent_users' => $recentUsers,
        ]);
    }
}
