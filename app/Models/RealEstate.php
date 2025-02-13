<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class RealEstate extends Model
{
    use HasFactory;

    public const TYPES = ['Casa', 'Departamento', 'Oficina'];

    protected $attributes = [
        'has_garage' => false,
        'has_garden' => false,
        'has_patio' => false,
        'is_occupied' => false,
    ];

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'size',
        'rooms',
        'bathrooms',
        'type',
        'has_garage',
        'has_garden',
        'has_patio',
        'address_id',
        'price',
        'is_occupied',
        'pdf',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'float',
            'rooms' => 'integer',
            'bathrooms' => 'integer',
            'has_garage' => 'boolean',
            'has_garden' => 'boolean',
            'has_patio' => 'boolean',
            'price' => 'decimal:2',
            'is_occupied' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class, 'real_estate_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'real_estate_id');
    }

    public function comments(): HasManyThrough
    {
        return $this->hasManyThrough(Comment::class, Rental::class, 'real_estate_id', 'rental_id');
    }

    public function syncOccupancy(): void
    {
        $this->forceFill([
            'is_occupied' => $this->rentals()
                ->where(fn (Builder $q) => $q->whereNull('rent_end')->orWhereDate('rent_end', '>=', today()))
                ->exists(),
        ])->saveQuietly();
    }

    public function coverUrl(): string
    {
        return $this->photos->first()?->url ?? asset('img/defaultRental.jpg');
    }

    /** @param  array<string, mixed>  $filters */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $term = '%'.mb_strtolower($search).'%';
                $q->where(fn (Builder $q) => $q
                    ->whereRaw('LOWER(title) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$term]));
            })
            ->when($filters['type'] ?? null, fn (Builder $q, $v) => $q->where('type', $v))
            ->when($filters['rooms'] ?? null, fn (Builder $q, $v) => $q->where('rooms', '>=', $v))
            ->when($filters['bathrooms'] ?? null, fn (Builder $q, $v) => $q->where('bathrooms', '>=', $v))
            ->when($filters['min_price'] ?? null, fn (Builder $q, $v) => $q->where('price', '>=', $v))
            ->when($filters['max_price'] ?? null, fn (Builder $q, $v) => $q->where('price', '<=', $v))
            ->when(isset($filters['is_occupied']), fn (Builder $q) => $q->where('is_occupied', (bool) $filters['is_occupied']))
            ->when(
                array_intersect_key($filters, array_flip(['state', 'city', 'zipcode'])),
                fn (Builder $q, array $location) => $q->whereHas('address', fn (Builder $a) => $a->where(array_filter($location)))
            );
    }
}
