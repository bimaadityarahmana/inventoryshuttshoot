<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('penyewaan', function (Blueprint $table) {
            // Make the old barang column nullable to prevent the error
            $table->string('barang')->nullable()->change();
            
            // If there are existing records with barang values, we can migrate them
            // to use barang_id by finding matching barang names in the barangs table
            DB::statement("
                UPDATE penyewaan p
                JOIN barangs b ON p.barang = b.nama_barang
                SET p.barang_id = b.id
                WHERE p.barang IS NOT NULL AND p.barang_id IS NULL
            ");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penyewaan', function (Blueprint $table) {
            $table->string('barang')->nullable(false)->change();
        });
    }
};
