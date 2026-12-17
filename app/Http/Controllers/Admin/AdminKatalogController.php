<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KatalogRequest;
use App\Http\Requests\KategoriRequest;
use App\Models\Katalog;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminKatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoriFilter = $request->query('kategori', 'semua');
        $daftarKategori = Kategori::orderBy('ID_Kategori')->get();
        $daftarFoto     = Katalog::Get_All_Katalog($kategoriFilter);

        return view('admin.katalog.index', compact(
            'daftarKategori',
            'daftarFoto',
            'kategoriFilter'
        ));
    }

    public function store(KatalogRequest $request)
    {
        $validated = $request->validated();
        $pathFoto  = $request->file('File_Foto')->store('katalog', 'public');

        Katalog::Add_Katalog([
            'ID_Kategori' => $validated['ID_Kategori'],
            'Judul'       => $validated['Judul'],
            'Deskripsi'   => $validated['Deskripsi'] ?? null,
            'File_Foto'   => $pathFoto,
        ]);

        return redirect()
            ->route('admin.katalog.index')
            ->with('success', 'Foto portofolio baru berhasil diunggah ke katalog.');
    }

    public function update(KatalogRequest $request, int $id)
    {
        $katalog   = Katalog::where('ID_Katalog', $id)->firstOrFail();
        $validated = $request->validated();

        $dataUpdate = [
            'ID_Kategori' => $validated['ID_Kategori'],
            'Judul'       => $validated['Judul'],
            'Deskripsi'   => $validated['Deskripsi'] ?? null,
        ];

        if ($request->hasFile('File_Foto')) {
            if ($katalog->File_Foto && Storage::disk('public')->exists($katalog->File_Foto)) {
                Storage::disk('public')->delete($katalog->File_Foto);
            }
            $dataUpdate['File_Foto'] = $request->file('File_Foto')->store('katalog', 'public');
        }

        Katalog::Update_Katalog($id, $dataUpdate);

        return redirect()
            ->route('admin.katalog.index')
            ->with('success', 'Data foto katalog berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $katalog = Katalog::where('ID_Katalog', $id)->firstOrFail();

        if ($katalog->File_Foto && Storage::disk('public')->exists($katalog->File_Foto)) {
            Storage::disk('public')->delete($katalog->File_Foto);
        }

        Katalog::Delete_Katalog($id);

        return redirect()
            ->route('admin.katalog.index')
            ->with('success', 'Foto berhasil dihapus dari katalog.');
    }

    // CRUD Kategori (Langsung kembali ke halaman Kelola Paket)
    public function storeKategori(KategoriRequest $request)
    {
        Kategori::create($request->validated());

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateKategori(KategoriRequest $request, int $id)
    {
        $kategori = Kategori::where('ID_Kategori', $id)->firstOrFail();
        $kategori->update($request->validated());

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyKategori(int $id)
    {
        $kategori = Kategori::withCount(['katalog', 'paket'])->where('ID_Kategori', $id)->firstOrFail();

        if ($kategori->katalog_count > 0 || $kategori->paket_count > 0) {
            return redirect()
                ->route('admin.paket.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh paket layanan atau foto katalog.');
        }

        $kategori->delete();

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}