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

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }
}
