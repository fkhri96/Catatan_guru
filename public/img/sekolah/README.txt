Panduan Ganti Foto / GIF Sekolah - Catatan Guru
===============================================

Taruh file foto atau GIF di folder ini (`public/img/sekolah/`) dengan nama berikut.
Aplikasi akan mendeteksi format .gif, .webp, .jpg, .jpeg, atau .png secara otomatis tanpa perlu mengubah kode:

1. Video Hero Beranda (gerakan video dikendalikan scroll pengguna):
   - hero-gerbang.mp4               (layar lebar, 1280 x 720)
   - hero-gerbang-mobile.mp4        (HP tegak, potongan tengah 608 x 720)
   - hero-gerbang-poster.jpg        (frame pertama, tampil sebelum video siap)
   - hero-gerbang-poster-mobile.jpg (frame pertama versi HP)

   Sumber aslinya "SMK Muhammadiyah 04 Boyolali - drone masuk gerbang.mp4".
   Video baru perlu di-encode ulang dengan keyframe rapat (tiap 4 frame), kalau tidak
   scroll akan tersendat. Rekaman sekarang memudar ke hitam mulai detik 7,5, jadi hanya
   180 frame pertama yang dipakai (-frames:v 180). Contoh dengan ffmpeg:

   ffmpeg -i asli.mp4 -an -frames:v 180 -c:v libx264 -crf 23 -g 4 -bf 0 -pix_fmt yuv420p -movflags +faststart hero-gerbang.mp4
   ffmpeg -i asli.mp4 -an -frames:v 180 -vf "crop=608:720:296:0" -c:v libx264 -crf 24 -g 4 -bf 0 -pix_fmt yuv420p -movflags +faststart hero-gerbang-mobile.mp4
   ffmpeg -i hero-gerbang.mp4 -frames:v 1 -q:v 3 hero-gerbang-poster.jpg
   ffmpeg -i hero-gerbang-mobile.mp4 -frames:v 1 -q:v 3 hero-gerbang-poster-mobile.jpg

   Kalau ffmpeg tidak punya libx264, ganti "-c:v libx264 -crf 23" dengan
   "-c:v h264_qsv -global_quality 24" dan yuv420p dengan nv12 (prosesor Intel).

2. Foto Bagian Tentang Sekolah:
   public/img/sekolah/tentang-sekolah.webp   (sekarang: foto Kunjungan Industri, Februari 2025)
   (Rekomendasi rasio 3:2 atau 4:3, minimal 900 x 600 px.
   Selama file ini belum ada, halaman memakai lorong-sekolah.jpg dari rekaman drone.
   Teks di samping foto menyebut kunjungan industri, jadi ganti juga teksnya di
   resources/views/welcome.blade.php bagian id="tentang" kalau fotonya diganti)

3. Logo Sekolah (opsional, menggantikan logo bawaan):
   public/img/sekolah/logo-sekolah.png
   (Rekomendasi persegi transparan, misal 256 x 256 px)

Jika file belum tersedia, halaman otomatis memakai tampilan cadangan bawaan.
