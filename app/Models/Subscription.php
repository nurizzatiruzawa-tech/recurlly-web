<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'price',
        'currency',
        'category',
        'billing_cycle',
        'next_billing_date',
        'renewal_date',
        'is_active',
        'remind_days_before',
        'payment_method',
        'card_color',
        'icon_color',
        'logo_type',
        'notes',
    ];

    protected $casts = [
        'price' => 'float',
        'is_active' => 'boolean',
        'remind_days_before' => 'integer',
        'renewal_date' => 'date',
        'next_billing_date' => 'date',
    ];

    protected $appends = [
        'days_left',
        'renewalDate',
        'daysLeft',
        'isActive',
        'cardColor',
        'iconColor',
        'logoType',
        'paymentMethod',
        'billingCycle',
        'userId',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Compute remaining days until renewal.
     */
    public function getDaysLeftAttribute(): int
    {
        $date = $this->renewal_date ?? $this->next_billing_date;
        if (! $date) {
            return 0;
        }

        $now = Carbon::now()->startOfDay();
        $target = Carbon::parse($date)->startOfDay();

        return (int) $now->diffInDays($target, false);
    }

    /**
     * CamelCase aliases for mobile app API compatibility.
     */
    public function getRenewalDateAttribute($value): ?string
    {
        if ($value) {
            return Carbon::parse($value)->format('Y-m-d');
        }
        if ($this->next_billing_date) {
            return Carbon::parse($this->next_billing_date)->format('Y-m-d');
        }
        return null;
    }

    public function getDaysLeftCamelAttribute(): int
    {
        return $this->getDaysLeftAttribute();
    }

    public function getIsActiveAttribute($value): bool
    {
        return (bool) ($value ?? true);
    }

    public function getCardColorAttribute($value): string
    {
        return $value ?: '#F7D267';
    }

    public function getIconColorAttribute($value): string
    {
        return $value ?: '#6366f1';
    }

    public function getLogoTypeAttribute($value): string
    {
        return $value ?: 'generic';
    }

    public function getPaymentMethodAttribute($value): string
    {
        return $value ?: 'Visa •••• 4242';
    }

    public function getBillingCycleAttribute($value): string
    {
        return $value ?: 'monthly';
    }

    public function getUserIdAttribute($value): int|string
    {
        return $value ?? ($this->attributes['user_id'] ?? 0);
    }
}
