<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Listing extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_SOLD_OUT = 'sold_out';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_SUSPENDED = 'suspended';

    public const UNITS = ['kg', 'maund', 'ton', 'piece', 'dozen', 'litre'];

    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'quantity', 'unit',
        'expected_price', 'min_order_quantity', 'division', 'district',
        'pickup_address', 'available_from', 'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'expected_price' => 'decimal:2',
            'min_order_quantity' => 'decimal:2',
            'available_from' => 'date',
        ];
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ListingImage::class)->where('is_primary', true);
    }

    public function purchaseRequests(): HasMany
    {
        return $this->hasMany(PurchaseRequest::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Apply catalogue filters: q, category, division, district, min_price, max_price, sort.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $q, string $term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $q->where(fn (Builder $w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like));
            })
            ->when($filters['category'] ?? null, fn (Builder $q, $id) => $q->where('category_id', $id))
            ->when($filters['division'] ?? null, fn (Builder $q, $v) => $q->where('division', $v))
            ->when($filters['district'] ?? null, fn (Builder $q, $v) => $q->where('district', $v))
            ->when(is_numeric($filters['min_price'] ?? null), fn (Builder $q) => $q->where('expected_price', '>=', $filters['min_price']))
            ->when(is_numeric($filters['max_price'] ?? null), fn (Builder $q) => $q->where('expected_price', '<=', $filters['max_price']))
            ->when(true, function (Builder $q) use ($filters) {
                match ($filters['sort'] ?? 'newest') {
                    'price_asc' => $q->orderBy('expected_price'),
                    'price_desc' => $q->orderByDesc('expected_price'),
                    default => $q->latest(),
                };
            });
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function thumbnailUrl(): ?string
    {
        $image = $this->primaryImage ?? $this->images->first();

        return $image ? asset('storage/'.$image->image_path) : null;
    }

    public function statusLabel(): string
    {
        return ucfirst(str_replace('_', ' ', $this->status));
    }
}
