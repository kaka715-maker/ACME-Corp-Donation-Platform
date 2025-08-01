<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Donation\StoreDonationRequest;
use App\Http\Resources\DonationResource;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DonationController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    /**
     * Display a listing of donations.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Donation::with(['user', 'campaign']);

        // Filter by user's donations
        if ($request->user()->isEmployee()) {
            $query->where('user_id', $request->user()->id);
        }

        // Filter by campaign
        if ($request->has('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $donations = $query->latest()->paginate(15);

        return DonationResource::collection($donations);
    }

    /**
     * Store a newly created donation.
     */
    public function store(StoreDonationRequest $request): JsonResponse
    {
        // Check if user is authenticated
        if (!$request->user()) {
            return response()->json([
                'message' => 'You must be logged in to make a donation.',
            ], 401);
        }

        $campaign = Campaign::findOrFail($request->campaign_id);
        
        // Check if campaign is approved and active
        if (!$campaign->is_approved) {
            return response()->json([
                'message' => 'This campaign is not yet approved for donations.',
            ], 403);
        }
        
        if ($campaign->status !== 'active') {
            return response()->json([
                'message' => 'This campaign is not currently accepting donations.',
            ], 403);
        }
        
        if ($campaign->isExpired()) {
            return response()->json([
                'message' => 'This campaign has ended.',
            ], 403);
        }

        // Check if campaign has reached its goal
        if ($campaign->isCompleted()) {
            return response()->json([
                'message' => 'This campaign has already reached its goal and is no longer accepting donations.',
            ], 403);
        }

        $minAmount = config('app.min_donation_amount', 1.00);
        if ($request->amount < $minAmount) {
            return response()->json([
                'message' => "Minimum donation amount is $" . number_format($minAmount, 2),
            ], 422);
        }

        $maxAmount = config('app.max_donation_amount', 10000.00);
        if ($request->amount > $maxAmount) {
            return response()->json([
                'message' => "Maximum donation amount is $" . number_format($maxAmount, 2),
            ], 422);
        }

        // Get user ID
        $userId = $request->user()->id;

        $donation = Donation::create([
            'user_id' => $userId,
            'campaign_id' => $campaign->id,
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'USD',
            'payment_method' => $request->payment_method ?? 'demo',
            'message' => $request->message,
            'is_anonymous' => $request->boolean('is_anonymous'),
            'status' => 'completed', // For demo purposes, mark as completed immediately
        ]);

        try {
            // For demo purposes, simulate successful payment
            $paymentResult = [
                'success' => true,
                'transaction_id' => 'DEMO-' . time() . '-' . rand(1000, 9999),
                'details' => ['method' => 'demo_payment'],
                'receipt_url' => null
            ];

            if ($paymentResult['success']) {
                $donation->update([
                    'status' => 'completed',
                    'transaction_id' => $paymentResult['transaction_id'],
                    'payment_details' => $paymentResult['details'],
                    'processed_at' => now(),
                ]);
                
                // Update campaign current amount
                $campaign->increment('current_amount', $donation->amount);
                
                // Refresh campaign data to get updated current_amount
                $campaign->refresh();
                
                // Check if campaign has reached its goal and update status
                if ($campaign->isCompleted()) {
                    $campaign->update(['status' => 'completed']);
                }
                
                return response()->json([
                    'message' => 'Donation successful! Thank you for your contribution.',
                    'donation' => new DonationResource($donation->load(['user', 'campaign'])),
                    'transaction_id' => $paymentResult['transaction_id'],
                ], 201);
            } else {
                $donation->delete();
                return response()->json([
                    'message' => 'Payment failed. Please try again.',
                ], 422);
            }
        } catch (\Exception $e) {
            $donation->delete();
            return response()->json([
                'message' => 'An error occurred while processing your donation.',
            ], 500);
        }
    }

    /**
     * Display the specified donation.
     */
    public function show(Request $request, Donation $donation): JsonResponse
    {
        // Check if user can view this donation
        if ($request->user()->id !== $donation->user_id && !$request->user()->isAdmin()) {
            abort(403, 'You can only view your own donations.');
        }

        return response()->json([
            'donation' => new DonationResource($donation->load(['user', 'campaign'])),
        ]);
    }

    /**
     * Get donation statistics (works for both authenticated and guest users).
     */
    public function statistics(Request $request): JsonResponse
    {
        // For guest users or when no user is authenticated, show overall platform statistics
        if (!$request->user()) {
            $stats = [
                'total_donated' => Donation::where('status', 'completed')->sum('amount'),
                'total_donated_this_year' => Donation::where('status', 'completed')
                    ->whereYear('created_at', now()->year)
                    ->sum('amount'),
                'total_donations' => Donation::where('status', 'completed')->count(),
                'donations_this_year' => Donation::where('status', 'completed')
                    ->whereYear('created_at', now()->year)
                    ->count(),
                'favorite_cause' => $this->getFavoriteCause(),
            ];
        } else {
            // For authenticated users, show user-specific statistics
            $user = $request->user();
            
            $stats = [
                'total_donated' => $user->total_donated,
                'total_donated_this_year' => $user->total_donated_this_year,
                'total_donations' => $user->donations()->count(),
                'donations_this_year' => $user->donations()->whereYear('created_at', now()->year)->count(),
                'favorite_cause' => $this->getUserFavoriteCause($user),
            ];
        }

        return response()->json([
            'statistics' => $stats,
        ]);
    }

    /**
     * Get the overall favorite cause based on total donations.
     */
    private function getFavoriteCause(): string
    {
        try {
            $favoriteDonation = Donation::with('campaign.category')
                ->where('status', 'completed')
                ->selectRaw('campaign_id, SUM(amount) as total_amount')
                ->groupBy('campaign_id')
                ->orderByDesc('total_amount')
                ->first();
            
            return $favoriteDonation?->campaign?->category?->name ?? 'None';
        } catch (\Exception $e) {
            return 'None';
        }
    }

    /**
     * Get the favorite cause for a specific user.
     */
    private function getUserFavoriteCause($user): string
    {
        try {
            $favoriteDonation = $user->donations()
                ->with('campaign.category')
                ->selectRaw('campaign_id, SUM(amount) as total_amount')
                ->groupBy('campaign_id')
                ->orderByDesc('total_amount')
                ->first();
            
            return $favoriteDonation?->campaign?->category?->name ?? 'None';
        } catch (\Exception $e) {
            return 'None';
        }
    }

    /**
     * Get recent donations for a campaign.
     */
    public function campaignDonations(Campaign $campaign): AnonymousResourceCollection
    {
        $donations = $campaign->donations()
            ->with(['user'])
            ->where('status', 'completed')
            ->latest()
            ->take(10)
            ->get();

        return DonationResource::collection($donations);
    }
} 