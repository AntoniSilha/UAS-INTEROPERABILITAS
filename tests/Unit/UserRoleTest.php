<?php

use App\Enums\UserRole;

it('memberikan ability sanctum yang sesuai untuk setiap role', function () {
    expect(UserRole::Admin->abilities())
        ->toContain('students:read', 'students:create', 'students:update', 'students:delete')
        ->not->toContain('students:read-own');

    expect(UserRole::Operator->abilities())
        ->toContain('students:read', 'students:create', 'students:update')
        ->not->toContain('students:delete');

    expect(UserRole::Mahasiswa->abilities())
        ->toBe(['students:read-own']);
});

it('menampilkan label role dalam bahasa indonesia', function () {
    expect(UserRole::Admin->label())->toBe('Administrator')
        ->and(UserRole::Operator->label())->toBe('Operator Akademik')
        ->and(UserRole::Mahasiswa->label())->toBe('Mahasiswa');
});

it('menentukan apakah role dapat mengelola data mahasiswa', function () {
    expect(UserRole::Admin->canManageStudents())->toBeTrue()
        ->and(UserRole::Operator->canManageStudents())->toBeTrue()
        ->and(UserRole::Mahasiswa->canManageStudents())->toBeFalse();
});
