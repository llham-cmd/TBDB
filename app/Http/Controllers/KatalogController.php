<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function Get_All_Katalog(Request $request)
    {
        $kategoriAktif = $request->query('kategori', 'semua');
        $keyword       = $request->query('search');

        $daftarKategori = Kategori::orderBy('ID_Kategori')->get();
        $daftarFoto     = Katalog::Get_All_Katalog($kategoriAktif, $keyword);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'data'   => $daftarFoto->map(function ($foto) {
                    return [
                        'ID_Katalog'    => $foto->ID_Katalog,
                        'Judul'         => $foto->Judul,
                        'Deskripsi'     => $foto->Deskripsi,
                        'Nama_Kategori' => $foto->kategori->Nama_Kategori ?? '-',
                        'File_Foto_Url' => $foto->File_Foto ? asset('storage/' . $foto->File_Foto) : null,
                    ];
                }),
            ]);
        }

        return view('customer.katalog', compact(
            'daftarKategori',
            'daftarFoto',
            'kategoriAktif',
            'keyword'
        ));
    }
}