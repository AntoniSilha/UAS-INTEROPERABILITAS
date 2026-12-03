<?php

use App\Enums\StudentStatus;
use App\Models\Student;
use App\Models\User;

it('menampilkan daftar mahasiswa dengan paginasi', function () {
    Student::factory()->count(3)->create();

    $admin = User::factory()->admin()->create();

    $this->withToken(apiToken($admin))
        ->getJson('/api/students?per_page=2')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.total', 3)
        ->assertJsonPath('meta.per_page', 2)
        ->assertJsonPath('meta.last_page', 2);
});

it('mencari mahasiswa berdasarkan nama, nim, atau email', function () {
    Student::factory()->create([
        'nim' => '2023000001',
        'nama' => 'Budi Santoso',
        'email' => 'budi@example.com',
    ]);
    Student::factory()->create([
        'nim' => '2023000002',
        'nama' => 'Siti Aminah',
        'email' => 'siti@example.com',
    ]);

    $admin = User::factory()->admin()->create();
    $token = apiToken($admin);

    $this->withToken($token)
        ->getJson('/api/students?search=Budi')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.nama', 'Budi Santoso');

    $this->withToken($token)
        ->getJson('/api/students?search=2023000002')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.nim', '2023000002');

    $this->withToken($token)
        ->getJson('/api/students?search=siti@example.com')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.email', 'siti@example.com');
});

it('memfilter mahasiswa berdasarkan status, program studi, dan angkatan', function () {
    Student::factory()->create([
        'program_studi' => 'D4 Teknologi Rekayasa Perangkat Lunak',
        'angkatan' => 2023,
        'status' => StudentStatus::Aktif,
    ]);
    Student::factory()->create([
        'program_studi' => 'D4 Teknologi Rekayasa Perangkat Lunak',
        'angkatan' => 2024,
        'status' => StudentStatus::Cuti,
    ]);
    Student::factory()->create([
        'program_studi' => 'D3 Administrasi Bisnis',
        'angkatan' => 2023,
        'status' => StudentStatus::Aktif,
    ]);

    $token = apiToken(User::factory()->admin()->create());

    $this->withToken($token)
        ->getJson('/api/students?status=aktif')
        ->assertOk()
        ->assertJsonPath('meta.total', 2);

    $this->withToken($token)
        ->getJson('/api/students?program_studi=D4+Teknologi+Rekayasa+Perangkat+Lunak')
        ->assertOk()
        ->assertJsonPath('meta.total', 2);

    $this->withToken($token)
        ->getJson('/api/students?angkatan=2023')
        ->assertOk()
        ->assertJsonPath('meta.total', 2);
});

it('menampilkan detail satu mahasiswa', function () {
    $student = Student::factory()->create();

    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.nim', $student->nim);
});

it('membuat data mahasiswa baru', function () {
    $this->withToken(apiToken(User::factory()->operator()->create()))
        ->postJson('/api/students', studentPayload())
        ->assertCreated()
        ->assertJsonPath('data.nim', '2024000001')
        ->assertJsonPath('data.nama', 'Budi Santoso')
        ->assertJsonPath('data.status', 'aktif')
        ->assertJsonPath('data.ipk', 3.5);

    $this->assertDatabaseHas('students', [
        'nim' => '2024000001',
        'email' => 'budi.santoso@example.com',
        'status' => 'aktif',
    ]);
});

it('menolak data mahasiswa yang tidak valid', function () {
    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->postJson('/api/students', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'nim',
            'nama',
            'email',
            'program_studi',
            'angkatan',
            'jenis_kelamin',
        ]);

    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->postJson('/api/students', studentPayload([
            'nim' => '2024000002',
            'email' => 'bukan-email',
            'angkatan' => 1999,
            'jenis_kelamin' => 'X',
            'no_hp' => '12345',
            'ipk' => 4.50,
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'email',
            'angkatan',
            'jenis_kelamin',
            'no_hp',
            'ipk',
        ]);
});

it('menolak NIM dan email yang sudah digunakan', function () {
    Student::factory()->create([
        'nim' => '2024000001',
        'email' => 'budi.santoso@example.com',
    ]);

    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->postJson('/api/students', studentPayload())
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['nim', 'email']);
});

it('memperbarui data mahasiswa', function () {
    $student = Student::factory()->create([
        'nim' => '2023000001',
        'status' => StudentStatus::Aktif,
    ]);

    $this->withToken(apiToken(User::factory()->operator()->create()))
        ->patchJson("/api/students/{$student->id}", [
            'nama' => 'Nama Diperbarui',
            'status' => 'lulus',
            'ipk' => 3.90,
        ])
        ->assertOk()
        ->assertJsonPath('data.nama', 'Nama Diperbarui')
        ->assertJsonPath('data.status', 'lulus')
        ->assertJsonPath('data.ipk', 3.9);

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'nama' => 'Nama Diperbarui',
        'status' => 'lulus',
    ]);
});

it('menolak pembaruan dengan nilai yang tidak valid', function () {
    $student = Student::factory()->create();

    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->patchJson("/api/students/{$student->id}", [
            'status' => 'tidak-dikenal',
            'ipk' => -1,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['status', 'ipk']);
});

it('menghapus data mahasiswa', function () {
    $student = Student::factory()->create();

    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

it('mengembalikan 404 ketika mahasiswa tidak ditemukan', function () {
    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->getJson('/api/students/99999')
        ->assertNotFound();
});

it('memvalidasi jumlah data per halaman maksimal 100', function () {
    $student = Student::factory()->create();

    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->patchJson("/api/students/{$student->id}", ['nim' => ''])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('nim');

    $this->withToken(apiToken(User::factory()->admin()->create()))
        ->getJson('/api/students?per_page=101')
        ->assertUnprocessable()
        ->assertJsonValidationErrors('per_page');
});
