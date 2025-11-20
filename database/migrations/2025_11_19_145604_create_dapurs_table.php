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
        Schema::create('dapurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');

            $table->string('nomor_register')->unique();
            $table->string('lokasi')->nullable();
            $table->string('kepala_dapur')->nullable();
            $table->string('foto', 100)->nullable(); // cukup 100 karakter untuk nama file
            $table->timestamps();

            $table->index('nomor_register');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dapurs');
    }
};
