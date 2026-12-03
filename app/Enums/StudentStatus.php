<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Aktif = 'aktif';
    case Cuti = 'cuti';
    case Lulus = 'lulus';
    case DropOut = 'drop_out';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Cuti => 'Cuti',
            self::Lulus => 'Lulus',
            self::DropOut => 'Drop Out',
        };
    }

    public function isActive(): bool
    {
        return $this === self::Aktif;
    }
}
