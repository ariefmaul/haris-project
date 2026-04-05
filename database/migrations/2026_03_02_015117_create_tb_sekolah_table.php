<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('tb_sekolah', function (Blueprint $table) {
        $table->id('id_sekolah');
        $table->string('kode_sekolah')->unique();
        $table->string('nama_sekolah');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('tb_sekolah');
}
};
