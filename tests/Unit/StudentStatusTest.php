<?php

use App\Enums\StudentStatus;

it('menampilkan label status mahasiswa', function () {
    expect(StudentStatus::Aktif->label())->toBe('Aktif')
        ->and(StudentStatus::Cuti->label())->toBe('Cuti')
        ->and(StudentStatus::Lulus->label())->toBe('Lulus')
        ->and(StudentStatus::DropOut->label())->toBe('Drop Out');
});

it('menentukan apakah status mahasiswa aktif', function () {
    expect(StudentStatus::Aktif->isActive())->toBeTrue()
        ->and(StudentStatus::Cuti->isActive())->toBeFalse()
        ->and(StudentStatus::Lulus->isActive())->toBeFalse()
        ->and(StudentStatus::DropOut->isActive())->toBeFalse();
});
