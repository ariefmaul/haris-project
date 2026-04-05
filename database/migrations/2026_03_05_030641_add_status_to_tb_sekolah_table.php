<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_sekolah', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'tidak_aktif'])
            ->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('tb_sekolah', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};