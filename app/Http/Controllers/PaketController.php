<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function beranda(Request $request)
    {
        $daftarKategori = Kategori::orderBy('ID_Kategori')->get();$daftarPaket    = Paket::with('kategori')
            ->where('Status_Aktif', 1)
            ->orderBy('ID_Paket')
            ->get();

        return view('customer.beranda', compact('daftarKategori', 'daftarPaket'));
    }

    public function index(Request $request)
    {
        $kategoriFilter =$request->query('kategori', 'semua');
        $budgetMax      =$request->query('budget');

        $daftarKategori = Kategori::orderBy('ID_Kategori')->get();

        $query = Paket::with('kategori')->where('Status_Aktif', 1);

        if (!empty($kategoriFilter) &&$kategoriFilter !== 'semua') {
            $query->where('ID_Kategori',$kategoriFilter);
        }

        if (!empty($budgetMax) && is_numeric($budgetMax)) {
            $query->where('Harga', '<=', (float)$budgetMax);
        }

        $daftarPaket =$query->orderBy('ID_Paket')->get();

        return view('customer.paket', compact(
            'daftarKategori',
            'daftarPaket',
            'kategoriFilter',
            'budgetMax'
        ));
    }

    public function rekomendasi(Request $request)
    {
        $kategoriFilter =$request->query('kategori', '');
        $budgetMax      =$request->query('budget', '');
        $durasiFilter   =$request->query('durasi', '');

        $daftarKategori = Kategori::orderBy('ID_Kategori')->get();

        $query = Paket::with('kategori')->where('Status_Aktif', 1);

        if (!empty($kategoriFilter) &&$kategoriFilter !== 'semua') {
            $query->where('ID_Kategori',$kategoriFilter);
        }

        if (!empty($budgetMax) && is_numeric($budgetMax)) {
            $query->where('Harga', '<=', (float)$budgetMax);
        }

        if (!empty($durasiFilter)) {$query->where(function ($q) use ($durasiFilter) {
                $q->where('Jumlah', 'like', '\%' .$durasiFilter . '%')
                  ->orWhere('Satuan', 'like', '%' . $durasiFilter . '%')
                  ->orWhereRaw("CONCAT(Jumlah, ' ', Satuan) LIKE ?", ['%' . $durasiFilter . '%']);
            });
        }

        $paketRekomendasi = $query->orderBy('Harga', 'asc')->get();$tidakAdaHasil    = false;

        if ($paketRekomendasi->isEmpty()) {$tidakAdaHasil = true;
            $fallbackQuery = Paket::with('kategori')->where('Status_Aktif', 1);

            if (!empty($kategoriFilter) &&$kategoriFilter !== 'semua') {
                $fallbackQuery->where('ID_Kategori',$kategoriFilter);
            }

            if (!empty($budgetMax) && is_numeric($budgetMax)) {
                $fallbackQuery->orderByRaw('ABS(Harga - ?)', [(float)$budgetMax]);
            } else {
                $fallbackQuery->orderBy('Harga', 'asc');
            }

            $paketRekomendasi =$fallbackQuery->limit(4)->get();

            if ($paketRekomendasi->isEmpty()) {$paketRekomendasi = Paket::with('kategori')
                    ->where('Status_Aktif', 1)
                    ->orderBy('Harga', 'asc')
                    ->limit(4)
                    ->get();
            }
        }

        return view('customer.rekomendasi', compact(
            'daftarKategori',
            'paketRekomendasi',
            'kategoriFilter',
            'budgetMax',
            'durasiFilter',
            'tidakAdaHasil'
        ));
    }

    public function show(int $id)
    {
        $paket = Paket::with('kategori')
            ->where('ID_Paket', $id)
            ->firstOrFail();

        return view('customer.paket-detail', compact('paket'));
    }
}