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
        Schema::create('daftar_paket_rental', function (Blueprint $table) {
    $table->id();
    $table->string('jenis_paket');
    $table->integer('durasi');
    $table->string('ketentuan', 255);
    $table->timestamps();

        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('daftar_paket_rental');
    }
};
