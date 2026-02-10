<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MataPelajaran;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $mataPelajaran = [
            ['nama_mapel' => 'Matematika'],
            ['nama_mapel' => 'Bahasa Indonesia'],
            ['nama_mapel' => 'Bahasa Inggris'],
            ['nama_mapel' => 'Ilmu Pengetahuan Alam (IPA)'],
            ['nama_mapel' => 'Ilmu Pengetahuan Sosial (IPS)'],
            ['nama_mapel' => 'Pendidikan Agama Islam'],
            ['nama_mapel' => 'Pendidikan Pancasila dan Kewarganegaraan (PPKn)'],
            ['nama_mapel' => 'Seni Budaya dan Prakarya'],
            ['nama_mapel' => 'Pendidikan Jasmani, Olahraga dan Kesehatan (PJOK)'],
            ['nama_mapel' => 'Informatika'],
        ];

        foreach ($mataPelajaran as $mapel) {
            MataPelajaran::create($mapel);
        }
    }
}