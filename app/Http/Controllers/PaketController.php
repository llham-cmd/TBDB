<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaketController extends Controller
{
    public function beranda(Request $request)
    {
        $daftarKategori = Kategori::orderBy('ID_Kategori')->get();
        $daftarPaket    = Paket::with('kategori')
            ->where('Status_Aktif', 1)
            ->orderBy('ID_Paket')
            ->get();

        return view('customer.beranda', compact('daftarKategori', 'daftarPaket'));
    }

    public function index(Request $request)
    {
        $kategoriFilter = $request->query('kategori', 'semua');
        $budgetMax      = $request->query('budget');

        $daftarKategori = Kategori::orderBy('ID_Kategori')->get();

        $query = Paket::with('kategori')->where('Status_Aktif', 1);

        if (!empty($kategoriFilter) && $kategoriFilter !== 'semua') {
            $query->where('ID_Kategori', $kategoriFilter);
        }

        if (!empty($budgetMax) && is_numeric($budgetMax)) {
            $query->where('Harga', '<=', (float)$budgetMax);
        }

        $daftarPaket = $query->orderBy('ID_Paket')->get();

        return view('customer.paket', compact(
            'daftarKategori',
            'daftarPaket',
            'kategoriFilter',
            'budgetMax'
        ));
    }

    public function rekomendasi(Request $request)
    {
        $daftarKategori = DB::table('kategori')->orderBy('Nama_Kategori')->get();

        $kategoriFilter = $request->query('kategori', 'semua');
        $budgetMax      = $request->query('budget');
        $durasiFilter   = $request->query('durasi');

        $adaFilter = ($kategoriFilter && $kategoriFilter !== 'semua')
            || $request->filled('budget')
            || $request->filled('durasi');

        $query = DB::table('paket')
            ->leftJoin('kategori', 'paket.ID_Kategori', '=', 'kategori.ID_Kategori')
            ->select('paket.*', 'kategori.Nama_Kategori');

        if ($kategoriFilter && $kategoriFilter !== 'semua') {
            $query->where('paket.ID_Kategori', $kategoriFilter);
        }

        if ($request->filled('budget')) {
            $query->where('paket.Harga', '<=', (int) $budgetMax);
        }

        if ($request->filled('durasi')) {
            $query->where('paket.Deskripsi', 'like', "%{$durasiFilter}%");
        }

        $hasil = $query->orderBy('paket.Harga')->get();
        $tidakAdaHasil = false;

        if ($adaFilter && $hasil->isEmpty()) {
            $tidakAdaHasil = true;

            $fallbackQuery = DB::table('paket')
                ->leftJoin('kategori', 'paket.ID_Kategori', '=', 'kategori.ID_Kategori')
                ->select('paket.*', 'kategori.Nama_Kategori');

            if ($request->filled('budget')) {
                $fallbackQuery->orderByRaw('ABS(paket.Harga - ?)', [(int) $budgetMax]);
            } else {
                $fallbackQuery->orderBy('paket.Harga');
            }

            $hasil = $fallbackQuery->limit(4)->get();
        }

        // Format agar $paket->kategori->Nama_Kategori tetap jalan di view Anda
        $paketRekomendasi = $hasil->map(function ($p) {
            $p->kategori = (object) ['Nama_Kategori' => $p->Nama_Kategori ?? 'Umum'];
            return $p;
        });

        return view('customer.rekomendasi', compact(
            'daftarKategori',
            'kategoriFilter',
            'budgetMax',
            'durasiFilter',
            'paketRekomendasi',
            'tidakAdaHasil'
        ));
    }

    public function show($id)
    {
        $paket = DB::table('paket')
            ->leftJoin('kategori', 'paket.ID_Kategori', '=', 'kategori.ID_Kategori')
            ->where('paket.ID_Paket', $id)
            ->select('paket.*', 'kategori.Nama_Kategori')
            ->first();

        abort_if(!$paket, 404, 'Paket tidak ditemukan.');

        // Opsional: jika di view detail-paket.blade.php Anda memanggil $paket->kategori->Nama_Kategori
        $paket->kategori = (object) ['Nama_Kategori' => $paket->Nama_Kategori ?? 'Umum'];

        return view('customer.detail-paket', compact('paket'));
    }
}
