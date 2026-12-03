<?php

namespace App\Http\Requests\Student;

use App\Enums\StudentStatus;
use App\Models\Student;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('students:update') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Student $student */
        $student = $this->route('student');

        return [
            'user_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id', Rule::unique('students', 'user_id')->ignore($student)],
            'nim' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('students', 'nim')->ignore($student)],
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student)],
            'program_studi' => ['sometimes', 'required', 'string', 'max:100'],
            'angkatan' => ['sometimes', 'required', 'integer', 'between:2000,'.now()->year],
            'jenis_kelamin' => ['sometimes', 'required', Rule::in(['L', 'P'])],
            'no_hp' => ['sometimes', 'nullable', 'string', 'max:20', 'regex:/^08[0-9]{8,12}$/'],
            'alamat' => ['sometimes', 'nullable', 'string', 'max:500'],
            'ipk' => ['sometimes', 'nullable', 'numeric', 'between:0,4'],
            'status' => ['sometimes', 'required', Rule::enum(StudentStatus::class)],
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
            'nim.unique' => 'NIM sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'angkatan.between' => 'Angkatan harus berada di antara tahun 2000 dan tahun berjalan.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P.',
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan terdiri dari 10-14 digit.',
            'ipk.between' => 'IPK harus berada di antara 0 dan 4.',
            'status.enum' => 'Status mahasiswa tidak valid.',
            'user_id.unique' => 'Akun pengguna sudah terhubung dengan mahasiswa lain.',
        ];
    }
}
