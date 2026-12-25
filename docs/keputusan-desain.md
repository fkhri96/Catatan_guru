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
11. **Hero video scroll-scrubbing (`hero-gerbang.mp4`):** Atas permintaan pemilik, hero beranda memakai rekaman drone gerbang sekolah yang posisinya dikendalikan scroll (kontainer sticky `320vh`, `280vh` di HP) dalam tiga babak: teks pembuka, papan nama sekolah tampil penuh tanpa teks, lalu sambutan dan tombol masuk di ujung lorong; saat `prefers-reduced-motion: reduce`, hemat data, atau video gagal dimuat, hero menjadi foto poster statis dan video tidak diunduh (R-19, R-39, R-40).
    - **Encode ulang keyframe tiap 4 frame:** rekaman asli hanya punya 1 keyframe sehingga scroll mundur tersendat; fade hitam di akhir dipotong agar babak terakhir tetap terang.
    - **Bingkai awal digeser ke kanan (layar >= 1024px):** logo dan papan nama tidak tertutup judul, lalu kembali ke tengah saat kamera maju.
    - **Lapisan gelap mengikuti tepi kolom teks:** fasad sekolah berwarna terang, jadi gelapnya dijamin sampai ujung teks dan hilang setelah teks pudar (R-25).
    - **Tanpa petunjuk gulir, bingkai, dan garis progres:** dihapus atas permintaan pemilik agar rekaman sekolah tampil bersih.
12. **Aksesibilitas fokus & kontras (`DESIGN.md` vs R-25/R-32):** Indikator `:focus-visible` `2px solid #0969DA` (gelap `#60A5FA`) dipertahankan pada seluruh kontrol interaktif dan seluruh pasangan warna biru diverifikasi lolos rasio kontras minimum 4,5:1.
