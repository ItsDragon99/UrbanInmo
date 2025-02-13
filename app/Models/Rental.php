<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'rent_start',
        'rent_end',
        'reason_end',
        'real_estate_id',
        'user_id',
    ];

    protected static function booted(): void
    {
        static::saved(fn (Rental $rental) => $rental->realEstate?->syncOccupancy());
        static::deleted(fn (Rental $rental) => $rental->realEstate?->syncOccupancy());
    }

    protected function casts(): array
    {
        return [
            'rent_start' => 'date',
            'rent_end' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function realEstate(): BelongsTo
    {
        return $this->belongsTo(RealEstate::class, 'real_estate_id');
    }

    public function comment(): HasOne
    {
        return $this->hasOne(Comment::class, 'rental_id');
    }

    public function isFinished(): bool
    {
        return $this->rent_end !== null && $this->rent_end->isPast();
    }

    public function scopeFinished(Builder $query): Builder
    {
        return $query->whereNotNull('rent_end');
    }
}
