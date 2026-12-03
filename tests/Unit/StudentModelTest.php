<?php

use App\Enums\StudentStatus;
use App\Models\Student;

it('mengubah atribut status menjadi enum student status', function () {
    $student = new Student(['status' => 'aktif']);

    expect($student->status)->toBe(StudentStatus::Aktif)
        ->and($student->isActive())->toBeTrue();
});

it('mengetahui mahasiswa yang tidak aktif melalui factory', function () {
    $student = Student::factory()->make(['status' => StudentStatus::Cuti]);

    expect($student->isActive())->toBeFalse()
        ->and($student->status)->toBe(StudentStatus::Cuti);
});

it('memiliki atribut yang dapat diisi secara massal', function () {
    $student = new Student([
        'nim' => '2023000001',
        'nama' => 'Antoni',
        'email' => 'antoni@example.com',
        'program_studi' => 'D4 Teknologi Rekayasa Perangkat Lunak',
        'angkatan' => 2023,
        'jenis_kelamin' => 'L',
    ]);

    expect($student->nim)->toBe('2023000001')
        ->and($student->angkatan)->toBe(2023)
        ->and($student->nama)->toBe('Antoni');
});
