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
        Schema::table('barangs', function (Blueprint $table) {
            // Add new kategori_id column
            $table->unsignedBigInteger('kategori_id')->nullable()->after('jumlah_barang');
            $table->foreign('kategori_id')->references('id')->on('kategoris')->onDelete('set null');
            
            // We'll keep the old kategori column temporarily for data migration
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }
};
