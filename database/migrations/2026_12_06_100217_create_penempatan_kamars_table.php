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
        Schema::create('penempatan_kamars', function (Blueprint $table) {
    $table->id();
    $table->foreignId('santri_id')->constrained()->cascadeOnDelete();
    $table->foreignId('kamar_id')->constrained()->cascadeOnDelete();
    $table->foreignId('tahun_ajaran_id')->constrained()->cascadeOnDelete();
    $table->string('peran_santri')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penempatan_kamars');
    }
};
