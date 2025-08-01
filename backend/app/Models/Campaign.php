<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'target_amount',
        'goal_amount',
        'current_amount',
        'image_url',
        'status',
        'visibility',
        'start_date',
        'end_date',
        'is_featured',
        'requires_approval',
        'is_approved',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'goal_amount' => 'decimal:2',
        'current_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_featured' => 'boolean',
        'requires_approval' => 'boolean',
        'is_approved' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($campaign) {
            if (empty($campaign->slug)) {
                $campaign->slug = Str::slug($campaign->title);
            }
            
            // Set goal_amount to target_amount if not provided
            if (empty($campaign->goal_amount)) {
                $campaign->goal_amount = $campaign->target_amount;
            }
            
            // Set default values
            if (empty($campaign->visibility)) {
                $campaign->visibility = 'public';
            }
            
            if (empty($campaign->start_date)) {
                $campaign->start_date = now()->toDateString();
            }
            
            if (empty($campaign->is_featured)) {
                $campaign->is_featured = false;
            }
            
            if (empty($campaign->requires_approval)) {
                $campaign->requires_approval = false;
            }
            
            if (empty($campaign->is_approved)) {
                $campaign->is_approved = true;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->target_amount == 0) {
            return 0;
        }
        return round(($this->current_amount / $this->target_amount) * 100, 2);
    }

    public function getDaysRemainingAttribute(): int
    {
        return max(0, now()->diffInDays($this->end_date, false));
    }

    public function isExpired(): bool
    {
        return now()->isAfter($this->end_date);
    }

    public function isCompleted(): bool
    {
        return $this->current_amount >= $this->target_amount;
    }

    public function canBeEditedBy(User $user): bool
    {
        return $user->isAdmin() || $this->user_id === $user->id;
    }

    public function canBeDeletedBy(User $user): bool
    {
        return $user->isAdmin() || $this->user_id === $user->id;
    }
} 