<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();

            // wajib kalau kamu pakai sistem per sekolah
            $table->unsignedBigInteger('id_sekolah');

            $table->string('nama_pelanggan');
            $table->enum('kategori', ['guru', 'siswa']);
            $table->string('kelas')->nullable();
            $table->string('no_hp')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};