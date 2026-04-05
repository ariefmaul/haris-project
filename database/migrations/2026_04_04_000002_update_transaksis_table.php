<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('metode_pembayaran')->default('cash');
            $table->integer('bayar')->default(0);
            $table->integer('kembalian')->default(0);
            $table->unsignedBigInteger('id_user')->nullable()->after('id_sekolah');
        });

        // Jika menggunakan MySQL dan kolom harus dibuat nullable tanpa doctrine/dbal.
        DB::statement('ALTER TABLE transaksis MODIFY COLUMN id_pelanggan BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn(['metode_pembayaran', 'bayar', 'kembalian', 'id_user']);
        });

        DB::statement('ALTER TABLE transaksis MODIFY COLUMN id_pelanggan BIGINT UNSIGNED NOT NULL');
    }
};
