<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Customer Default
        DB::table('users')->insert([
            [
                'Nama'            => 'Admin Taman Indah',
                'Email'           => 'admin@tamanindah.com',
                'Password'        => Hash::make('Admin@1234'),
                'No_HP'           => '081234567890',
                'Alamat'          => 'Yogyakarta',
                'Role'            => 'admin',
                'Tipe_Membership' => 'Gold',
                'Poin_Loyalitas'  => 500,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'Nama'            => 'Customer Demo',
                'Email'           => 'customer@tamanindah.com',
                'Password'        => Hash::make('User@1234'),
                'No_HP'           => '089876543210',
                'Alamat'          => 'Sleman, Yogyakarta',
                'Role'            => 'customer',
                'Tipe_Membership' => 'Bronze',
                'Poin_Loyalitas'  => 100,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);

        // 2. Kategori Fotografi
        DB::table('kategori')->insert([
            ['ID_Kategori' => 1, 'Nama_Kategori' => 'Wedding', 'Deskripsi' => 'Dokumentasi akad dan resepsi pernikahan', 'created_at' => now(), 'updated_at' => now()],
            ['ID_Kategori' => 2, 'Nama_Kategori' => 'Prewedding', 'Deskripsi' => 'Sesi foto outdoor maupun indoor sebelum pernikahan', 'created_at' => now(), 'updated_at' => now()],
            ['ID_Kategori' => 3, 'Nama_Kategori' => 'Wisuda', 'Deskripsi' => 'Sesi foto kelulusan personal dan keluarga', 'created_at' => now(), 'updated_at' => now()],
            ['ID_Kategori' => 4, 'Nama_Kategori' => 'Keluarga', 'Deskripsi' => 'Sesi foto studio dan outdoor bersama keluarga', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Sampel Data Paket Fotografi (Sesuai Mockup UI)
        DB::table('paket')->insert([
            [
                'ID_Kategori'  => 1,
                'Nama_Paket'   => 'Paket Wedding Gold',
                'Deskripsi'    => 'Dokumentasi lengkap akad & resepsi, 2 fotografer, 1 videografer, album cetak eksklusif, dan seluruh file edit.',
                'Jumlah'       => 1,
                'Satuan'       => 'Hari',
                'Harga'        => 5500000,
                'Foto_Cover'   => null,
                'Status_Aktif' => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'ID_Kategori'  => 2,
                'Nama_Paket'   => 'Paket Prewedding Silver',
                'Deskripsi'    => 'Sesi foto prewedding 4 jam, 2 lokasi pilihan, 100 foto edit, video teaser sinematik, dan cetak 2 foto berbingkai.',
                'Jumlah'       => 4,
                'Satuan'       => 'Jam',
                'Harga'        => 2800000,
                'Foto_Cover'   => null,
                'Status_Aktif' => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'ID_Kategori'  => 3,
                'Nama_Paket'   => 'Paket Wisuda Premium',
                'Deskripsi'    => 'Sesi foto wisuda 2 jam, unlimited foto, 50 foto edit pilihan, dan cetak 10 foto ukuran 4R.',
                'Jumlah'       => 2,
                'Satuan'       => 'Jam',
                'Harga'        => 1500000,
                'Foto_Cover'   => null,
                'Status_Aktif' => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'ID_Kategori'  => 1,
                'Nama_Paket'   => 'Paket Akad Intimate',
                'Deskripsi'    => 'Dokumentasi khidmat prosesi akad nikah durasi 4 jam, 1 fotografer utama, 1 asisten, dan 150 foto edit.',
                'Jumlah'       => 4,
                'Satuan'       => 'Jam',
                'Harga'        => 3500000,
                'Foto_Cover'   => null,
                'Status_Aktif' => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'ID_Kategori'  => 4,
                'Nama_Paket'   => 'Paket Family Portrait',
                'Deskripsi'    => 'Sesi foto studio keluarga maksimal 6 orang, durasi 1,5 jam, 30 foto edit, dan cetak kanvas ukuran 40x60 cm.',
                'Jumlah'       => 1,
                'Satuan'       => 'Sesi',
                'Harga'        => 1200000,
                'Foto_Cover'   => null,
                'Status_Aktif' => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);

        // 4. Sampel Data Katalog Portofolio
        $sampleKatalog = [
            ['ID_Kategori' => 1, 'Judul' => 'Akad Nikah Sakral Jogja', 'Deskripsi' => 'Dokumentasi momen akad adat Jawa'],
            ['ID_Kategori' => 1, 'Judul' => 'Resepsi Garden Party', 'Deskripsi' => 'Suasana resepsi pernikahan outdoor'],
            ['ID_Kategori' => 2, 'Judul' => 'Prewedding Hutan Pinus', 'Deskripsi' => 'Konsep natural di Hutan Pinus Mangunan'],
            ['ID_Kategori' => 3, 'Judul' => 'Wisuda UGM & Amikom', 'Deskripsi' => 'Potret kelulusan outdoor kampus'],
            ['ID_Kategori' => 1, 'Judul' => 'Intimate Wedding Ceremony', 'Deskripsi' => 'Momen hangat bersama keluarga inti'],
            ['ID_Kategori' => 2, 'Judul' => 'Prewedding Sunset Pantai', 'Deskripsi' => 'Siluet senja di pesisir selatan'],
            ['ID_Kategori' => 3, 'Judul' => 'Wisuda Keluarga Bahagia', 'Deskripsi' => 'Foto studio keluarga wisudawan'],
            ['ID_Kategori' => 1, 'Judul' => 'Detail Cincin & Dekorasi', 'Deskripsi' => 'Macro shot detail pernikahan'],
        ];

        foreach ($sampleKatalog as $item) {
            DB::table('katalog')->insert([
                'ID_Kategori' => $item['ID_Kategori'],
                'Judul'       => $item['Judul'],
                'Deskripsi'   => $item['Deskripsi'],
                'File_Foto'   => '',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}