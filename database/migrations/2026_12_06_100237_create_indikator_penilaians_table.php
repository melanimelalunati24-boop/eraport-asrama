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
        Schema::create('indikator_penilaians', function (Blueprint $table) {
    $table->id();
    $table->foreignId('kategori_penilaian_id')->constrained()->cascadeOnDelete();
    $table->integer('urutan');
    $table->string('nama_indikator');
    $table->enum('tipe_keterangan', ['frekuensi', 'kualitas'])->default('kualitas');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indikator_penilaians');
    }
};
