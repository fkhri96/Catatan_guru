<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
    {
    Schema::table('absensis', function (Blueprint $table) {
        $table->foreignId('murid_id')
              ->after('kelas_id')
              ->constrained('murid') 
              ->onDelete('cascade');
    });
    }



    public function down()
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropForeign(['murid_id']);
            $table->dropColumn('murid_id');
        });
    }

};
