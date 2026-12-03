<?php

use App\Models\User;

it('mendaftarkan akun mahasiswa baru dan menerbitkan token', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Mahasiswa Baru',
        'email' => 'mahasiswa.baru@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'device_name' => 'phpunit',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.email', 'mahasiswa.baru@example.com')
        ->assertJsonPath('data.role', 'mahasiswa')
        ->assertJsonPath('data.role_label', 'Mahasiswa')
        ->assertJsonPath('data.abilities', ['students:read-own'])
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonStructure([
            'message',
            'data' => ['id', 'name', 'email', 'role', 'role_label', 'abilities'],
            'token',
        ]);

    expect($response->json('token'))->toBeString()->not->toBeEmpty();

    $this->assertDatabaseHas('users', [
        'email' => 'mahasiswa.baru@example.com',
        'role' => 'mahasiswa',
    ]);

    $this->assertDatabaseCount('personal_access_tokens', 1);
});

it('menolak registrasi dengan email yang sudah terdaftar', function () {
    User::factory()->create(['email' => 'terdaftar@example.com']);

    $this->postJson('/api/auth/register', [
        'name' => 'Pengguna Baru',
        'email' => 'terdaftar@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

it('menolak registrasi ketika konfirmasi password tidak cocok', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Pengguna Baru',
        'email' => 'baru@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password-lain',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('password');
});

it('login berhasil dan mengembalikan token beserta ability role', function () {
    $user = User::factory()->admin()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'admin@example.com',
        'password' => 'password',
        'device_name' => 'phpunit',
    ]);

    $response->assertOk()
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.role', 'admin')
        ->assertJsonPath('data.abilities', [
            'students:read',
            'students:create',
            'students:update',
            'students:delete',
        ])
        ->assertJsonStructure(['message', 'data', 'token', 'token_type']);

    expect($response->json('token'))->toBeString()->not->toBeEmpty();

    $this->assertDatabaseCount('personal_access_tokens', 1);
});

it('login gagal dengan password yang salah', function () {
    User::factory()->create([
        'email' => 'salah@example.com',
        'password' => 'password',
    ]);

    $this->postJson('/api/auth/login', [
        'email' => 'salah@example.com',
        'password' => 'password-salah',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('email');

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

it('menampilkan profil pengguna yang sedang login', function () {
    $user = User::factory()->operator()->create();

    $this->withToken(apiToken($user))
        ->getJson('/api/auth/me')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email)
        ->assertJsonPath('data.role', 'operator')
        ->assertJsonPath('abilities', $user->tokenAbilities());
});

it('mencabut token saat logout', function () {
    $user = User::factory()->admin()->create();
    $token = apiToken($user);

    $this->withToken($token)
        ->postJson('/api/auth/logout')
        ->assertOk()
        ->assertJsonPath('message', 'Logout berhasil.');

    $this->assertDatabaseCount('personal_access_tokens', 0);

    $this->app['auth']->forgetGuards();

    $this->withToken($token)
        ->getJson('/api/auth/me')
        ->assertUnauthorized();
});

it('mencabut seluruh token milik pengguna', function () {
    $user = User::factory()->admin()->create();

    apiToken($user);
    apiToken($user);

    $this->assertDatabaseCount('personal_access_tokens', 2);

    $this->withToken(apiToken($user))
        ->postJson('/api/auth/logout-all')
        ->assertOk()
        ->assertJsonPath('message', 'Seluruh sesi berhasil dihentikan.');

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

it('menolak akses tanpa token sanctum', function () {
    $this->getJson('/api/students')->assertUnauthorized();
    $this->getJson('/api/auth/me')->assertUnauthorized();
});
