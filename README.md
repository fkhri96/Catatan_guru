<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:0f2027,50:0e7490,100:06b6d4&height=140&section=header&text=Catatan%20Guru&fontSize=42&fontColor=ffffff&fontAlignY=38&desc=Aplikasi%20pencatatan%20kegiatan%20mengajar&descAlignY=60&animation=fadeIn" alt="Catatan Guru" width="100%" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite" />
  <img src="https://img.shields.io/badge/License-MIT-0e7490?style=for-the-badge" alt="MIT License" />
</p>

<p align="center">
  <b>📒 Catatan Guru</b> membantu guru mencatat kegiatan mengajar, data kelas, dan perkembangan siswa<br />
  secara rapi, cepat, dan bisa dibuka kapan saja.
</p>

<p align="center">
  <a href="#-tentang-aplikasi">Tentang</a> •
  <a href="#-fitur">Fitur</a> •
  <a href="#-tampilan">Tampilan</a> •
  <a href="#-instalasi">Instalasi</a> •
  <a href="#-cara-menggunakan">Cara Pakai</a> •
  <a href="#-pemecahan-masalah">Bantuan</a> •
  <a href="#-faq">FAQ</a>
</p>

---

## 📖 Tentang Aplikasi

Banyak guru masih mencatat kegiatan mengajar di buku tulis, kertas lepas, atau file yang tersebar di berbagai folder. Akibatnya catatan mudah hilang dan sulit dicari saat dibutuhkan, misalnya saat menyusun laporan atau rapat dengan orang tua siswa.

**Catatan Guru** hadir untuk mengatasi itu. Semua catatan tersimpan di satu tempat, tertata per kelas dan tanggal, dan bisa ditemukan dalam hitungan detik.

> 🎯 **Tujuan:** membuat administrasi mengajar lebih ringan supaya guru bisa lebih fokus mengajar.

---

## ✨ Fitur

| | Fitur | Keterangan |
|---|-------|------------|
| 🔐 | **Akun Guru** | Login dan daftar. Setiap guru hanya melihat catatannya sendiri. |
| 📊 | **Dashboard** | Ringkasan jumlah kelas, siswa, dan catatan terbaru. |
| 🏫 | **Manajemen Kelas** | Tambah, ubah, dan hapus kelas yang diajar. |
| 👨‍🎓 | **Manajemen Siswa** | Kelola daftar siswa di setiap kelas. |
| 📝 | **Catatan Mengajar** | Catat materi, kegiatan, dan kejadian penting di setiap pertemuan. |
| 🔎 | **Pencarian & Filter** | Cari catatan berdasarkan kata kunci, kelas, atau rentang tanggal. |
| 📱 | **Responsif** | Nyaman dibuka dari laptop maupun HP. |

---

## 🖼️ Tampilan

> Ganti gambar di bawah dengan screenshot aplikasi. Simpan di folder `docs/screenshots/`.

<table>
  <tr>
    <td align="center"><img src="docs/screenshots/login.png" alt="Halaman Login" width="100%" /><br /><sub><b>Halaman Login</b></sub></td>
    <td align="center"><img src="docs/screenshots/dashboard.png" alt="Dashboard" width="100%" /><br /><sub><b>Dashboard</b></sub></td>
  </tr>
  <tr>
    <td align="center"><img src="docs/screenshots/kelas.png" alt="Data Kelas" width="100%" /><br /><sub><b>Data Kelas</b></sub></td>
    <td align="center"><img src="docs/screenshots/catatan.png" alt="Catatan Mengajar" width="100%" /><br /><sub><b>Catatan Mengajar</b></sub></td>
  </tr>
</table>

---

## ⚙️ Kebutuhan Sistem

| Kebutuhan | Versi Minimal | Cek Versi |
|-----------|---------------|-----------|
| PHP | 8.2 | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL / MariaDB | 5.7 / 10.3 | `mysql --version` |
| Node.js | 18 | `node -v` |
| Git | Terbaru | `git --version` |

> 💡 **Pengguna Windows:** paling mudah pakai **[Laragon](https://laragon.org)** atau **[XAMPP](https://www.apachefriends.org)**. Keduanya sudah berisi PHP dan MySQL.

---

## 🚀 Instalasi

<details open>
<summary><b>Langkah 1: Clone repository</b></summary>

```bash
git clone https://github.com/fkhri96/catatan-guru.git
cd catatan-guru
```
</details>

<details open>
<summary><b>Langkah 2: Install dependensi</b></summary>

```bash
composer install
npm install
```
</details>

<details open>
<summary><b>Langkah 3: Siapkan file konfigurasi</b></summary>

```bash
cp .env.example .env
php artisan key:generate
```

Di Windows (CMD), ganti `cp` dengan `copy`.
</details>

<details open>
<summary><b>Langkah 4: Atur database</b></summary>

Buat database baru bernama `catatan_guru` lewat phpMyAdmin atau terminal, lalu sesuaikan file `.env`:

```env
APP_NAME="Catatan Guru"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=catatan_guru
DB_USERNAME=root
DB_PASSWORD=
```
</details>

<details open>
<summary><b>Langkah 5: Buat tabel & data awal</b></summary>

```bash
php artisan migrate --seed
```
</details>

<details open>
<summary><b>Langkah 6: Jalankan aplikasi</b></summary>

Buka **dua terminal**:

```bash
# Terminal 1: build tampilan
npm run dev
```

```bash
# Terminal 2: jalankan server
php artisan serve
```

Lalu buka **http://127.0.0.1:8000** di browser. 🎉
</details>

### 🔑 Akun Demo

Jika seeder berisi akun contoh, gunakan:

| Email | Password |
|-------|----------|
| `guru@example.com` | `password` |

> ⚠️ Ganti atau hapus akun demo sebelum aplikasi dipakai sungguhan.

---

## 🧭 Cara Menggunakan

### 1️⃣ Masuk ke Aplikasi
Buka aplikasi lalu login dengan email dan password. Belum punya akun? Klik **Daftar**, isi nama, email, dan password, lalu simpan.

### 2️⃣ Menambahkan Kelas
1. Buka menu **Kelas** di sidebar.
2. Klik tombol **+ Tambah Kelas**.
3. Isi nama kelas (contoh: `X IPA 1`) dan keterangan bila perlu.
4. Klik **Simpan**.

### 3️⃣ Menambahkan Siswa
1. Buka menu **Kelas**, lalu pilih kelas yang diinginkan.
2. Klik **+ Tambah Siswa**.
3. Isi nama siswa (dan NIS jika ada), lalu **Simpan**.

### 4️⃣ Menulis Catatan Mengajar
1. Buka menu **Catatan**, lalu klik **+ Catatan Baru**.
2. Pilih **kelas** dan **tanggal** pertemuan.
3. Isi **materi** yang diajarkan dan **catatan** kegiatan (misalnya siswa yang aktif, tugas yang diberikan, atau kendala di kelas).
4. Klik **Simpan**.

### 5️⃣ Mencari Catatan
Di halaman **Catatan**:
- Ketik kata kunci di kolom **Cari** untuk mencari isi catatan.
- Gunakan **filter kelas** atau **rentang tanggal** untuk mempersempit hasil.

### 6️⃣ Mengubah & Menghapus Data
Klik ikon ✏️ **Edit** untuk mengubah data, atau 🗑️ **Hapus** untuk menghapusnya. Aplikasi akan meminta konfirmasi sebelum menghapus.

---

## 📁 Struktur Folder Penting

```
catatan-guru/
├── app/
│   ├── Http/Controllers/   # Logika halaman (Kelas, Siswa, Catatan)
│   └── Models/             # Model database
├── database/
│   ├── migrations/         # Struktur tabel
│   └── seeders/            # Data awal & akun demo
├── resources/views/        # Tampilan (Blade)
├── routes/web.php          # Daftar URL aplikasi
└── .env                    # Konfigurasi (database, nama aplikasi)
```

---

## 🩺 Pemecahan Masalah

<details>
<summary><b>❌ "SQLSTATE[HY000] [1049] Unknown database"</b></summary>

Database belum dibuat. Buat dulu database `catatan_guru`, pastikan namanya sama persis dengan `DB_DATABASE` di `.env`, lalu jalankan lagi `php artisan migrate --seed`.
</details>

<details>
<summary><b>❌ "No application encryption key has been specified"</b></summary>

Jalankan:

```bash
php artisan key:generate
```
</details>

<details>
<summary><b>❌ Tampilan berantakan / CSS tidak muncul</b></summary>

Pastikan `npm run dev` sedang berjalan di terminal lain. Untuk versi produksi, jalankan `npm run build`.
</details>

<details>
<summary><b>❌ Perubahan di .env tidak berpengaruh</b></summary>

Bersihkan cache konfigurasi:

```bash
php artisan optimize:clear
```
</details>

---

## ❓ FAQ

**Apakah guru lain bisa melihat catatan saya?**
Tidak. Setiap akun hanya bisa melihat dan mengelola catatannya sendiri.

**Apakah bisa dibuka dari HP?**
Bisa. Tampilan aplikasi menyesuaikan ukuran layar.

**Apakah data aman jika laptop dimatikan?**
Aman. Semua data tersimpan di database MySQL, bukan di browser.

---

## 🗺️ Rencana Pengembangan

- [ ] Absensi siswa per pertemuan
- [ ] Export catatan ke PDF / Excel
- [ ] Catatan perkembangan per siswa
- [ ] Mode gelap

---

## 🤝 Kontribusi

Saran dan masukan sangat diterima!

1. Fork repository ini
2. Buat branch baru: `git checkout -b fitur-baru`
3. Commit perubahan: `git commit -m "Tambah fitur baru"`
4. Push: `git push origin fitur-baru`
5. Buat **Pull Request**

---

## 👤 Pembuat

<table>
  <tr>
    <td align="center">
      <a href="https://github.com/fkhri96">
        <img src="https://github.com/fkhri96.png" width="90" alt="fkhri96" /><br />
        <b>Alhady Fakhri Algayansyah</b>
      </a><br />
      <sub>Laravel &amp; PHP Enthusiast • Web Developer</sub>
    </td>
  </tr>
</table>

---

## 📄 Lisensi

Proyek ini dirilis di bawah lisensi [MIT](https://opensource.org/licenses/MIT). Bebas digunakan dan dikembangkan.

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:0f2027,50:0e7490,100:06b6d4&height=100&section=footer" alt="footer" width="100%" />
</p>
