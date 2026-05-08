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
    Schema::create('troubles', function (Blueprint $table) {
        $table->id();
        $table->string('wilayah');
        $table->string('reason');
        $table->string('impact');
        $table->dateTime('waktu');
        $table->string('status');
        // Masukkan kolom rekap di sini agar tidak perlu dua kali migration
        $table->timestamp('waktu_pulih')->nullable();
        $table->integer('durasi_menit')->nullable(); 
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('troubles', function (Blueprint $table) {
        $table->dropColumn(['waktu_pulih', 'durasi_menit']);
    });
    }
};
