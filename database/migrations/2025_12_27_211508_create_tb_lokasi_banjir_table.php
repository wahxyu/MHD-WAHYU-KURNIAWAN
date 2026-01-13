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
        Schema::create('tb_lokasi_banjir', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->string('desa');
            $table->string('kecamatan');
            $table->date('tanggal_banjir');
            $table->string('ketinggian_air');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_lokasi_banjir');
    }
};
