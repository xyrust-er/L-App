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
        Schema::create('pembayarans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tagihan_id')->constrained('tagihans')->onDelete('cascade');
        $table->foreignId('admin_id')->constrained('users')->onDelete('cascade'); // Admin yg konfirmasi
        $table->dateTime('tanggal_pembayaran');
        $table->bigInteger('biaya_admin')->default(2500);
        $table->bigInteger('total_akhir');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
