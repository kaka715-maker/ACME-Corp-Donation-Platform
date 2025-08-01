<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Campaign\StoreCampaignRequest;
use App\Http\Requests\Campaign\UpdateCampaignRequest;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CampaignController extends Controller
{
    /**
     * Display a listing of all campaigns (public view).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Campaign::with(['user:id,first_name,last_name', 'category:id,name']);
        
        // Filter by status if provided
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        } else {
            // Show both active and completed campaigns by default
            $query->whereIn('status', ['active', 'completed']);
        }
        
        // Filter by search term if provided
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $campaigns = $query->orderBy('created_at', 'desc')->paginate(12);

        return response()->json([
            'campaigns' => CampaignResource::collection($campaigns),
            'pagination' => [
                'current_page' => $campaigns->currentPage(),
                'last_page' => $campaigns->lastPage(),
                'per_page' => $campaigns->perPage(),
                'total' => $campaigns->total(),
            ]
        ]);
    }

    /**
     * Display a listing of user's own campaigns.
     */
    public function myCampaigns(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $campaigns = Campaign::where('user_id', $user->id)
            ->with(['user:id,first_name,last_name', 'category:id,name'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return response()->json([
            'campaigns' => CampaignResource::collection($campaigns),
            'pagination' => [
                'current_page' => $campaigns->currentPage(),
                'last_page' => $campaigns->lastPage(),
                'per_page' => $campaigns->perPage(),
                'total' => $campaigns->total(),
            ]
        ]);
    }

    /**
     * Display a listing of all campaigns (admin view with edit/delete permissions).
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $campaigns = Campaign::with(['user:id,first_name,last_name', 'category:id,name'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return response()->json([
            'campaigns' => CampaignResource::collection($campaigns),
            'pagination' => [
                'current_page' => $campaigns->currentPage(),
                'last_page' => $campaigns->lastPage(),
                'per_page' => $campaigns->perPage(),
                'total' => $campaigns->total(),
            ]
        ]);
    }

    /**
     * Store a newly created campaign.
     */
    public function store(StoreCampaignRequest $request): JsonResponse
    {
        $user = $request->user();
        
        if (!$user->isActive()) {
            return response()->json(['message' => 'Your account is not active. Please contact admin.'], 403);
        }

        // Get the category (from request or default)
        $categoryId = $request->category_id;
        if (!$categoryId) {
            $category = \App\Models\Category::first();
            if (!$category) {
                // Create a default category if none exists
                $category = \App\Models\Category::create([
                    'name' => 'General',
                    'description' => 'General campaigns',
                    'is_active' => true
                ]);
            }
            $categoryId = $category->id;
        }

        $campaign = Campaign::create([
            'user_id' => $user->id,
            'category_id' => $categoryId,
            'title' => $request->title,
            'description' => $request->description,
            'target_amount' => $request->target_amount,
            'image_url' => $request->image_url,
            'end_date' => $request->end_date,
            'status' => 'active',
            'current_amount' => 0,
        ]);

        return response()->json([
            'message' => 'Campaign created successfully!',
            'campaign' => new CampaignResource($campaign)
        ], 201);
    }

    /**
     * Display the specified campaign.
     */
    public function show(Campaign $campaign): JsonResponse
    {
        $campaign->load(['user:id,first_name,last_name', 'category:id,name']);
        
        return response()->json([
            'campaign' => new CampaignResource($campaign)
        ]);
    }

    /**
     * Update the specified campaign.
     */
    public function update(UpdateCampaignRequest $request, Campaign $campaign): JsonResponse
    {
        $user = $request->user();
        
        if (!$campaign->canBeEditedBy($user)) {
            return response()->json(['message' => 'You can only edit your own campaigns.'], 403);
        }

        $updateData = [
            'title' => $request->title,
            'description' => $request->description,
            'target_amount' => $request->target_amount,
            'image_url' => $request->image_url,
            'end_date' => $request->end_date,
        ];

        // Update category_id if provided
        if ($request->has('category_id')) {
            $updateData['category_id'] = $request->category_id;
        }

        $campaign->update($updateData);

        return response()->json([
            'message' => 'Campaign updated successfully!',
            'campaign' => new CampaignResource($campaign)
        ]);
    }

    /**
     * Remove the specified campaign.
     */
    public function destroy(Request $request, Campaign $campaign): JsonResponse
    {
        $user = $request->user();
        
        if (!$campaign->canBeDeletedBy($user)) {
            return response()->json(['message' => 'You can only delete your own campaigns.'], 403);
        }

        $campaign->delete();

        return response()->json([
            'message' => 'Campaign deleted successfully!'
        ]);
    }
} 