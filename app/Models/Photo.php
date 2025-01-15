<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    use HasFactory;

    public const DIRECTORY = 'photos';

    protected $fillable = [
        'real_estate_id',
        'photo',
    ];

    protected $appends = ['url'];

    protected static function booted(): void
    {
        static::deleted(fn (Photo $photo) => Storage::disk('public')->delete(self::DIRECTORY.'/'.$photo->photo));
    }

    public function realEstate(): BelongsTo
    {
        return $this->belongsTo(RealEstate::class, 'real_estate_id');
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => asset('storage/'.self::DIRECTORY.'/'.$this->photo));
    }
}
