# Audit Awal: Catatan Guru

Tanggal audit: 2026-12-09
Branch kerja: `perbaikan-fitur-ui`
Mode antislop: `during` (session override)

> Catatan status workspace: Pada branch `perbaikan-fitur-ui` saat ini terdapat perubahan awal yang belum di-commit dari sesi sebelumnya (`DESIGN.md`, `public/css/catatan-design.css`, `public/js/theme-toggle.js`, `welcome.blade.php`, `Auth/login.blade.php`, `layouts/*`, `dashboard/*`, `components/dashboard-card.blade.php`). Audit di bawah mencakup keseluruhan proyek (baik kode asli di `main` maupun seluruh controller, model, migrasi, rute, dan 20+ halaman view admin/guru yang belum disentuh). Tidak ada kode aplikasi yang diubah selama Fase 1 ini.

---

## 1. Pemetaan Proyek

- **Bahasa & Framework:** PHP `^8.2` (terpasang di Laragon: PHP 8.3.37 / 8.4.28), Laravel Framework `^12.0`, Blade Template Engine.
- **Titik Masuk:**
  - HTTP: `public/index.php` -> `bootstrap/app.php` -> `routes/web.php`.
  - Console: `artisan` -> `routes/console.php` dan `app/Console/Commands/CheckJadwalColumns.php`.
- **Cara Menjalankan:**
  - Melalui Laragon (`http://catatan_guru.test`) atau server lokal PHP: `php -S 127.0.0.1:8000 -t public` / `php artisan serve`.
- **Dependensi Utama (`composer.json`):**
  - `laravel/framework` (`^12.0`)
  - `barryvdh/laravel-dompdf` (`^3.1`) untuk ekspor PDF data user
  - `maatwebsite/excel` (`^3.1`) untuk ekspor Excel data user
  - `doctrine/dbal` (`^4.4`)
- **Aset Frontend:**
  - Bootstrap 5.3.0 (CDN), FontAwesome lokal (`public/sbadmin2/vendor/fontawesome-free`), jQuery + DataTables lokal (`public/sbadmin2/vendor`), SweetAlert2 lokal (`public/sweetalrt2`), font Google `Mona Sans`, dan `public/css/catatan-design.css` + `public/js/theme-toggle.js`.
- **Konfigurasi Lingkungan & Database (`.env`):**
  - `APP_ENV=local`, `APP_DEBUG=true`, `APP_LOCALE=en` (belum `id`, menyebabkan nama hari Carbon memakai bahasa Inggris).
  - `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1:3306`, `DB_DATABASE=catatan_guru` (terkoneksi aktif saat audit: 14 tabel, 4 user, 3 kelas, 2 murid, 2 mapel, 2 mapel-kelas, 2 jadwal, 1 catatan harian, 1 absensi).
  - `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=database`.
- **File Arah Proyek:**
  - `DESIGN.md`: ada di root repo (spesifikasi sistem desain datar geometris terinspirasi GitHub).
  - `AGENTS.md`: **tidak ditemukan** di root repo.
- **File Sampah di Root Repo:**
  - Terdapat 16 file kosong/sampah hasil kesalahan perintah shell yang ter-commit di root repo (`,`, `cascadeOnDelete()`, `constrained('mata_pelajaran_kelas')`, `count()`, `foreignId('mata_pelajaran_kelas_id')`, `hasManyThrough(`, `id()`, `implode('`, `map(function`, `nama_kelas`, `origin)`, `origin)php`, `string('hari')`, `time('waktu_mulai')`, `time('waktu_selesai')`, `timestamps()`).

---

## 2. Hasil Menjalankan Aplikasi & Pengujian Rute

Aplikasi berhasil dijalankan dengan PHP 8.3.37 dan terhubung ke database MySQL `catatan_guru`.
Pengujian otomatis seluruh rute dilakukan melalui Laravel HTTP Kernel (`GET`) untuk peran Guest, Admin, dan Guru.

> Catatan browser: Koneksi otomatis Chrome DevTools gagal (`DevToolsActivePort` tidak tersedia karena Chrome remote debugging belum diaktifkan). Pemeriksaan halaman dilakukan melalui eksekusi langsung Laravel HTTP Kernel, query database read-only, pengecekan kontras dengan `contrast-check.py`, dan inspeksi kode Blade/JS/CSS.

**Ringkasan status rute hasil pengujian langsung:**

| Peran | Rute | Status HTTP | Hasil |
|---|---|---|---|
| Guest | `GET /`, `GET /login` | `200` | Normal |
| Admin | `GET /dashboard`, `/pengaturan`, `/user`, `/user/create`, `/user/{id}/edit`, `/user/export/excel`, `/user/export/pdf`, `/user/kelas`, `/user/kelas/create`, `/user/kelas/{id}`, `/user/kelas/{id}/edit`, `/user/murid/create/{kelas_id}`, `/user/murid/{id}/edit`, `/user/jadwal/create`, `/user/jadwal/{id}/edit` | `200` | Halaman terbuka (namun beberapa formulir/filter bermasalah, lihat tabel fungsi) |
| Admin | `GET /user/jadwal` | **`500`** | Crash: `Method Illuminate\Database\Eloquent\Collection::total does not exist` |
| Admin | `GET /user/mapel` | **`500`** | Crash: `Undefined variable $mapel` |
| Admin | `GET /user/mapel/create` | **`500`** | Crash: `Undefined variable $mapel` (view salinan `index`, bukan formulir) |
| Admin | `GET /user/mapel/{id}/edit` | **`500`** | Crash: `Undefined variable $mapel` |
| Guru | `GET /guru/jadwal` | **`500`** | Crash: `View [guru.jadwal] not found` |
| Guru | `GET /guru/akun` | **`500`** | Crash: `Method App\Http\Controllers\GuruController::akun does not exist` |
| Guru | `GET /dashboard` (ketika ada jadwal hari ini) | **`500`** | Crash saat `hari` cocok: `RelationNotFoundException: Call to undefined relationship [mataPelajaran] on model [App\Models\JadwalDetail]` |
| Guru | `GET /guru/dashboard`, `/guru/catatan`, `/guru/catatan/create`, `/guru/catatan/create/{jadwal_id}`, `/guru/catatan/{id}`, `/guru/catatan/{id}/edit`, `/guru/absensi`, `/guru/absensi/{kelas}`, `/pengaturan` | `200` | Halaman terbuka, namun tampilan mapel/kelas rusak (muncul `N/A` dan raw JSON) |

---

## 3. Daftar Fitur yang Ada (dari Kode)

1. **Beranda Publik & Autentikasi:** halaman beranda (`/`), login (`/login`), logout (`POST /logout`), redirect berbasis role (`/home`, `/dashboard`), dan ganti password (`/pengaturan`).
2. **Dashboard Admin:** ringkasan jumlah user/admin/guru/kelas/murid dan daftar kelas.
3. **Kelola User (Admin):** daftar user, tambah, edit, hapus, ekspor Excel (`/user/export/excel`), ekspor PDF (`/user/export/pdf`).
4. **Kelola Kelas & Murid (Admin):** daftar kelas, tambah/edit/hapus kelas, detail kelas beserta daftar murid, tambah/edit/hapus murid per kelas.
5. **Kelola Mata Pelajaran (Admin):** rute CRUD `/user/mapel/*` sudah terdaftar, namun implementasi controller dan view belum selesai/rusak.
6. **Kelola Jadwal Mengajar (Admin):** daftar jadwal dengan filter hari/guru/kelas, detail modal, tambah, edit, hapus jadwal.
7. **Dashboard Guru:** ringkasan kelas/jadwal/absensi/catatan harian, jadwal mengajar hari ini, dan 5 absensi terbaru.
8. **Jadwal Mengajar Guru:** daftar jadwal mingguan dikelompokkan per hari (`/guru/jadwal`).
9. **Catatan Harian Mengajar (Guru):** daftar catatan (paginasi), detail (modal & halaman `/guru/catatan/{id}`), tambah (umum & dari jadwal spesifik), edit, hapus.
10. **Absensi Siswa (Guru):** pilih kelas (`/guru/absensi`), isi absensi harian per murid (`/guru/absensi/{kelas}`), simpan/perbarui (`POST /guru/absensi`).
11. **Detail Akun Guru:** lihat profil akun (`/guru/akun`) dan tautan ke ganti sandi.

---

## 4. Tabel Masalah Fungsi

| No | Fitur | Gejala | Langkah Mereproduksi | Akar Masalah (File & Baris) | Tingkat |
|---|---|---|---|---|---|
| 1 | Kelola Jadwal (Admin) | Halaman daftar jadwal langsung error HTTP 500 saat ada data jadwal. | Login sebagai Admin, buka `/user/jadwal`. | `app/Http/Controllers/JadwalController.php:20-23` memakai `->get()` (Collection), sedangkan `resources/views/admin/jadwal/index.blade.php:302` memanggil `$jadwal->total()` yang hanya ada pada Paginator. | Tinggi |
| 2 | Kelola Mata Pelajaran (Admin) | Seluruh rute `/user/mapel`, `/user/mapel/create`, `/user/mapel/{id}/edit` error HTTP 500, dan simpan/ubah/hapus tidak menulis ke database. | Login sebagai Admin, buka `/user/mapel`, `/user/mapel/create`, atau `/user/mapel/15/edit`. | `app/Http/Controllers/MapelController.php:12-71` masih kerangka kosong (tidak query/simpan ke `MataPelajaran` atau `MataPelajaranKelas`, tidak mengirim `$mapel`). Selain itu `resources/views/admin/mapel/create.blade.php:1-185` adalah salinan `index.blade.php` tanpa formulir, dan `index.blade.php`/`edit.blade.php` membaca kolom `kelas`, `ruangan`, `semester`, `tahun_ajaran` yang tidak ada di tabel `mata_pelajaran`. | Tinggi |
| 3 | Jadwal Mengajar (Guru) | Halaman `/guru/jadwal` error HTTP 500 (`View [guru.jadwal] not found`). | Login sebagai Guru, klik menu `Jadwal Mengajar` (`/guru/jadwal`). | `app/Http/Controllers/GuruController.php:81` memanggil `view('guru.jadwal', ...)`, padahal file view berada di `resources/views/guru/jadwal/index.blade.php` (`guru.jadwal.index`). | Tinggi |
| 4 | Detail Akun (Guru) | Halaman `/guru/akun` error HTTP 500 (`Method GuruController::akun does not exist`). | Login sebagai Guru, klik menu `Detail Akun` (`/guru/akun`). | `routes/web.php:60` mengarahkan `/guru/akun` ke `GuruController@akun` yang tidak ada, sementara `app/Http/Controllers/AkunController.php:9` yang merender `guru.akun.index` tidak dipakai di rute. | Tinggi |
| 5 | Dashboard Guru (`/dashboard`) | Error HTTP 500 (`RelationNotFoundException`) ketika hari ini cocok dengan jadwal di database; jika tidak cocok, jadwal hari ini selalu kosong dan statistik menampilkan data semua guru. | Login sebagai Guru, buka `/dashboard` pada hari yang memiliki jadwal (atau saat `APP_LOCALE=id`). | `app/Http/Controllers/DashboardController.php:50-69` memanggil `JadwalDetail::with('mataPelajaran')` padahal relasi di `app/Models/JadwalDetail.php:58` bernama `mataPelajaranKelas()`, tidak memfilter `guru_id`, dan memakai `Carbon::translatedFormat('l')` dengan `APP_LOCALE=en` (menghasilkan `Wednesday`, bukan `Rabu`). | Tinggi |
| 6 | Edit Jadwal (Admin) | Formulir edit jadwal selalu gagal disimpan dan tidak menampilkan daftar mapel-kelas maupun pilihan guru. | Login sebagai Admin, buka `/user/jadwal/1/edit`, klik Update Jadwal. | `resources/views/admin/jadwal/edit.blade.php:40-112` membaca `$mataPelajaranList` (controller mengirim `$mataPelajaranKelasList`), tidak memiliki input `guru_id`, dan memakai nama field `mapel_id`, `jam_mulai`, `jam_selesai` sedangkan `app/Http/Controllers/JadwalController.php:99-109` memvalidasi `guru_id`, `mata_pelajaran_kelas_id`, `waktu_mulai`, `waktu_selesai`. | Tinggi |
| 7 | Tampilan Mapel & Kelas di Fitur Guru | Nama mata pelajaran tampil `N/A`/`Mata Pelajaran`, nama kelas mencetak raw JSON objek `{"id":1,"nama_kelas":...}`, dan ruangan selalu kosong. | Login sebagai Guru, buka `/guru/catatan`, `/guru/catatan/create`, `/guru/catatan/1`, `/guru/catatan/1/edit`, atau `/guru/dashboard`. | `app/Http/Controllers/catatanController.php:18,40,49,122,141` dan `app/Http/Controllers/GuruController.php:34,69` hanya eager-load `mataPelajaranKelas` (tanpa `.mataPelajaran` dan `.kelas`), dan seluruh view guru (`dashboard/guru.blade.php:54-67`, `guru/catatan/*.blade.php`, `guru/jadwal/index.blade.php:43,57,61`) membaca properti `->nama_mapel`, `->kelas` (objek model), dan `->ruangan` langsung di `MataPelajaranKelas`. | Tinggi |
| 8 | Migrasi Database Duplikat & Drift | Menjalankan `php artisan migrate:fresh` gagal dengan error tabel `mata_pelajaran_kelas` sudah ada; skema migrasi tidak memuat kolom `tahun_ajaran` dan `semester` yang ada di DB aktif. | Jalankan `php artisan migrate` pada database kosong. | `database/migrations/2026_02_10_023719_create_mata_pelajaran_kelas_table.php:13` menduplikasi `database/migrations/2026_02_10_013400_create_mata_pelajaran_kelas_table.php:11` tanpa kolom `tahun_ajaran` dan `semester`. | Tinggi |
| 9 | Otorisasi Rute Guru | Admin dapat membuka rute `/guru/*` secara langsung karena tidak ada middleware role Guru; sebaliknya, rute Admin memakai prefix `/user/...` namun sudah dilindungi `isAdmin`. | Login sebagai Admin lalu akses `/guru/dashboard` atau `/guru/catatan`. | `routes/web.php:38` hanya memakai `middleware('auth')`; middleware `app/Http/Middleware/CheckRole.php` belum didaftarkan di `bootstrap/app.php:17-21`. | Tinggi |
| 10 | Hapus User Tanpa Konfirmasi & Bisa Hapus Diri Sendiri | Klik ikon hapus pada tabel user langsung menghapus permanen tanpa konfirmasi, dan Admin bisa menghapus akunnya sendiri yang sedang login. | Login Admin, buka `/user`, klik tombol hapus pada salah satu baris user. | `resources/views/admin/user/index.blade.php:58-64` tidak memiliki konfirmasi hapus; `app/Http/Controllers/UserController.php:114-120` tidak mencegah penghapusan `Auth::id()`. | Tinggi |
| 11 | Status Absensi `alpa` vs `alpha` & Validasi Absensi | Badge status `alpa` di dashboard guru jatuh ke warna netral karena kode memeriksa `'alpha'`; form absensi bisa disubmit meski kelas tidak punya murid dan tidak memuat ulang data absensi hari ini jika guru membuka ulang form. | Isi absensi murid sebagai `alpa`, lalu lihat Dashboard Guru; atau buka `/guru/absensi/{kelas}` pada kelas kosong lalu klik Simpan. | Migrasi `database/migrations/2026_02_04_080459_create_absensis_table.php:14` dan `resources/views/guru/absensi/form.blade.php:52` memakai `alpa`, sedangkan `resources/views/dashboard/guru.blade.php:108` memeriksa `alpha`. `app/Http/Controllers/AbsensiController.php:24-55` tidak memvalidasi `exists:kelas,id` / `in:hadir,izin,sakit,alpa` dan tidak mengirim data absensi hari ini ke form. | Sedang |
| 12 | Filter Jadwal Admin Tidak Bekerja | Memilih filter Hari, Guru, atau Kelas di `/user/jadwal` dan menekan Filter selalu menampilkan seluruh jadwal tanpa penyaringan. | Buka `/user/jadwal`, pilih salah satu Hari/Guru/Kelas, klik Filter. | `app/Http/Controllers/JadwalController.php:14-31` tidak membaca query parameter `hari`, `guru_id`, `kelas_id`, atau `mapel_id` dari `$request`. | Sedang |
| 13 | Script Form Tambah User Error di Console | Membuka `/user/create` langsung memicu `TypeError` di console sehingga indikator loading dan validasi kecocokan password tidak berjalan. | Buka `/user/create` dan cek console browser. | `resources/views/admin/user/create.blade.php:26` memakai `id="userForm"`, sedangkan line `94` mencari `document.getElementById('user.store')` (hasil `null`). | Sedang |
| 14 | Typo Blade `@enderror>` pada Form Jadwal | Karakter `>` tercetak sebagai teks mentah di bawah setiap input pada form tambah/edit jadwal. | Buka `/user/jadwal/create` atau `/user/jadwal/1/edit`. | `resources/views/admin/jadwal/create.blade.php:72,95,108,121,137,150,172` dan `resources/views/admin/jadwal/edit.blade.php:83,97,111` menulis `@enderror>` alih-alih `@enderror`. | Sedang |
| 15 | Validasi & Pesan Galat Hilang di Form Kelas & Murid | Saat validasi server gagal (misal NIS duplikat), input pengguna terhapus dan pesan error tidak tampil; pesan validasi default berbahasa Inggris. | Buka `/user/murid/create/1`, masukkan NIS yang sudah ada, klik Simpan. | `resources/views/admin/kelas/create.blade.php`, `edit.blade.php`, `resources/views/admin/murid/create.blade.php`, `edit.blade.php` tidak menggunakan `old()` maupun `@error(...)`; `KelasController`, `MuridController`, `JadwalController`, `CatatanController`, `AbsensiController` belum memberi pesan validasi bahasa Indonesia. | Sedang |
| 16 | Model `User::$fillable` & Penamaan File Case-Sensitive | Mass assignment `nama` di `User::create()` akan diabaikan karena `$fillable` berisi `'name'`; nama file `catatanController.php`, `kelas.php`, `murid.php`, `Auth/` tidak konsisten dengan PSR-4/namespace (berisiko crash di server Linux). | Inspeksi `User::create(['nama' => ...])` atau deploy ke Linux case-sensitive. | `app/Models/User.php:21` memakai `'name'`, padahal kolom DB adalah `'nama'`; `app/Http/Controllers/catatanController.php`, `app/Models/kelas.php`, `app/Models/murid.php`, `resources/views/Auth/` tidak sesuai kapitalisasi class/view (`auth.login`, `auth.pengaturan`). | Sedang |
| 17 | Validasi Tanggal & Flash Warning Catatan Harian | Jika guru mencoba menyimpan catatan duplikat pada jadwal & tanggal yang sama, controller mengirim `session('warning')` yang tidak ditampilkan di layout; tanggal masa depan tidak divalidasi di server. | Buat 2 catatan untuk jadwal dan tanggal yang sama, atau kirim tanggal besok via POST. | `app/Http/Controllers/catatanController.php:74,99` tidak memvalidasi `before_or_equal:today`, dan `resources/views/layouts/app.blade.php` + `footer.blade.php` hanya menampilkan flash `success` dan `error`, bukan `warning`. | Sedang |
| 18 | SweetAlert2 Ganda & Konflik `data-bs-toggle` | Halaman pengaturan memuat SweetAlert2 dua kali (lokal + CDN) sehingga popup muncul dobel; tombol hapus di `admin/mapel/index.blade.php` memiliki dua atribut `data-bs-toggle` sekaligus sehingga modal gagal terbuka. | Ubah password di `/pengaturan`; inspeksi `admin/mapel/index.blade.php:95-97`. | `resources/views/Auth/pengaturan.blade.php:75-96` mengulang SweetAlert2 yang sudah ada di `layouts/footer.blade.php`; `resources/views/admin/mapel/index.blade.php:95-97` menulis `data-bs-toggle="modal"` dan `data-bs-toggle="tooltip"` pada elemen yang sama. | Sedang |
| 19 | Pengalihan Setelah Ubah Password & `/home` | `PengaturanController` selalu redirect ke `route('dashboard')`, dan `UserController::index()` memiliki baris dead code `return view('admin.user.index', $data);` serta mismatch huruf `exportpdf` vs `exportPdf`. | Inspeksi `PengaturanController.php:46`, `UserController.php:24,128`, `routes/web.php:83`. | Kode tidak bersih dan berpotensi tidak konsisten pada lingkungan sensitif huruf besar/kecil. | Rendah |
| 20 | Waktu Catatan di Modal Detail Hilang Tanda Pemisah | Di modal detail catatan harian, jam mulai dan jam selesai tampil menempel tanpa pemisah (mis. `07:00 08:30`). | Buka `/guru/catatan`, klik tombol detail mata pada baris catatan. | `resources/views/guru/catatan/index.blade.php:120-123` mencetak dua `date('H:i', ...)` tanpa pemisah, dan modal ditempatkan langsung di dalam `<tbody>` (HTML tidak valid). | Rendah |

---

## 5. Tombol/Tautan Mati & Menu Menuju Halaman Bermasalah

- **Menu `Mata Pelajaran` (Admin -> `/user/mapel`):** mengarah ke halaman yang crash HTTP 500 (`MapelController` kosong).
- **Menu `Data Jadwal` (Admin -> `/user/jadwal`):** crash HTTP 500 saat ada data (`$jadwal->total()`).
- **Tombol `Tambah Mata Pelajaran` (`/user/mapel/create`) & `Edit` (`/user/mapel/{id}/edit`):** crash HTTP 500.
- **Tombol `Filter` di `/user/jadwal`:** tidak melakukan penyaringan apa pun (parameter diabaikan controller).
- **Menu `Jadwal Mengajar` (Guru -> `/guru/jadwal`):** crash HTTP 500 (`View [guru.jadwal] not found`).
- **Menu `Detail Akun` (Guru -> `/guru/akun`):** crash HTTP 500 (`GuruController::akun` tidak ada).
- **Tombol `Lihat Detail` (ikon mata) di `/guru/catatan`:** modal berada di dalam `<tbody>`, sementara halaman detail terdedikasi `route('guru.catatan.show', $item->id)` tidak pernah ditautkan dari tabel.
- **Tombol `Simpan` di `/user/create`:** script loading mati karena `getElementById('user.store')` bernilai `null`.
- *(Catatan: Link mati `href="#"` di dropdown user dan modal `#logoutModal` ke `login.html` yang sebelumnya ada di `main` sudah ditemukan di `layouts/app.blade.php`.)*

---

## 6. Halaman yang Belum Punya State Kosong, Memuat, dan Gagal (R-27)

| Halaman | State Kosong | State Memuat (Submit/Load) | State Gagal / Validasi |
|---|---|---|---|
| `admin/user/index.blade.php` | Belum ada (hanya tabel DataTables kosong) | Tidak ada | Hanya flash global |
| `admin/kelas/index.blade.php` | Ada teks polos tanpa tombol aksi lanjutan | Tidak ada | Hanya flash global |
| `admin/kelas/show.blade.php` | Ada teks polos tanpa tombol `Tambah Murid` | Tidak ada | Hanya flash global |
| `admin/kelas/create.blade.php` & `edit.blade.php` | Tidak relevan (form) | Belum ada disable/status saat submit | **Belum ada `@error` / ringkasan galat** |
| `admin/murid/create.blade.php` & `edit.blade.php` | Tidak relevan (form) | Belum ada disable/status saat submit | **Belum ada `@error` / ringkasan galat** |
| `admin/user/create.blade.php` & `edit.blade.php` | Tidak relevan (form) | Rusak di `create`, belum ada di `edit` | Ada `@error`, namun `create` error JS |
| `admin/jadwal/index.blade.php` | Ada empty state, belum membedakan "belum ada data" vs "hasil filter kosong" | Belum ada | Hanya flash |
| `admin/mapel/*` | Crash 500 sebelum tampil | Belum ada | Crash 500 |
| `guru/absensi/kelas.blade.php` | **Tidak ada empty state sama sekali** | Tidak ada | Hanya flash |
| `guru/absensi/form.blade.php` | Ada teks kosong di tabel, tetapi tombol Simpan tetap aktif | Belum ada | Tidak menampilkan `@error` |
| `guru/catatan/index.blade.php` | Ada empty state | Belum ada | Tidak menampilkan `session('warning')` |
| `guru/catatan/create.blade.php` & `edit.blade.php` | Tidak relevan (form) | Belum ada | Ada `@error`, namun memakai `alert()` browser |
| `guru/jadwal/index.blade.php` | Ada empty state (namun rute crash 500) | Tidak ada | Tidak ada |

---

## 7. Masalah Layar HP (360px), Keyboard, dan Kontras Warna (R-03, R-25, R-32, R-39)

- **Layar HP (R-03):**
  - `admin/user/index.blade.php:28` memaksa `min-width: 700px` dan `white-space: nowrap`, plus mengecilkan `.btn-sm` menjadi `font-size: 10px; padding: 4px 6px` (jauh di bawah target sentuh 44px).
  - `admin/jadwal/index.blade.php`, `admin/kelas/index.blade.php`, `guru/catatan/index.blade.php`, `guru/absensi/form.blade.php` memiliki tombol aksi ikon-only yang terlalu kecil (`~28px`) dan rapat di layar 360px.
  - `admin/jadwal/create.blade.php`, `admin/mapel/edit.blade.php`, `guru/catatan/create.blade.php` memakai pola card/table Bootstrap bertumpuk dengan padding `container-fluid py-4` ganda di dalam `.cg-content`.
- **Keyboard & Semantik (R-32, R-39):**
  - Banyak tombol ikon-only (`Edit`, `Hapus`, `Detail`, `toggle-password` di `Auth/pengaturan.blade.php`) tidak memiliki `aria-label`, dan ikon FontAwesome di dalam view anak belum diberi `aria-hidden="true"`.
  - Banyak form (`admin/kelas/*`, `admin/murid/*`, `admin/jadwal/*`, `admin/user/create.blade.php`, `guru/catatan/*`) menggunakan `<label>` tanpa atribut `for="..."` yang terhubung ke `id` input.
  - `admin/user/create.blade.php:113` menimpa `:focus` dengan warna biru `#4a90e2 !important` di luar token `DESIGN.md`.
  - Konfirmasi hapus di `admin/kelas/index.blade.php:79` dan `admin/kelas/show.blade.php:76` masih memakai `onclick="return confirm(...)"` generik tanpa menyebut nama kelas/murid yang akan dihapus, dan `guru/catatan/create.blade.php` serta `admin/jadwal/create.blade.php` memakai `alert()` browser untuk validasi.
- **Kontras Warna (R-25):**
  - Verifikasi `contrast-check.py` pada token `DESIGN.md`:
    - `#FFFFFF` di `#1F883D` = `4.52:1` (PASS), `#1F2328` di `#FFFFFF` = `15.80:1` (PASS), `#59636E` di `#FFFFFF` = `6.11:1` (PASS), `#59636E` di `#F6F8FA` = `5.74:1` (PASS), `#0969DA` di `#FFFFFF` = `5.19:1` (PASS), `#FFFFFF` di `#191F1B` = `16.76:1` (PASS), `#A4AEA6` di `#191F1B` = `7.33:1` (PASS).
    - **PERHATIAN:** `#A4AEA6` (`neutral-1`) di atas `#FFFFFF` = **`2.29:1` (FAIL R-25)** sehingga hanya aman di permukaan gelap `#191F1B`.
    - Di beberapa view lama (`admin/jadwal/index.blade.php:85`, `guru/catatan/index.blade.php:30`), header tabel memakai kelas `opacity-7` + `text-secondary` yang menurunkan kontras teks.

---

## 8. Selisih Tampilan dengan `DESIGN.md` & Pola Slop (`antislop`)

### Konflik / Catatan terhadap `DESIGN.md` (R-37 & Boundary Check)
1. **Focus outline di frontmatter `DESIGN.md` vs R-32:** Bagian YAML `states` di `DESIGN.md` mencantumkan `input-focus: outline: none` dan `other-focus-visible: outline: rgba(0, 0, 0, 0) solid 1px`, yang bertabrakan dengan **R-32** (melarang penghapusan fokus tanpa indikator pengganti). Namun Bagian 4 & Bagian 7 `DESIGN.md` sendiri mensyaratkan `outline: 2px solid #1F883D`. Kita perlu tetap memakai indikator fokus `2px solid #1F883D` agar lolos R-32.
2. **Warna `neutral-1` (`#A4AEA6`) vs R-25:** Di `DESIGN.md` disebut untuk label tersier, namun gagal kontras `2.29:1` di latar putih. Perlu dibatasi hanya di latar gelap `#191F1B` (`7.33:1`), sedangkan teks sekunder di latar terang memakai `#59636E` (`6.11:1`).
3. **Tombol Tema Terang/Gelap vs Instruksi Fase 3:** Branch asli `main` sebelumnya belum memiliki tombol tema; namun perubahan belum ter-commit pada sesi sebelumnya sempat menambahkan tombol tema terang/gelap (`public/js/theme-toggle.js`). Instruksi Fase 3 menyatakan: *"Tema terang sebagai default. Jika aplikasi sudah punya tombol tema, kedua mode harus berfungsi penuh (R-34). Jika belum ada, jangan menambahkannya."* Perlu konfirmasi apakah tombol tema ini dipertahankan atau dihapus agar murni tema terang.

### Pola Slop & Selisih Visual pada View Anak (Admin & Guru)
- **Gradien dekoratif (R-01):** `bg-gradient-primary`, `bg-gradient-info`, `bg-gradient-success`, `bg-gradient-danger`, `bg-gradient-secondary` masih tersebar di `admin/jadwal/index.blade.php`, `admin/mapel/index.blade.php`, `guru/catatan/index.blade.php`, `guru/jadwal/index.blade.php`.
- **Radius & bayangan tidak konsisten (R-11, R-12):** `rounded-3`, `rounded-xl`, `shadow-lg`, `shadow-sm` dipakai di kartu dan input (`admin/user/edit.blade.php`, `admin/kelas/index.blade.php`, `guru/akun/index.blade.php`), bertentangan dengan `DESIGN.md` (`0px` untuk kartu/input, `6px` untuk tombol).
- **Tipografi & uppercase (R-06):** `DETAIL AKUN` huruf kapital semua di `guru/akun/index.blade.php:10`, serta `text-uppercase text-xxs opacity-7` di header tabel jadwal/mapel/catatan.
- **Tata letak kartu seragam (R-14):** `guru/absensi/kelas.blade.php` dan `guru/jadwal/index.blade.php` memakai grid kartu seragam, padahal daftar kelas/jadwal/catatan lebih cepat dipindai sebagai baris terstruktur.
- **Komentar kode AI-slop (`antislop-code`):** Komentar berdekorasi `// =================`, emoji `<!-- ✅ SweetAlert2 CDN -->` di `Auth/pengaturan.blade.php:74`, serta komentar narasi `// PERBAIKAN:`, `// GANTI:`, `// TAMBAHKAN INI` di banyak controller dan view.
- **Teks non-Indonesia & label generik:** Beberapa label memakai `N/A`, `Update`, `Reset`, `Role`, `Email` tidak konsisten dengan standar antarmuka berbahasa Indonesia.

---

## 9. Pertanyaan untuk Pemilik Proyek (Maksimal 5)

1. **Struktur Mata Pelajaran & Kelas:** Di database aktif terdapat dua tabel terpisah: `mata_pelajaran` (`nama_mapel`, `kode_mapel`, `deskripsi`) dan `mata_pelajaran_kelas` (`mata_pelajaran_id`, `kelas_id`, `guru_id`, `tahun_ajaran`, `semester`), sedangkan view `admin/mapel/*` saat ini mengasumsikan satu tabel dengan kolom `ruangan`. Apakah menu **Mata Pelajaran** sebaiknya mengelola master `mata_pelajaran` + penugasan ke kelas (`mata_pelajaran_kelas` tanpa kolom `ruangan`), atau memang perlu menambah kolom `ruangan` lewat migrasi baru?
2. **Tombol Tema Terang/Gelap:** Karena branch `main` aslinya belum memiliki tombol ganti tema, tetapi perubahan sementara di workspace sempat menambahkannya (mengikuti `themes.dark` di `DESIGN.md`), apakah tombol tema terang/gelap mau **dipertahankan** (kedua mode diuji penuh) atau **dihapus** sehingga aplikasi murni tema terang saja?
3. **Konflik `DESIGN.md` vs `antislop` (R-32 & R-25):** Boleh saya tetap mempertahankan indikator `:focus-visible` (`2px solid #1F883D`, mengabaikan `outline: none` di YAML `states` `DESIGN.md`) dan membatasi `#A4AEA6` hanya di latar gelap `#191F1B` agar seluruh komponen lolos WCAG AA dan aksesibilitas keyboard?
4. **File Sampah di Root Repo:** Apakah 16 file sampah hasil salah ketik shell di root repo (seperti `cascadeOnDelete()`, `timestamps()`, `origin)php`, dll.) boleh dihapus dalam commit pembersihan terpisah di branch `perbaikan-fitur-ui`?
5. **Pengalihan Dashboard Guru:** Saat ini ada dua rute dashboard guru (`/dashboard` lewat `DashboardController` dan `/guru/dashboard` lewat `GuruController`) dengan logika berbeda. Apakah `/dashboard` untuk peran Guru sebaiknya langsung diarahkan ke logika yang sama dengan `/guru/dashboard` (hanya menampilkan data milik guru yang sedang login)?


---

## 10. Status Perbaikan (Fase 2 & Fase 3)

Seluruh 20 masalah fungsi dari Bagian 4 sudah diperbaiki pada branch `perbaikan-fitur-ui`:

- [x] **#1 Kelola Jadwal (`Collection::total`):** `JadwalController::index()` diubah memakai `paginate(15)->withQueryString()`.
- [x] **#2 Kelola Mata Pelajaran (`Undefined variable $mapel` & form kosong):** `MapelController` diimplementasikan penuh (CRUD `MataPelajaran` + penugasan `MataPelajaranKelas`) beserta view `index`, `create`, `edit` yang sesuai skema DB.
- [x] **#3 Jadwal Mengajar Guru (`View [guru.jadwal] not found`):** `GuruController::jadwal()` diperbaiki menjadi `view('guru.jadwal.index', ...)`.
- [x] **#4 Detail Akun Guru (`GuruController::akun` tidak ada):** `routes/web.php` dihubungkan ke `AkunController::index` dengan `menuAktif => 'akun'`.
- [x] **#5 Dashboard Guru (`RelationNotFoundException` & tidak terfilter guru):** `DashboardController` mendelegasikan peran Guru ke `GuruController::index()` dengan eager-loading `mataPelajaranKelas.mataPelajaran` + `mataPelajaranKelas.kelas`, filter `guru_id`, dan hari bahasa Indonesia.
- [x] **#6 Edit Jadwal Admin gagal simpan:** `admin/jadwal/edit.blade.php` diselaraskan penuh dengan `JadwalController::edit()` & `update()`.
- [x] **#7 Tampilan Mapel & Kelas di fitur Guru (`N/A` & JSON mentah):** Seluruh controller & view Guru diperbaiki memuat dan menampilkan `->mataPelajaran->nama_mapel` dan `->kelas->nama_kelas`.
- [x] **#8 Migrasi duplikat `mata_pelajaran_kelas`:** `2026_02_10_023719_create_mata_pelajaran_kelas_table.php` diubah agar aman menambahkan kolom `tahun_ajaran`/`semester` hanya jika belum ada.
- [x] **#9 Otorisasi rute Guru:** Middleware `checkRole:Guru` didaftarkan di `bootstrap/app.php` dan diterapkan pada grup `/guru/*`.
- [x] **#10 Hapus User tanpa konfirmasi & hapus diri sendiri:** Modal konfirmasi spesifik nama user ditambahkan di `admin/user/index.blade.php` dan `UserController::destroy()` menolak penghapusan akun yang sedang login.
- [x] **#11 Status Absensi `alpa` vs `alpha` & validasi absensi:** Badge dashboard diperbaiki ke `alpa`, validasi `AbsensiController::store()` diperketat, form memuat absensi hari ini yang sudah tersimpan, dan empty state ditambahkan di `guru/absensi/kelas.blade.php` & `form.blade.php`.
- [x] **#12 Filter Jadwal Admin:** `JadwalController::index()` memproses filter `hari`, `guru_id`, `kelas_id`, dan `mapel_id`.
- [x] **#13 Script `user.store` error di `/user/create`:** Diperbaiki menjadi `getElementById('userForm')`.
- [x] **#14 Typo `@enderror>` di form jadwal:** Dihapus pada `admin/jadwal/create.blade.php` dan `edit.blade.php`.
- [x] **#15 Validasi & pesan galat Kelas & Murid:** Ditambahkan `old()`, `@error`, ringkasan galat, dan pesan validasi bahasa Indonesia di `KelasController`, `MuridController`, serta semua view terkait.
- [x] **#16 `User::$fillable`:** Diperbaiki dari `'name'` menjadi `'nama'`.
- [x] **#17 Validasi tanggal & flash `warning` catatan:** Ditambahkan `before_or_equal:today` di `CatatanController::store()` dan alert `session('warning')` di `layouts/app.blade.php`.
- [x] **#18 SweetAlert2 ganda & duplikat `data-bs-toggle`:** CDN ganda di `Auth/pengaturan.blade.php` dan atribut duplikat di `admin/mapel/index.blade.php` dihapus.
- [x] **#19 Dead code & huruf metode `exportPdf`:** Dibersihkan di `UserController.php` dan `routes/web.php`.
- [x] **#20 Pemisah waktu & posisi modal di catatan harian:** Diperbaiki dengan memindahkan modal keluar `<table>` dan menautkan langsung ke halaman detail `guru.catatan.show`.
