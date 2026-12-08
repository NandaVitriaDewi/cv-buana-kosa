<?php

namespace App\Enums;

enum ActivityAction: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Deleted = 'deleted';
    case Login = 'login';
    case Logout = 'logout';

    public function label(): string
    {
        return match ($this) {
            self::Created => 'Menambah',
            self::Updated => 'Memperbarui',
            self::Deleted => 'Menghapus',
            self::Login => 'Masuk',
            self::Logout => 'Keluar',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Created => 'success',
            self::Updated => 'info',
            self::Deleted => 'danger',
            self::Login, self::Logout => 'neutral',
        };
    }

    // Warna titik di daftar aktivitas
    public function dotClass(): string
    {
        return match ($this) {
            self::Created => 'bg-emerald-500',
            self::Updated => 'bg-primary',
            self::Deleted => 'bg-red-500',
            self::Login => 'bg-navy',
            self::Logout => 'bg-gray-400',
        };
    }

    public function isAuth(): bool
    {
        return in_array($this, [self::Login, self::Logout], true);
    }
}
