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
        Schema::table('dapurs', function (Blueprint $table) {
            $table->string('nik')->unique();
            $table->string('alamat')->nullable();
            $table->string('foto_ktp', 100)->nullable(); 
            $table->string('foto_dapur', 100)->nullable(); 

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dapurs', function (Blueprint $table) {
            $table->dropColumn(['nik', 'alamat', 'foto_ktp', 'foto_dapur']);
        });
    }
};
