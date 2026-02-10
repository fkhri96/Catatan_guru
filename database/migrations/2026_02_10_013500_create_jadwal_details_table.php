<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('jadwal_details')) {
            Schema::create('jadwal_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('guru_id')->constrained('users');
                $table->foreignId('mata_pelajaran_kelas_id')->constrained()->onDelete('cascade');
                $table->string('hari');
                $table->time('waktu_mulai');
                $table->time('waktu_selesai');
                $table->integer('jam_ke_mulai')->nullable();
                $table->integer('jam_ke_selesai')->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->text('keterangan')->nullable();
                $table->timestamps();
                
                $table->index(['guru_id', 'hari']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('jadwal_details');
    }
};