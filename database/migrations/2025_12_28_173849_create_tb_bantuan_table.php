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
        Schema::create('tb_bantuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('korban_id')
                  ->constrained('korban_banjir')
                  ->onDelete('cascade');

            $table->string('jenis_bantuan');
            $table->integer('jumlah');
            $table->date('tanggal_diterima');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_bantuan');
    }
};
