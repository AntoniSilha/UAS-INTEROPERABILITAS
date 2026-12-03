<?php

namespace App\Http\Requests\Student;

use App\Enums\StudentStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'program_studi' => ['nullable', 'string', 'max:100'],
            'angkatan' => ['nullable', 'integer', 'between:2000,'.now()->year],
            'status' => ['nullable', Rule::enum(StudentStatus::class)],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * Pesan validasi dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'angkatan.between' => 'Angkatan harus berada di antara tahun 2000 dan tahun berjalan.',
            'per_page.max' => 'Jumlah data per halaman maksimal 100.',
            'status.enum' => 'Status mahasiswa tidak valid.',
        ];
    }
}
