<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mata_pelajaran_kelas')) {
            return;
        }

        Schema::table('mata_pelajaran_kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('mata_pelajaran_kelas', 'tahun_ajaran')) {
                $table->string('tahun_ajaran', 20)->nullable()->after('guru_id');
            }
            if (!Schema::hasColumn('mata_pelajaran_kelas', 'semester')) {
                $table->enum('semester', ['Ganjil', 'Genap'])->nullable()->after('tahun_ajaran');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('mata_pelajaran_kelas')) {
            return;
        }

        Schema::table('mata_pelajaran_kelas', function (Blueprint $table) {
            if (Schema::hasColumn('mata_pelajaran_kelas', 'semester')) {
                $table->dropColumn('semester');
            }
            if (Schema::hasColumn('mata_pelajaran_kelas', 'tahun_ajaran')) {
                $table->dropColumn('tahun_ajaran');
            }
        });
    }
};
