<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'ID_Kategori' => 'required|exists:kategori,ID_Kategori',
            'Judul'       => 'required|string|max:150',
            'Deskripsi'   => 'nullable|string|max:1000',
            'File_Foto'   => ($isUpdate ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'ID_Kategori.required' => 'Kategori foto wajib dipilih.',
            'ID_Kategori.exists'   => 'Kategori yang dipilih tidak valid.',
            'Judul.required'       => 'Judul foto tidak boleh kosong.',
            'File_Foto.required'   => 'Berkas foto wajib diunggah.',
            'File_Foto.image'      => 'File harus berupa gambar.',
            'File_Foto.mimes'      => 'Format foto harus .jpg, .jpeg, atau .png.',
            'File_Foto.max'        => 'Ukuran foto maksimal 10 MB.',
        ];
    }
}