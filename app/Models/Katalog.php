<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Katalog extends Model
{
    use HasFactory;

    // Variabel / Properti Model
    protected $table = 'katalog';
    protected $primaryKey = 'ID_Katalog';
    protected $fillable = [
        'ID_Kategori',
        'Judul',
        'Deskripsi',
        'File_Foto',
    ];

    // 1. Function relasi ke tabel Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'ID_Kategori', 'ID_Kategori');
    }

    // 2. Function mengambil seluruh data katalog (dengan filter kategori)
    public static function Get_All_Katalog($kategoriFilter = 'semua')
    {
        $query = self::with('kategori')->orderBy('ID_Katalog', 'desc');

        if ($kategoriFilter !== 'semua' && !empty($kategoriFilter)) {
            $query->where('ID_Kategori', $kategoriFilter);
        }

        return $query->get();
    }

    // 3. Function menambah data katalog baru
    public static function Add_Katalog(array $data)
    {
        return self::create($data);
    }

    // 4. Function memperbarui data katalog
    public static function Update_Katalog(int $id, array $data)
    {
        $katalog = self::where('ID_Katalog', $id)->firstOrFail();
        $katalog->update($data);

        return $katalog;
    }

    // 5. Function menghapus data katalog
    public static function Delete_Katalog(int $id)
    {
        $katalog = self::where('ID_Katalog', $id)->firstOrFail();

        return $katalog->delete();
    }
}