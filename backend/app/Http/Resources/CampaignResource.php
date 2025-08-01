<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user();
        
        // For public endpoints, we need to check if there's an authenticated user
        // We'll get the user from the request headers if available
        if (!$user && $request->header('Authorization')) {
            try {
                $token = str_replace('Bearer ', '', $request->header('Authorization'));
                $user = \Laravel\Sanctum\PersonalAccessToken::findToken($token)->tokenable ?? null;
            } catch (\Exception $e) {
                // Token is invalid or expired
                $user = null;
            }
        }
        
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'target_amount' => $this->target_amount,
            'current_amount' => $this->current_amount,
            'progress_percentage' => $this->progress_percentage,
            'days_remaining' => $this->days_remaining,
            'image_url' => $this->image_url,
            'status' => $this->status,
            'end_date' => $this->end_date->format('Y-m-d'),
            'is_expired' => $this->isExpired(),
            'is_completed' => $this->isCompleted(),
            'category_id' => $this->category_id,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name, // This uses the computed name attribute
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
            ],
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                ];
            }),
            'can_edit' => $user ? $this->canBeEditedBy($user) : false,
            'can_delete' => $user ? $this->canBeDeletedBy($user) : false,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}