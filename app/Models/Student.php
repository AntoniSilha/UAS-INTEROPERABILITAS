<?php

namespace App\Models;

use App\Enums\StudentStatus;
use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'nim',
    'nama',
    'email',
    'program_studi',
    'angkatan',
    'jenis_kelamin',
    'no_hp',
    'alamat',
    'ipk',
    'status',
])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
            'ipk' => 'decimal:2',
            'status' => StudentStatus::class,
        ];
    }

    /**
     * Akun pengguna yang terhubung dengan data mahasiswa.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Menentukan apakah mahasiswa masih berstatus aktif.
     */
    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    /**
     * Filter pencarian berdasarkan NIM, nama, atau email.
     *
     * @param  Builder<Student>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            $query->where('nim', 'like', "%{$term}%")
                ->orWhere('nama', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%");
        });
    }

    /**
     * Filter mahasiswa berdasarkan program studi.
     *
     * @param  Builder<Student>  $query
     */
    public function scopeProgramStudi(Builder $query, ?string $programStudi): void
    {
        if (blank($programStudi)) {
            return;
        }

        $query->where('program_studi', $programStudi);
    }
}
