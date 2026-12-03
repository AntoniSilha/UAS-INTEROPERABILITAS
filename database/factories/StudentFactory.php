<?php

namespace Database\Factories;

use App\Enums\StudentStatus;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Daftar program studi yang tersedia di Poliwangi.
     *
     * @var array<int, string>
     */
    public const PROGRAM_STUDI = [
        'D4 Teknologi Rekayasa Perangkat Lunak',
        'D4 Teknologi Rekayasa Komputer',
        'D4 Manajemen Bisnis Pariwisata',
        'D3 Administrasi Bisnis',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'nim' => fake()->unique()->numerify('##########'),
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'program_studi' => fake()->randomElement(self::PROGRAM_STUDI),
            'angkatan' => fake()->numberBetween(2020, 2025),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'no_hp' => fake()->numerify('08##########'),
            'alamat' => fake()->address(),
            'ipk' => fake()->randomFloat(2, 2.00, 4.00),
            'status' => StudentStatus::Aktif,
        ];
    }

    /**
     * Hubungkan data mahasiswa dengan akun pengguna.
     */
    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
            'nama' => $user->name,
            'email' => $user->email,
        ]);
    }

    /**
     * Tandai mahasiswa sebagai lulus.
     */
    public function lulus(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StudentStatus::Lulus,
        ]);
    }

    /**
     * Tandai mahasiswa sebagai cuti.
     */
    public function cuti(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StudentStatus::Cuti,
        ]);
    }
}
