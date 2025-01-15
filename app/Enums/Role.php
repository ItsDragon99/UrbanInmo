<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Mod = 'mod';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Mod => 'Moderador',
            self::User => 'Usuario',
        };
    }

    public function isStaff(): bool
    {
        return $this !== self::User;
    }
}
