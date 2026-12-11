<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'seed' => 'Seed',
        'fertilizer' => 'Fertilizer',
        'pesticide' => 'Pesticide',
        'labor' => 'Labor',
        'irrigation' => 'Irrigation',
        'machinery' => 'Machinery / fuel',
        'transport' => 'Transport',
        'other' => 'Other',
    ];

    protected $fillable = ['user_id', 'plot_id', 'crop_id', 'category', 'description', 'amount', 'spent_on'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'spent_on' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plot(): BelongsTo
    {
        return $this->belongsTo(Plot::class);
    }

    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }

    /** Filters: plot_id, crop_id, category, from, to (all optional, ignored when blank). */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['plot_id'] ?? null, fn ($q, $v) => $q->where('plot_id', $v))
            ->when($filters['crop_id'] ?? null, fn ($q, $v) => $q->where('crop_id', $v))
            ->when($filters['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate('spent_on', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate('spent_on', '<=', $v));
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }
}
