<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'ID_Kategori';

    protected $fillable = [
        'Nama_Kategori',
        'Deskripsi',
    ];

    public function katalog()
    {
        return $this->hasMany(Katalog::class, 'ID_Kategori', 'ID_Kategori');
    }

    public function paket()
    {
        return $this->hasMany(Paket::class, 'ID_Kategori', 'ID_Kategori');
    }
}