<?php

namespace Modules\Lamaran\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LamaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $cvRule = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'lowongan_id' => ['required', 'exists:lowongans,id'],
            'deskripsi_lamaran' => ['required', 'string', 'max:2000'],
            'cv' => [$cvRule, 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'lowongan_id.required' => 'Lowongan wajib dipilih.',
            'lowongan_id.exists' => 'Lowongan yang dipilih tidak valid.',
            'deskripsi_lamaran.required' => 'Deskripsi lamaran wajib diisi.',
            'deskripsi_lamaran.max' => 'Deskripsi maksimal 2000 karakter.',
            'cv.required' => 'File CV wajib diunggah.',
            'cv.file' => 'CV harus berupa file.',
            'cv.mimes' => 'CV harus berformat pdf, doc, atau docx.',
            'cv.max' => 'Ukuran CV maksimal 2 MB.',
            'cv.uploaded' => 'CV gagal diunggah (ukuran maksimal 2 MB).',
        ];
    }
}