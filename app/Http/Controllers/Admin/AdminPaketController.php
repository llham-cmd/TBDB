<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaketRequest;
use App\Models\Kategori;
use App\Models\Paket;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AdminPaketController extends Controller
{
    public function index(Request $request)
    {
        $kategoriFilter = $request->query('kategori', 'semua');
        $keyword        = $request->query('search');
        $daftarKategori = Kategori::withCount(['paket', 'katalog'])->orderBy('ID_Kategori')->get();
        $daftarPaket    = Paket::getFilteredPaket($kategoriFilter, $keyword, false);

        return view('admin.paket.index', compact(
            'daftarKategori',
            'daftarPaket',
            'kategoriFilter',
            'keyword'
        ));
    }

    public function store(PaketRequest $request)
    {
        try {
            $validated = $request->validated();
            $pathFoto  = $request->file('Foto_Cover')->store('paket', 'public');

            Paket::create([
                'ID_Kategori'  => $validated['ID_Kategori'],
                'Nama_Paket'   => $validated['Nama_Paket'],
                'Deskripsi'    => $validated['Deskripsi'],
                'Jumlah'       => $validated['Jumlah'],
                'Satuan'       => $validated['Satuan'],
                'Harga'        => $validated['Harga'],
                'Status_Aktif' => $validated['Status_Aktif'],
                'Foto_Cover'   => $pathFoto,
            ]);

            return redirect()
                ->route('admin.paket.index')
                ->with('success', 'Paket fotografi baru berhasil ditambahkan.');
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.paket.index')
                ->withInput()
                ->with('error', 'Gagal menyimpan paket ke database. Silakan coba lagi.');
        }
    }

    public function update(PaketRequest $request, int $id)
    {
        try {
            $paket     = Paket::where('ID_Paket', $id)->firstOrFail();
            $validated = $request->validated();

            $dataUpdate = [
                'ID_Kategori'  => $validated['ID_Kategori'],
                'Nama_Paket'   => $validated['Nama_Paket'],
                'Deskripsi'    => $validated['Deskripsi'],
                'Jumlah'       => $validated['Jumlah'],
                'Satuan'       => $validated['Satuan'],
                'Harga'        => $validated['Harga'],
                'Status_Aktif' => $validated['Status_Aktif'],
            ];

            $fotoLama  = $paket->Foto_Cover;
            $gantiFoto = $request->hasFile('Foto_Cover');

            if ($gantiFoto) {
                $dataUpdate['Foto_Cover'] = $request->file('Foto_Cover')->store('paket', 'public');
            }

            $paket->update($dataUpdate);

            if ($gantiFoto && $fotoLama && Storage::disk('public')->exists($fotoLama)) {
                Storage::disk('public')->delete($fotoLama);
            }

            return redirect()
                ->route('admin.paket.index')
                ->with('success', 'Data paket berhasil diperbarui.');
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.paket.index')
                ->withInput()
                ->with('error', 'Gagal memperbarui data paket di database.');
        }
    }

    public function destroy(int $id)
    {
        try {
            $paket    = Paket::where('ID_Paket', $id)->firstOrFail();
            $fotoLama = $paket->Foto_Cover;

            $paket->delete();

            if ($fotoLama && Storage::disk('public')->exists($fotoLama)) {
                Storage::disk('public')->delete($fotoLama);
            }

            return redirect()
                ->route('admin.paket.index')
                ->with('success', 'Paket fotografi berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.paket.index')
                ->with('error', 'Paket tidak dapat dihapus karena sudah terhubung dengan data pemesanan.');
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.paket.index')
                ->with('error', 'Terjadi kesalahan saat menghapus paket.');
        }
    }
}