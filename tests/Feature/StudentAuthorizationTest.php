<?php

use App\Models\Student;
use App\Models\User;

it('menolak operator menghapus data mahasiswa', function () {
    $student = Student::factory()->create();

    $this->withToken(apiToken(User::factory()->operator()->create()))
        ->deleteJson("/api/students/{$student->id}")
        ->assertForbidden();

    $this->assertDatabaseHas('students', ['id' => $student->id]);
});

it('mengizinkan operator membuat dan memperbarui data mahasiswa', function () {
    $operator = User::factory()->operator()->create();
    $token = apiToken($operator);

    $response = $this->withToken($token)
        ->postJson('/api/students', studentPayload())
        ->assertCreated();

    $studentId = $response->json('data.id');

    $this->withToken($token)
        ->patchJson("/api/students/{$studentId}", ['nama' => 'Diubah Operator'])
        ->assertOk()
        ->assertJsonPath('data.nama', 'Diubah Operator');
});

it('menolak mahasiswa membuat data mahasiswa', function () {
    $this->withToken(apiToken(User::factory()->mahasiswa()->create()))
        ->postJson('/api/students', studentPayload())
        ->assertForbidden();

    $this->assertDatabaseCount('students', 0);
});

it('menolak mahasiswa memperbarui dan menghapus data mahasiswa', function () {
    $user = User::factory()->mahasiswa()->create();
    $student = Student::factory()->forUser($user)->create();
    $token = apiToken($user);

    $this->withToken($token)
        ->patchJson("/api/students/{$student->id}", ['nama' => 'Diubah Sendiri'])
        ->assertForbidden();

    $this->withToken($token)
        ->deleteJson("/api/students/{$student->id}")
        ->assertForbidden();

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'nama' => $student->nama,
    ]);
});

it('hanya menampilkan data milik mahasiswa yang sedang login', function () {
    $user = User::factory()->mahasiswa()->create();
    $ownStudent = Student::factory()->forUser($user)->create();
    Student::factory()->create();

    $this->withToken(apiToken($user))
        ->getJson('/api/students')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $ownStudent->id)
        ->assertJsonPath('meta.total', 1);
});

it('mengizinkan mahasiswa melihat datanya sendiri tetapi bukan data mahasiswa lain', function () {
    $user = User::factory()->mahasiswa()->create();
    $ownStudent = Student::factory()->forUser($user)->create();
    $otherStudent = Student::factory()->create();
    $token = apiToken($user);

    $this->withToken($token)
        ->getJson("/api/students/{$ownStudent->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $ownStudent->id);

    $this->withToken($token)
        ->getJson("/api/students/{$otherStudent->id}")
        ->assertForbidden();
});

it('menolak mahasiswa tanpa data terhubung untuk melihat data mahasiswa lain', function () {
    $user = User::factory()->mahasiswa()->create();
    $student = Student::factory()->create();

    $this->withToken(apiToken($user))
        ->getJson("/api/students/{$student->id}")
        ->assertForbidden();
});
