<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CoachingInstitute extends Model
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
        'subdomain',
        'description',
        'logo',
        'owner_name',
        'owner_email',
        'owner_phone',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'website',
        'status',
        'plan',
        'trial_ends_at',
        'subscription_ends_at',
        'settings',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'settings' => 'array',
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($institute) {
            if (empty($institute->slug)) {
                $institute->slug = Str::slug($institute->name);
            }
            if (empty($institute->subdomain)) {
                $institute->subdomain = Str::slug($institute->name);
            }
        });

        static::updating(function ($institute) {
            if ($institute->isDirty('name') && empty($institute->slug)) {
                $institute->slug = Str::slug($institute->name);
            }
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get the full URL for the institute.
     */
    public function getUrlAttribute()
    {
        return "https://{$this->subdomain}.mysite.com";
    }

    /**
     * Get the logo URL.
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return asset('images/default-logo.png');
    }

    /**
     * Check if institute is on trial.
     */
    public function isOnTrial()
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    /**
     * Check if subscription is active.
     */
    public function isSubscriptionActive()
    {
        return $this->subscription_ends_at && $this->subscription_ends_at->isFuture();
    }

    /**
     * Get the plan display name.
     */
    public function getPlanDisplayNameAttribute()
    {
        return ucfirst($this->plan);
    }

    /**
     * Scope for active institutes.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for institutes by plan.
     */
    public function scopeByPlan($query, $plan)
    {
        return $query->where('plan', $plan);
    }

    /**
     * Scope for institutes by city.
     */
    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    /**
     * Search scope.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }
}
