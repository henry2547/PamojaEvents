<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Ticket;

class Event extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'team_id',
        'title',
        'description',
        'location',
        'status',
        'event_date',
        'event_time',
        'price',
        'banner',
        'slug',
    ];

    /**
     * Type casting for safer data handling
     */
    protected $casts = [
        'event_date' => 'date',
        'event_time' => 'string',
        'price' => 'decimal:2',
    ];

    /**
     * Relationships
     */

    // Event belongs to a team (SaaS multi-tenancy)
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    // Event has many tickets (for analytics/dashboard)
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Scopes (SaaS-level filtering helpers)
     */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Accessors (clean UI formatting)
     */

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }

    public function getFullDateAttribute(): string
    {
        return $this->event_date->format('M d, Y') . ($this->event_time ? ' ' . $this->event_time : '');
    }

}