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
        Schema::create('nilai_imtihans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('penempatan_kamar_id')->constrained()->cascadeOnDelete();
    $table->string('materi');
    $table->integer('kkm')->default(75);
    $table->integer('nilai')->default(0);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_imtihans');
    }
};
