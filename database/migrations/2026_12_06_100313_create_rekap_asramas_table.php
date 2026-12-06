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
       Schema::create('rekap_asramas', function (Blueprint $table) {
    $table->id();
    $table->foreignId('penempatan_kamar_id')->constrained()->cascadeOnDelete();
    $table->integer('sakit')->default(0);
    $table->integer('izin')->default(0);
    $table->integer('tanpa_keterangan')->default(0);
    $table->text('catatan_wali_asrama')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_asramas');
    }
};
