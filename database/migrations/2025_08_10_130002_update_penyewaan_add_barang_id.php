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
        Schema::table('penyewaan', function (Blueprint $table) {
            // Add barang_id foreign key
            $table->unsignedBigInteger('barang_id')->nullable()->after('nama_peminjam');
            $table->foreign('barang_id')->references('id')->on('barangs')->onDelete('set null');
            
            // We'll keep the old barang column temporarily for data migration
            // Later we can drop it after ensuring data integrity
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penyewaan', function (Blueprint $table) {
            $table->dropForeign(['barang_id']);
            $table->dropColumn('barang_id');
        });
    }
};
