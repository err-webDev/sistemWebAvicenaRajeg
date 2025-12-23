<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_mata_pelajaran', function (Blueprint $table) {
            $table->id();
            
            // Kunci Asing ke Guru
            $table->foreignId('guru_id')->constrained('gurus')->onDelete('cascade');
            
            // Kunci Asing ke Mata Pelajaran
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->onDelete('cascade');
            
            $table->timestamps();

            // Mencegah duplikasi (Satu guru tidak boleh punya mapel yang sama 2 kali)
            $table->unique(['guru_id', 'mata_pelajaran_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_mata_pelajaran');
    }
};