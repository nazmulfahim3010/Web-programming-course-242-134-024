<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Harvest extends Model
{
    use HasFactory;

    public const UNITS = ['kg' => 'kg', 'maund' => 'maund (40 kg)', 'ton' => 'ton', 'dozen' => 'dozen', 'piece' => 'piece'];

    protected $fillable = [
        'user_id', 'plot_id', 'crop_id', 'quantity', 'unit', 'price_per_unit',
        'buyer_name', 'harvested_on', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'price_per_unit' => 'decimal:2',
            'harvested_on' => 'date',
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

    /** Income from this sale: quantity x price per unit. */
    public function total(): string
    {
        return number_format((float) $this->quantity * (float) $this->price_per_unit, 2, ".", "");
    }
}
