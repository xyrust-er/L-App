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
        Schema::create('dayas', function (Blueprint $table) {
            $table->id();
            $table->string('daya'); // Contoh: 900 VA, 1300 VA
            $table->bigInteger('tarif_per_kwh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dayas');
    }
};
