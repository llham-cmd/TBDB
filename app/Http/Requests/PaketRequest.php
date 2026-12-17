<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'Nama_Paket'   => 'required|string|max:100',
            'ID_Kategori'  => 'required|exists:kategori,ID_Kategori',
            'Deskripsi'    => 'required|string|max:2000',
            'Jumlah'       => 'required|integer|min:1',
            'Satuan'       => 'required|string|max:50',
            'Harga'        => 'required|numeric|min:0',
            'Status_Aktif' => 'required|boolean',
            'Foto_Cover'   => ($isUpdate ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'Nama_Paket.required'  => 'Nama paket tidak boleh kosong.',
            'ID_Kategori.required' => 'Kategori paket wajib dipilih.',
            'ID_Kategori.exists'   => 'Kategori yang dipilih tidak valid.',
            'Deskripsi.required'   => 'Deskripsi dan fasilitas paket tidak boleh kosong.',
            'Jumlah.required'      => 'Jumlah wajib diisi.',
            'Jumlah.min'           => 'Jumlah minimal 1.',
            'Satuan.required'      => 'Satuan wajib diisi (contoh: Sesi, Jam, Hari).',
            'Harga.required'       => 'Harga paket tidak boleh kosong.',
            'Harga.numeric'        => 'Harga harus berupa angka.',
            'Foto_Cover.required'  => 'Foto cover paket wajib diunggah.',
            'Foto_Cover.image'     => 'File harus berupa gambar.',
            'Foto_Cover.mimes'     => 'Format foto harus .jpg, .jpeg, atau .png.',
            'Foto_Cover.max'       => 'Ukuran foto maksimal 10 MB.',
        ];
    }
}