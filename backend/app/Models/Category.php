<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'is_active',
        'sort_order',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the campaigns in this category.
     */
    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    /**
     * Get active campaigns in this category.
     */
    public function activeCampaigns(): HasMany
    {
        return $this->campaigns()
            ->where('status', 'active')
            ->where('is_approved', true);
    }

    /**
     * Get the total amount raised in this category.
     */
    public function getTotalRaisedAttribute(): float
    {
        return $this->campaigns()
            ->where('status', 'active')
            ->where('is_approved', true)
            ->sum('current_amount');
    }

    /**
     * Get the total number of campaigns in this category.
     */
    public function getCampaignsCountAttribute(): int
    {
        return $this->campaigns()
            ->where('status', 'active')
            ->where('is_approved', true)
            ->count();
    }

    /**
     * Scope to get only active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
} 