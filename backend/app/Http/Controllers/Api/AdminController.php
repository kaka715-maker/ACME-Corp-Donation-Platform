<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Get admin dashboard data.
     */
    public function dashboard(): JsonResponse
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_campaigns' => Campaign::count(),
            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'pending_campaigns' => Campaign::where('status', 'pending')->count(),
            'completed_campaigns' => Campaign::where('status', 'completed')->count(),
            'total_donations' => Donation::where('status', 'completed')->count(),
            'total_amount_raised' => Donation::where('status', 'completed')->sum('amount'),
            'featured_campaigns' => Campaign::where('is_featured', true)->count(),
        ];

        return response()->json([
            'stats' => $stats,
        ]);
    }

    /**
     * Get all users (admin only).
     */
    public function users(Request $request): JsonResponse
    {
        // Debug logging
        \Log::info('AdminController::users called', [
            'request_params' => $request->all(),
            'has_role' => $request->has('role'),
            'has_status' => $request->has('status'),
            'role_value' => $request->role,
            'status_value' => $request->status,
            'status_boolean' => $request->boolean('status'),
        ]);

        $query = User::with(['campaigns', 'donations']);

        // Search users
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->has('role')) {
            \Log::info('Applying role filter', ['role' => $request->role]);
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->has('status')) {
            \Log::info('Applying status filter', [
                'status' => $request->status,
                'boolean_status' => $request->boolean('status')
            ]);
            $query->where('is_active', $request->boolean('status'));
        }

        // Debug: Log the SQL query
        \Log::info('Final query SQL', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);

        $users = $query->latest()->paginate(15);

        // Debug: Log the results
        \Log::info('Query results', [
            'total_users' => $users->total(),
            'users_count' => $users->count(),
            'first_user' => $users->first() ? [
                'id' => $users->first()->id,
                'name' => $users->first()->name,
                'role' => $users->first()->role,
                'is_active' => $users->first()->is_active,
            ] : null
        ]);

        return response()->json([
            'users' => UserResource::collection($users),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ],
        ]);
    }

    /**
     * Update user status.
     */
    public function updateUserStatus(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $user->update([
            'is_active' => $request->boolean('is_active'),
        ]);

        return response()->json([
            'message' => 'User status updated successfully',
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Create a new user (admin only).
     */
    public function createUser(Request $request): JsonResponse
    {
        $request->validate([
            'employee_id' => ['required', 'string', 'max:50', 'unique:users,employee_id'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'department' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'role' => ['required', 'in:employee,admin'],
            'is_active' => ['boolean'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'employee_id' => $request->employee_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'department' => $request->department,
            'position' => $request->position,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => new UserResource($user),
        ], 201);
    }

    /**
     * Update user information.
     */
    public function updateUser(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'employee_id' => ['required', 'string', 'max:50', 'unique:users,employee_id,' . $user->id],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'department' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'role' => ['required', 'in:employee,admin'],
            'is_active' => ['boolean'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $data = $request->except('password');
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Delete a user.
     */
    public function deleteUser(Request $request, User $user): JsonResponse
    {
        // Prevent admin from deleting themselves
        if ($user->id === $request->user()->id) {
            return response()->json([
                'message' => 'You cannot delete your own account.',
            ], 400);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    /**
     * Approve a pending user registration.
     */
    public function approveUser(User $user): JsonResponse
    {
        if ($user->is_active) {
            return response()->json([
                'message' => 'User is already active.',
            ], 400);
        }

        $user->update([
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'User approved successfully',
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Get pending user registrations.
     */
    public function pendingUsers(): JsonResponse
    {
        $users = User::where('is_active', false)
            ->latest()
            ->paginate(15);

        return response()->json([
            'users' => UserResource::collection($users),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ],
        ]);
    }

    /**
     * Get platform settings.
     */
    public function settings(): JsonResponse
    {
        $settings = [
            'appName' => Setting::getValue('app_name', 'ACME Corp Donation Platform'),
            'minDonation' => (float) Setting::getValue('min_donation', 1.00),
            'maxDonation' => (float) Setting::getValue('max_donation', 10000.00),
            'currency' => Setting::getValue('currency', 'USD'),
            'defaultCategory' => (int) Setting::getValue('default_category', null),
            'allowAnonymousDonations' => (bool) Setting::getValue('allow_anonymous_donations', true),
            'showDonorNames' => (bool) Setting::getValue('show_donor_names', true),
        ];

        return response()->json([
            'settings' => $settings,
        ]);
    }

    /**
     * Update platform settings.
     */
    public function updateSettings(Request $request): JsonResponse
    {
        $request->validate([
            'appName' => 'required|string|max:255',
            'minDonation' => 'required|numeric|min:0',
            'maxDonation' => 'required|numeric|min:0',
            'currency' => 'required|string|in:USD,EUR,GBP',
            'defaultCategory' => 'nullable|integer|exists:categories,id',
            'allowAnonymousDonations' => 'required|boolean',
            'showDonorNames' => 'required|boolean',
        ]);

        // Update settings
        Setting::setValue('app_name', $request->appName);
        Setting::setValue('min_donation', $request->minDonation);
        Setting::setValue('max_donation', $request->maxDonation);
        Setting::setValue('currency', $request->currency);
        Setting::setValue('default_category', $request->defaultCategory);
        Setting::setValue('allow_anonymous_donations', $request->allowAnonymousDonations);
        Setting::setValue('show_donor_names', $request->showDonorNames);

        return response()->json([
            'message' => 'Settings updated successfully',
        ]);
    }

    /**
     * Get campaign approval requests.
     */
    public function pendingCampaigns(): JsonResponse
    {
        $campaigns = Campaign::with(['user', 'category'])
            ->where('is_approved', false)
            ->latest()
            ->paginate(15);

        return response()->json([
            'campaigns' => $campaigns,
        ]);
    }

    /**
     * Approve or reject a campaign.
     */
    public function approveCampaign(Request $request, Campaign $campaign): JsonResponse
    {
        $request->validate([
            'approved' => 'required|boolean',
            'reason' => 'nullable|string',
        ]);

        $campaign->update([
            'is_approved' => $request->boolean('approved'),
            'approved_at' => $request->boolean('approved') ? now() : null,
            'approved_by' => $request->boolean('approved') ? $request->user()->id : null,
        ]);

        $status = $request->boolean('approved') ? 'approved' : 'rejected';

        return response()->json([
            'message' => "Campaign {$status} successfully",
            'campaign' => $campaign->load(['user', 'category']),
        ]);
    }

    /**
     * Get donation reports.
     */
    public function donationReports(Request $request): JsonResponse
    {
        $query = Donation::with(['user', 'campaign']);

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $donations = $query->latest()->paginate(20);

        $summary = [
            'total_amount' => $donations->sum('amount'),
            'total_donations' => $donations->count(),
            'average_donation' => $donations->avg('amount'),
        ];

        return response()->json([
            'donations' => $donations,
            'summary' => $summary,
        ]);
    }

    /**
     * Get recent activity for admin dashboard.
     */
    public function activity(): JsonResponse
    {
        $activities = [];

        // Recent donations
        $recentDonations = Donation::with(['user', 'campaign'])
            ->where('status', 'completed')
            ->latest()
            ->take(3)
            ->get();

        foreach ($recentDonations as $donation) {
            $activities[] = [
                'id' => $donation->id,
                'message' => "User {$donation->user->first_name} {$donation->user->last_name} made a $" . number_format($donation->amount, 2) . " donation",
                'time' => $donation->created_at->diffForHumans(),
            ];
        }

        // Recent campaigns
        $recentCampaigns = Campaign::with(['user'])
            ->latest()
            ->take(2)
            ->get();

        foreach ($recentCampaigns as $campaign) {
            $activities[] = [
                'id' => 'campaign-' . $campaign->id,
                'message' => "New campaign '{$campaign->title}' created by {$campaign->user->first_name} {$campaign->user->last_name}",
                'time' => $campaign->created_at->diffForHumans(),
            ];
        }

        // Sort by time
        usort($activities, function ($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return response()->json([
            'activities' => array_slice($activities, 0, 5),
        ]);
    }

    /**
     * Get monthly donation statistics.
     */
    private function getMonthlyDonations(): array
    {
        return Donation::selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                SUM(amount) as total_amount,
                COUNT(*) as donation_count
            ')
            ->where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->toArray();
    }

    /**
     * Get category statistics.
     */
    private function getCategoryStats(): array
    {
        return Category::with(['campaigns'])
            ->get()
            ->map(function ($category) {
                return [
                    'name' => $category->name,
                    'campaigns_count' => $category->campaigns_count,
                    'total_raised' => $category->total_raised,
                ];
            })
            ->toArray();
    }

    /**
     * Get all campaigns for admin management.
     */
    public function allCampaigns(Request $request): JsonResponse
    {
        $query = Campaign::with(['user', 'category']);

        // Search campaigns
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by approval status
        if ($request->has('approved')) {
            $query->where('is_approved', $request->boolean('approved'));
        }

        // Sort options
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'progress':
                $query->orderByRaw('(current_amount / goal_amount) DESC');
                break;
            case 'amount':
                $query->orderBy('current_amount', 'desc');
                break;
            default:
                $query->latest();
        }

        $campaigns = $query->paginate(15);

        return response()->json([
            'campaigns' => $campaigns,
        ]);
    }

    /**
     * Update campaign status and approval.
     */
    public function updateCampaignStatus(Request $request, Campaign $campaign): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:active,pending,completed',
            'is_approved' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
        ]);

        $updates = [
            'status' => $request->status,
        ];

        if ($request->has('is_approved')) {
            $updates['is_approved'] = $request->boolean('is_approved');
            if ($request->boolean('is_approved')) {
                $updates['approved_at'] = now();
                $updates['approved_by'] = $request->user()->id;
            }
        }

        if ($request->has('is_featured')) {
            $updates['is_featured'] = $request->boolean('is_featured');
        }

        $campaign->update($updates);

        return response()->json([
            'message' => 'Campaign updated successfully',
            'campaign' => $campaign->load(['user', 'category']),
        ]);
    }

    /**
     * Get reports summary.
     */
    public function reportsSummary(): JsonResponse
    {
        $totalDonations = Donation::where('status', 'completed')->sum('amount');
        $thisMonth = Donation::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        $averageDonation = Donation::where('status', 'completed')->avg('amount') ?? 0;
        $totalDonors = Donation::where('status', 'completed')->distinct('user_id')->count();

        return response()->json([
            'summary' => [
                'totalDonations' => $totalDonations,
                'thisMonth' => $thisMonth,
                'averageDonation' => round($averageDonation, 2),
                'totalDonors' => $totalDonors,
            ],
        ]);
    }

    /**
     * Get top campaigns for reports.
     */
    public function reportsTopCampaigns(): JsonResponse
    {
        $campaigns = Campaign::with(['user', 'category'])
            ->orderBy('current_amount', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'campaigns' => $campaigns,
        ]);
    }

    /**
     * Get activity data for reports.
     */
    public function reportsActivity(): JsonResponse
    {
        // Get donation activity for the last 7 days
        $activity = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $amount = Donation::where('status', 'completed')
                ->whereDate('created_at', $date)
                ->sum('amount');
            $activity[] = (int) $amount;
        }

        return response()->json([
            'activity' => $activity,
        ]);
    }
} 