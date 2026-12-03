<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Operator = 'operator';
    case Mahasiswa = 'mahasiswa';

    public function abilities(): array
    {
        return match ($this) {
            self::Admin => [
                'students:read',
                'students:create',
                'students:update',
                'students:delete',
            ],
            self::Operator => [
                'students:read',
                'students:create',
                'students:update',
            ],
            self::Mahasiswa => [
                'students:read-own',
            ],
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Operator => 'Operator Akademik',
            self::Mahasiswa => 'Mahasiswa',
        };
    }

    public function canManageStudents(): bool
    {
        return $this !== self::Mahasiswa;
    }
}
