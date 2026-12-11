<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Crop extends Model
{
    use HasFactory;

    public const STATUSES = ['growing' => 'Growing', 'harvested' => 'Harvested', 'failed' => 'Failed'];

    protected $fillable = [
        'user_id', 'plot_id', 'name', 'variety', 'season', 'planted_on',
        'expected_harvest_on', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'planted_on' => 'date',
            'expected_harvest_on' => 'date',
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

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }

    public function badgeClass(): string
    {
        return match ($this->status) {
            'harvested' => 'bg-success',
            'failed' => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    }
}
