<?php

namespace App\Http\Requests\Student;

use App\Enums\StudentStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('students:create') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id', 'unique:students,user_id'],
            'nim' => ['required', 'string', 'max:20', 'unique:students,nim'],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:students,email'],
            'program_studi' => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'between:2000,'.now()->year],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^08[0-9]{8,12}$/'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'ipk' => ['nullable', 'numeric', 'between:0,4'],
            'status' => ['sometimes', Rule::enum(StudentStatus::class)],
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
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.required' => 'Nama mahasiswa wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'program_studi.required' => 'Program studi wajib diisi.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'angkatan.between' => 'Angkatan harus berada di antara tahun 2000 dan tahun berjalan.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P.',
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan terdiri dari 10-14 digit.',
            'ipk.between' => 'IPK harus berada di antara 0 dan 4.',
            'status.enum' => 'Status mahasiswa tidak valid.',
            'user_id.exists' => 'Akun pengguna tidak ditemukan.',
            'user_id.unique' => 'Akun pengguna sudah terhubung dengan mahasiswa lain.',
        ];
    }
}
