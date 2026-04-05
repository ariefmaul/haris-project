<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {

            if (!Schema::hasColumn('produks', 'barcode')) {
                $table->string('barcode')->nullable()->unique();
            }

            if (!Schema::hasColumn('produks', 'kategori_id')) {
                $table->unsignedBigInteger('kategori_id');
            }

            if (!Schema::hasColumn('produks', 'supplier_id')) {
                $table->unsignedBigInteger('supplier_id');
            }

            if (!Schema::hasColumn('produks', 'satuan')) {
                $table->string('satuan');
            }

            if (!Schema::hasColumn('produks', 'harga_beli')) {
                $table->integer('harga_beli');
            }

            if (!Schema::hasColumn('produks', 'harga_jual')) {
                $table->integer('harga_jual');
            }

        });
    }

    public function down(): void
    {
        //
    }
};