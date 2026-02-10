<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_harian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_detail_id'); // Tanpa constraint dulu
            $table->date('tanggal');
            $table->string('materi');
            $table->text('keterangan')->nullable();
            $table->integer('kehadiran_siswa')->nullable();
            $table->text('tugas')->nullable();
            $table->timestamps();
            
            // Tambahkan constraint nanti dengan migration terpisah
            // $table->foreign('jadwal_detail_id')->references('id')->on('jadwal_details')->onDelete('cascade');
            
            $table->index('tanggal');
            $table->unique(['jadwal_detail_id', 'tanggal'], 'unique_jadwal_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_harian');
    }
};