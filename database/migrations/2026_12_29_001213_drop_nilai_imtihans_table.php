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
        Schema::dropIfExists('nilai_imtihans');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('nilai_imtihans', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};
