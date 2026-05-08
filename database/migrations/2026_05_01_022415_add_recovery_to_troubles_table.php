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
    Schema::table('troubles', function (Blueprint $table) {
    $table->timestamp('waktu_pulih')->nullable(); // Waktu gangguan selesai
    $table->integer('durasi_menit')->nullable(); // Selisih waktu gangguan dan pulih
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('troubles', function (Blueprint $table) {
            //
        });
    }
};
