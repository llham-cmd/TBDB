<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Users (Admin & Customer)
        Schema::create('users', function (Blueprint $table) {
            $table->id('ID_User');
            $table->string('Nama', 100);
            $table->string('Email', 100)->unique();
            $table->string('Password');
            $table->string('No_HP', 15);
            $table->text('Alamat')->nullable();
            $table->enum('Role', ['admin', 'customer'])->default('customer');
            $table->enum('Tipe_Membership', ['Bronze', 'Silver', 'Gold'])->nullable()->default(null);
            $table->integer('Poin_Loyalitas')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        // Tambahan Wajib Laravel 11/12: Password Reset & Sessions
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // 2. Tabel Kategori
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('ID_Kategori');
            $table->string('Nama_Kategori', 100);
            $table->text('Deskripsi')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Paket Fotografi
        Schema::create('paket', function (Blueprint $table) {
            $table->id('ID_Paket');
            $table->unsignedBigInteger('ID_Kategori');
            $table->string('Nama_Paket', 100);
            $table->text('Deskripsi');
            $table->integer('Jumlah')->default(1);
            $table->string('Satuan', 50)->default('Sesi');
            $table->decimal('Harga', 12, 2);
            $table->string('Foto_Cover')->nullable();
            $table->integer('Jumlah_Terjual')->default(0);
            $table->boolean('Status_Aktif')->default(true);
            $table->timestamps();

            $table->foreign('ID_Kategori')
                  ->references('ID_Kategori')->on('kategori')
                  ->onDelete('restrict');
        });

        // 4. Tabel Katalog (Portofolio Foto)
        Schema::create('katalog', function (Blueprint $table) {
            $table->id('ID_Katalog');
            $table->unsignedBigInteger('ID_Kategori');
            $table->unsignedBigInteger('ID_Paket')->nullable();
            $table->string('Judul', 150);
            $table->text('Deskripsi')->nullable();
            $table->string('File_Foto');
            $table->timestamps();

            $table->foreign('ID_Kategori')
                  ->references('ID_Kategori')->on('kategori')
                  ->onDelete('restrict');

            $table->foreign('ID_Paket')
                  ->references('ID_Paket')->on('paket')
                  ->onDelete('set null');
        });

        // 5. Tabel Jadwal
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id('ID_Jadwal');
            $table->date('Tanggal')->unique();
            $table->enum('Status', ['Tersedia', 'Penuh', 'Diblokir'])->default('Tersedia');
            $table->string('Catatan')->nullable();
            $table->timestamps();
        });

        // 6. Tabel Voucher
        Schema::create('voucher', function (Blueprint $table) {
            $table->id('ID_Voucher');
            $table->string('Kode_Voucher', 50)->nullable()->unique();
            $table->string('Nama_Voucher', 100);
            $table->integer('Poin_Dibutuhkan')->default(0);
            $table->decimal('Nominal_Diskon', 12, 2);
            $table->boolean('Status_Aktif')->default(true);
            $table->timestamps();
        });

        // 7. Tabel Klaim Voucher
        Schema::create('klaim_voucher', function (Blueprint $table) {
            $table->id('ID_Klaim');
            $table->unsignedBigInteger('ID_User');
            $table->unsignedBigInteger('ID_Voucher');
            $table->date('Tanggal_Klaim');
            $table->boolean('Status_Terpakai')->default(false);
            $table->timestamps();

            $table->foreign('ID_User')->references('ID_User')->on('users')->onDelete('cascade');
            $table->foreign('ID_Voucher')->references('ID_Voucher')->on('voucher')->onDelete('cascade');
        });

        // 8. Tabel Pemesanan
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('ID_Pemesanan');
            $table->string('Kode_Booking', 30)->unique();
            $table->unsignedBigInteger('ID_User')->nullable();
            $table->unsignedBigInteger('ID_Paket');
            $table->unsignedBigInteger('ID_Voucher')->nullable();
            $table->date('Tanggal_Pemotretan');
            $table->time('Jam_Pemotretan');
            $table->string('Lokasi');
            $table->text('Catatan')->nullable();
            $table->decimal('Total_Harga', 12, 2);
            $table->enum('Status_Pembayaran', ['Menunggu Pembayaran', 'Lunas', 'Kadaluarsa/Gagal'])->default('Menunggu Pembayaran');
            $table->enum('Status_Pengerjaan', ['Menunggu Konfirmasi', 'Sesi Pemotretan', 'Proses Editing', 'Selesai', 'Dibatalkan'])->default('Menunggu Konfirmasi');
            $table->timestamps();

            $table->foreign('ID_User')->references('ID_User')->on('users')->onDelete('cascade');
            $table->foreign('ID_Paket')->references('ID_Paket')->on('paket')->onDelete('restrict');
            $table->foreign('ID_Voucher')->references('ID_Voucher')->on('voucher')->onDelete('set null');
        });

        // 9. Tabel Pembayaran (Midtrans)
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('ID_Pembayaran');
            $table->unsignedBigInteger('ID_Pemesanan')->unique();
            $table->string('Midtrans_Order_ID', 100)->unique();
            $table->string('Snap_Token')->unique()->nullable();
            $table->string('Metode_Pembayaran', 50)->nullable();
            $table->decimal('Gross_Amount', 12, 2);
            $table->string('Status', 50)->default('pending');
            $table->timestamp('Waktu_Bayar')->nullable();
            $table->timestamps();

            $table->foreign('ID_Pemesanan')->references('ID_Pemesanan')->on('pemesanan')->onDelete('cascade');
        });

        // 10. Tabel Riwayat Pesanan
        Schema::create('riwayat_pesanan', function (Blueprint $table) {
            $table->id('ID_Riwayat');
            $table->unsignedBigInteger('ID_Pemesanan');
            $table->string('Status_Update', 100);
            $table->timestamp('Waktu_Update')->useCurrent();

            $table->foreign('ID_Pemesanan')->references('ID_Pemesanan')->on('pemesanan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pesanan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pemesanan');
        Schema::dropIfExists('klaim_voucher');
        Schema::dropIfExists('voucher');
        Schema::dropIfExists('jadwal');
        Schema::dropIfExists('katalog');
        Schema::dropIfExists('paket');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};