<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Buat token Sanctum nyata sesuai ability role pengguna.
 */
function apiToken(User $user): string
{
    return $user->createToken('test-token', $user->tokenAbilities())->plainTextToken;
}

/**
 * Payload valid untuk membuat atau memperbarui data mahasiswa.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function studentPayload(array $overrides = []): array
{
    return array_merge([
        'nim' => '2024000001',
        'nama' => 'Budi Santoso',
        'email' => 'budi.santoso@example.com',
        'program_studi' => 'D4 Teknologi Rekayasa Perangkat Lunak',
        'angkatan' => 2024,
        'jenis_kelamin' => 'L',
        'no_hp' => '081234567890',
        'alamat' => 'Banyuwangi, Jawa Timur',
        'ipk' => 3.50,
    ], $overrides);
}
