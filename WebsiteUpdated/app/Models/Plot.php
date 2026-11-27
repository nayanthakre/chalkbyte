<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plot extends Model
{
    use HasFactory;

    protected $fillable = [
        'plot_no',
        'phase',
        'area_sqft',
        'price',
        'status',
        'buyer_name',
        'address',
        'booking_date',
        'notes',
        'map_coords',
    ];

    protected $casts = [
        'area_sqft' => 'decimal:2',
        'price' => 'decimal:2',
        'booking_date' => 'date',
        'map_coords' => 'array',
    ];

    /**
     * Use plot_no for route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'plot_no';
    }

    /**
     * Area in square yards (1 sq. yd. = 9 sq. ft.)
     */
    public function getAreaSqydAttribute(): ?float
    {
        if ($this->area_sqft === null) {
            return null;
        }

        return round((float) $this->area_sqft / 9, 2);
    }

    /**
     * Formatted price in Indian Rupees (₹) with Indian comma grouping.
     */
    public function getFormattedPriceAttribute(): string
    {
        if ($this->price === null) {
            return '—';
        }

        return self::formatIndianCurrency($this->price);
    }

    /**
     * Indian numbering system comma formatter (e.g., 25,00,000).
     */
    public static function formatIndianCurrency(float|int|string $amount): string
    {
        $num = round((float) $amount, 2);
        $parts = explode('.', sprintf('%.2f', $num));
        $intPart = $parts[0];
        $decPart = $parts[1] === '00' ? '' : '.' . $parts[1];

        if (strlen($intPart) <= 3) {
            return '₹ ' . $intPart . $decPart;
        }

        $lastThree = substr($intPart, -3);
        $remaining = substr($intPart, 0, -3);
        $formattedRemaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);

        return '₹ ' . $formattedRemaining . ',' . $lastThree . $decPart;
    }

    /**
     * Status badge Tailwind CSS classes.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'available' => 'bg-emerald-50 text-emerald-700 border-emerald-300 ring-emerald-600/20',
            'booked' => 'bg-amber-50 text-amber-700 border-amber-300 ring-amber-600/20',
            'sold' => 'bg-rose-50 text-rose-700 border-rose-300 ring-rose-600/20',
            default => 'bg-gray-50 text-gray-700 border-gray-300 ring-gray-600/20',
        };
    }

    /**
     * Status color for SVG maps and indicators.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'available' => '#10b981',
            'booked' => '#f59e0b',
            'sold' => '#ef4444',
            default => '#6b7280',
        };
    }

    /**
     * Status SVG fill styling.
     */
    public function getSvgFillAttribute(): string
    {
        return match ($this->status) {
            'available' => 'rgba(16, 185, 129, 0.25)',
            'booked' => 'rgba(245, 158, 11, 0.45)',
            'sold' => 'rgba(239, 68, 68, 0.55)',
            default => 'rgba(107, 114, 128, 0.25)',
        };
    }

    /**
     * Search scope.
     */
    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('plot_no', 'like', "%{$term}%")
              ->orWhere('phase', 'like', "%{$term}%")
              ->orWhere('buyer_name', 'like', "%{$term}%")
              ->orWhere('address', 'like', "%{$term}%");
        });
    }

    /**
     * Status filter scope.
     */
    public function scopeFilterStatus($query, ?string $status)
    {
        if (empty($status) || !in_array($status, ['available', 'booked', 'sold'])) {
            return $query;
        }

        return $query->where('status', $status);
    }
}

