<?php

namespace App\Http\Requests;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // POST/PUT -> wajib diisi; PATCH -> hanya field yang dikirim yang divalidasi
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'title' => [
                $presence, 'string', 'max:255',
                // saat update, abaikan judul milik media itu sendiri
                Rule::unique('media', 'title')->ignore($this->route('media')),
            ],
            'type'         => [$presence, 'string', Rule::in(Media::TYPES)],
            'genre'        => [$presence, 'string', 'max:100'],
            'release_year' => ['nullable', 'integer', 'between:1888,' . ((int) date('Y') + 1)],
            'description'  => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'Judul media wajib diisi',
            'title.unique'       => 'Judul media sudah terdaftar',
            'type.required'      => 'Jenis media wajib diisi',
            'type.in'            => 'Jenis media harus salah satu dari: ' . implode(', ', Media::TYPES),
            'genre.required'     => 'Genre wajib diisi',
            'release_year.integer' => 'Tahun rilis harus berupa angka',
            'release_year.between' => 'Tahun rilis tidak valid',
        ];
    }
}
