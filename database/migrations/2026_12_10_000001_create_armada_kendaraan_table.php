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
        Schema::create('armada_kendaraan', function (Blueprint $table) {
            $table->string('Nomor_Plat', 20)->primary();
            $table->string('Merk', 100);
            $table->unsignedSmallInteger('Tahun_Pembuatan');
            $table->enum('Tipe_Transmisi', ['Automatic', 'Manual']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('armada_kendaraan');
    }
};
