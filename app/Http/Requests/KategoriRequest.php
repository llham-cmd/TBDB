<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Diizinkan sementara sebelum fitur Login & Role Admin diaktifkan
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        $uniqueRule = $id
            ? 'unique:kategori,Nama_Kategori,' . $id . ',ID_Kategori'
            : 'unique:kategori,Nama_Kategori';

        return [
            'Nama_Kategori' => ['required', 'string', 'max:100', $uniqueRule],
            'Deskripsi'     => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'Nama_Kategori.required' => 'Nama kategori tidak boleh kosong.',
            'Nama_Kategori.max'      => 'Nama kategori maksimal 100 karakter.',
            'Nama_Kategori.unique'   => 'Nama kategori tersebut sudah ada.',
            'Deskripsi.max'          => 'Deskripsi kategori maksimal 255 karakter.',
        ];
    }
}