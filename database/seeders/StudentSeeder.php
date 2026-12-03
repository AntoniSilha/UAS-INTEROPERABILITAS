<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Seed data mahasiswa beserta akun penggunanya.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@poliwangi.ac.id'],
            [
                'name' => 'Administrator Poliwangi',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
            ]
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator@poliwangi.ac.id'],
            [
                'name' => 'Operator Akademik',
                'password' => Hash::make('password'),
                'role' => UserRole::Operator,
            ]
        );

        $mahasiswaUser = User::updateOrCreate(
            ['email' => 'mahasiswa@poliwangi.ac.id'],
            [
                'name' => 'Antoni Mahasiswa',
                'password' => Hash::make('password'),
                'role' => UserRole::Mahasiswa,
            ]
        );

        Student::updateOrCreate(
            ['nim' => '2023000001'],
            [
                'user_id' => $mahasiswaUser->id,
                'nama' => $mahasiswaUser->name,
                'email' => $mahasiswaUser->email,
                'program_studi' => 'D4 Teknologi Rekayasa Perangkat Lunak',
                'angkatan' => 2023,
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567890',
                'alamat' => 'Banyuwangi, Jawa Timur',
                'ipk' => 3.75,
                'status' => 'aktif',
            ]
        );

        Student::factory()
            ->count(20)
            ->sequence(fn ($sequence) => [
                'nim' => '2023'.str_pad((string) ($sequence->index + 2), 6, '0', STR_PAD_LEFT),
            ])
            ->create();
    }
}
