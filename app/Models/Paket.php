<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'paket';
    protected $primaryKey = 'ID_Paket';

    protected $fillable = [
        'ID_Kategori',
        'Nama_Paket',
        'Deskripsi',
        'Jumlah',
        'Satuan',
        'Harga',
        'Foto_Cover',
        'Jumlah_Terjual',
        'Status_Aktif',
    ];

    protected $casts = [
        'Harga'        => 'float',
        'Status_Aktif' => 'boolean',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'ID_Kategori', 'ID_Kategori');
    }

    public function katalog()
    {
        return $this->hasMany(Katalog::class, 'ID_Paket', 'ID_Paket');
    }

    public static function getFilteredPaket($kategoriId = null, $keyword = null, bool $onlyActive = false)
    {
        $query = self::with('kategori')->orderByDesc('ID_Paket');

        if ($onlyActive) {
            $query->where('Status_Aktif', true);
        }

        if (!empty($kategoriId) && $kategoriId !== 'semua') {
            $query->where('ID_Kategori', $kategoriId);
        }

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('Nama_Paket', 'LIKE', "%{$keyword}%")
                  ->orWhere('Deskripsi', 'LIKE', "%{$keyword}%")
                  ->orWhereHas('kategori', function ($qk) use ($keyword) {
                      $qk->where('Nama_Kategori', 'LIKE', "%{$keyword}%");
                  });
            });
        }

        return $query->get();
    }
}