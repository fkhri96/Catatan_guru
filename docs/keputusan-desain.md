# Keputusan Desain: Catatan Guru

Dokumen ini mencatat alasan satu baris untuk setiap keputusan visual utama sesuai aturan R-31 (`antislop`) dan acuan `DESIGN.md`.

## Design Read & Dial

`Reading this as: aplikasi web sekolah (beranda publik sinematik dengan kamera turun dari sudut atas masuk ke area sekolah [dial ENERGY 2 / RHYTHM 2 / MOTION 3], serta halaman masuk dan panel kerja guru/admin yang tenang [dial ENERGY 1 / RHYTHM 2 / MOTION 1]) untuk SMK Muhammadiyah 4 Boyolali.`

## Keputusan Visual Utama (Satu Baris per Keputusan)

1. **Warna dasar (`#FFFFFF`, `#F6F8FA`, `#1F2328`, `#59636E`):** Fondasi monokromatik terang dari `DESIGN.md` menjaga keterbacaan tabel jadwal, catatan mengajar, dan formulir absensi dalam penggunaan harian.
2. **Warna header dan sidebar (`#0F172A` + `#FFFFFF` / `#CBD5E1`):** Zona navigasi biru-slate gelap memisahkan menu global dari area konten data secara tegas tanpa membutuhkan bayangan tebal.
3. **Satu aksen utama biru (`#0969DA`, hover `#0550AE`, gelap `#1F6FEB`):** Aksen biru dari `DESIGN.md` (atas permintaan pemilik proyek) dipakai pada tombol aksi utama, indikator menu aktif, dan ring fokus agar titik fokus tiap layar langsung terlihat.
4. **Tipografi (`Plus Jakarta Sans` + `Lora` + `ui-monospace`):** `Plus Jakarta Sans` (foundry Indonesia) memberi tampilan antarmuka yang bersih, ramah, dan tajam pada tabel/dashboard; `Lora` dipakai khusus pada judul utama beranda sekolah untuk menghadirkan kesan akademik berwibawa sesuai referensi; `ui-monospace` menjaga angka jam, tanggal, dan NIS tetap rata kolom.
5. **Skala jarak (`4px`–`48px`) & batas lebar (`1280px`):** Kelipatan 4px menciptakan ritme antar panel yang konsisten dan membatasi panjang baris di layar lebar.
6. **Radius sudut (`0px` panel/input/badge, `6px` tombol):** Sudut tajam menegaskan karakter alat kerja administratif yang rapi, sementara radius 6px membedakan elemen tombol yang bisa diklik.
7. **Elevasi minimal:** Panel dan tabel tampil datar dengan garis tepi `1px solid #D1D9E0`, sedangkan bayangan mikro hanya dipasang pada tombol agar halaman tidak terasa mengambang (R-12).
8. **Daftar baris menggantikan kartu seragam:** Catatan harian, jadwal mengajar guru, dan pilih kelas absensi memakai daftar baris (`.cg-list-row`) dan tabel agar mudah dipindai tanpa pengulangan kartu (R-14).
9. **Komposisi beranda sekolah dengan slot foto (`public/img/sekolah/`):** Banner hero penuh dengan lapisan scrim gelap (`rgba(15, 23, 42, 0.76)`) mengikuti referensi sekolah yang diberikan pemilik sambil menjamin kontras teks putih di atas foto tetap lolos WCAG AA (R-25) dan memudahkan penggantian foto tanpa mengedit kode.
10. **Ikon dan avatar:** Ikon FontAwesome hanya dipakai sebagai penanda fungsional navigasi dan kontak tanpa ikon dekoratif AI atau emoji, sementara avatar pengguna memakai inisial nama asli (R-04, R-23).
11. **Koreografi kamera gerbang 2-tahap (`sekolah-1.gif` -> scroll masuk gerbang `sekolah-2.gif`):** Atas permintaan pemilik, hero beranda menampilkan animasi gerbang luar (`sekolah-1.gif`) saat dibuka dan berpindah mulus ke animasi masuk lorong gerbang (`sekolah-2.gif`) saat pengguna menggulir halaman, dilengkapi tombol jeda animasi dan fallback foto statis (`sekolah-1.jpg` / `sekolah-2.jpg`) untuk `prefers-reduced-motion: reduce` (R-19, R-39).
12. **Aksesibilitas fokus & kontras (`DESIGN.md` vs R-25/R-32):** Indikator `:focus-visible` `2px solid #0969DA` (gelap `#60A5FA`) dipertahankan pada seluruh kontrol interaktif dan seluruh pasangan warna biru diverifikasi lolos rasio kontras minimum 4,5:1.
13. **Banner kamera gerbang SMK pada Dashboard Guru, Dashboard Admin, dan Login:** Menggunakan komponen ringkas `<x-smk-camera-banner>` dengan media gerbang sekolah asli (`sekolah-2.gif` di Dashboard Guru, `sekolah-1.gif` di Dashboard Admin dan Login), scrim `#0F172A` berkontras >= 8:1, serta tombol jeda animasi tanpa menggeser tabel kerja utama ke bawah layar.
