<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('level_membership')) {
            Schema::create('level_membership', function (Blueprint $table) {
                $table->id('ID_Level');
                $table->string('Nama_Level', 50)->unique();
                $table->unsignedInteger('Syarat_Poin')->default(0);
                $table->string('Benefit')->nullable();
                $table->timestamps();
            });

            DB::table('level_membership')->insert([
                ['Nama_Level' => 'Bronze', 'Syarat_Poin' => 0,   'Benefit' => 'Poin setiap transaksi & akses voucher dasar', 'created_at' => now(), 'updated_at' => now()],
                ['Nama_Level' => 'Silver', 'Syarat_Poin' => 200, 'Benefit' => 'Diskon khusus member & prioritas jadwal',      'created_at' => now(), 'updated_at' => now()],
                ['Nama_Level' => 'Gold',   'Syarat_Poin' => 500, 'Benefit' => 'Diskon terbesar, gratis cetak & prioritas VIP', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (!Schema::hasTable('voucher')) {
            Schema::create('voucher', function (Blueprint $table) {
                $table->id('ID_Voucher');
                $table->string('Nama_Voucher', 100);
                $table->unsignedInteger('Nominal_Diskon')->default(0);
                $table->unsignedInteger('Poin_Dibutuhkan')->default(0);
                $table->boolean('Status_Aktif')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher');
        Schema::dropIfExists('level_membership');
    }
};