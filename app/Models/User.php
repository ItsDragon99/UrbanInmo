<?php

namespace App\Models;

use App\Enums\Role;
use App\Services\PhotoStorage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /** @var list<string> */
    // role no va aqui, solo un admin lo cambia
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    protected $attributes = [
        'role' => 'user',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function isStaff(): bool
    {
        return $this->role?->isStaff() ?? false;
    }

    // jetstream usa profile_photo_path, aqui la foto va en la columna photo
    public function deleteProfilePhoto(): void
    {
        app(PhotoStorage::class)->delete($this->photo);
        $this->forceFill(['photo' => null])->save();
    }

    public function realEstates(): HasMany
    {
        return $this->hasMany(RealEstate::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->photo
            ? asset('storage/'.Photo::DIRECTORY.'/'.$this->photo)
            : asset('img/default.jpg'));
    }
}
