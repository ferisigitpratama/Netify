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
    Schema::create('histories', function (Blueprint $table) {
        $table->id();
        $table->string('wilayah')->nullable();
        $table->string('tipe_layanan')->nullable();
        $table->dateTime('waktu_mulai')->nullable();
        $table->dateTime('waktu_selesai')->nullable();
        $table->text('penyebab')->nullable();
        $table->text('kendala_lapangan')->nullable();
        $table->integer('durasi_menit')->nullable();
        $table->timestamps();
        $table->string('status')->default('Open');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('histories');
    }
};
