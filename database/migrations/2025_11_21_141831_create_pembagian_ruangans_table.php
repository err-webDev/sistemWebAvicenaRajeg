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
        Schema::create('pembagian_ruangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_ujian_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ruangan_id')->constrained()->cascadeOnDelete();
            $table->integer('jumlah_siswa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembagian_ruangans');
    }
};
