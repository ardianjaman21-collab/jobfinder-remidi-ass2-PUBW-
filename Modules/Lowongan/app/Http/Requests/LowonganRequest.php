<?php

namespace Modules\Lowongan\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LowonganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'posisi' => ['required', 'string', 'max:255'],
            'perusahaan' => ['required', 'string', 'max:255'],
            'lokasi_kerja' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'gaji' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'posisi.required' => 'Posisi wajib diisi.',
            'perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'lokasi_kerja.required' => 'Lokasi kerja wajib diisi.',
            'gaji.integer' => 'Gaji harus berupa angka.',
            'gaji.min' => 'Gaji tidak boleh negatif.',
        ];
    }
}