<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            // Kolom audit manual (yang ingin kamu kontrol sendiri)
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            // Kolom data utama
            $table->string('nama');
            $table->integer('jumlah');
            $table->string('satuan');
            $table->decimal('harga', 12, 2);
            $table->date('waktu_pengiriman');
            $table->string('no_po')->nullable();
            $table->text('deskripsi_produk')->nullable();
            $table->string('foto_bahan')->nullable();

            // Relasi ke kategori
            $table->foreignId('category_item_id')
                ->constrained('category_items')
                ->onDelete('cascade');

            // Timestamp biasa
            $table->timestamps();

            // Soft Delete + kolom deleted_by (hanya panggil sekali!)
            $table->softDeletes(); // ini otomatis buat kolom deleted_at

            // Foreign key untuk user (harus setelah kolom dibuat)
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
