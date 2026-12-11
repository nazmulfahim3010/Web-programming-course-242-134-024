<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plot extends Model
{
    use HasFactory;

    public const AREA_UNITS = ['decimal' => 'Decimal', 'bigha' => 'Bigha', 'acre' => 'Acre', 'hectare' => 'Hectare'];

    public const SOIL_TYPES = ['Clay', 'Loam', 'Sandy', 'Silt', 'Peat'];

    protected $fillable = ['user_id', 'name', 'area', 'area_unit', 'location', 'soil_type', 'notes'];

    protected function casts(): array
    {
        return ['area' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function crops(): HasMany
    {
        return $this->hasMany(Crop::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }

    public function areaLabel(): string
    {
        return rtrim(rtrim($this->area, '0'), '.').' '.(self::AREA_UNITS[$this->area_unit] ?? $this->area_unit);
    }
}
