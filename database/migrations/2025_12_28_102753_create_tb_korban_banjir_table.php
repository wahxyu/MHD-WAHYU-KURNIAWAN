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
        Schema::create('tb_korban_banjir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id')
                  ->constrained('tb_lokasi_banjir')
                  ->onDelete('cascade');

            $table->string('nama_korban');
            $table->string('nik', 20);
            $table->integer('umur');
            $table->enum('jenis_kelamin', ['L','P']);
            $table->text('alamat');
            $table->enum('kondisi', ['Selamat','Luka','Meninggal']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_korban_banjir');
    }
};
