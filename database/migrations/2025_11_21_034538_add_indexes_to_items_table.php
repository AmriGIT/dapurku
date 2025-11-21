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
        Schema::table('items', function (Blueprint $table) {
            // Index yang WAJIB ada untuk performa cepat
            $table->index('created_by');                    // sering dipakai role dapur
            $table->index('user_id');                        // kalau kamu pakai user_id
            $table->index('category_item_id');               // filter berdasarkan kategori
            $table->index('no_po');                          // cari berdasarkan nomor PO
            $table->index('waktu_pengiriman');               // filter tanggal pengiriman

            // Composite index (SUPER CEPAT untuk query kombinasi)
            $table->index(['created_by', 'category_item_id']);     // dapur lihat per kategori
            $table->index(['user_id', 'waktu_pengiriman']);        // laporan per user + tanggal
            $table->index(['category_item_id', 'waktu_pengiriman']); // stok per kategori + tanggal
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex(['created_by']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['category_item_id']);
            $table->dropIndex(['no_po']);
            $table->dropIndex(['waktu_pengiriman']);

            // Hapus composite index
            $table->dropIndex(['created_by', 'category_item_id']);
            $table->dropIndex(['user_id', 'waktu_pengiriman']);
            $table->dropIndex(['category_item_id', 'waktu_pengiriman']);
        });
    }
};
