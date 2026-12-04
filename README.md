<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
</p>

<h1 align="center">📒 Catatan Guru</h1>

<p align="center">
  Aplikasi web untuk membantu guru mencatat kegiatan mengajar, kehadiran, dan perkembangan siswa di satu tempat.
</p>

---

## 📖 Tentang Aplikasi

**Catatan Guru** adalah aplikasi berbasis web yang dibangun dengan **Laravel**. Aplikasi ini dibuat agar guru tidak perlu lagi mencatat di buku atau file yang tersebar. Semua catatan tersimpan rapi, mudah dicari, dan bisa dibuka kapan saja.

### ✨ Fitur Utama

- 🔐 **Login guru**: setiap guru punya akun sendiri, jadi catatannya tidak tercampur.
- 🏫 **Data kelas**: tambah, ubah, dan hapus kelas yang diajar.
- 👨‍🎓 **Data siswa**: kelola daftar siswa di setiap kelas.
- 📝 **Catatan mengajar**: tulis materi, kegiatan, dan hal penting di setiap pertemuan.
- 🔎 **Pencarian & filter**: cari catatan berdasarkan kelas, tanggal, atau kata kunci.

---

## ⚙️ Kebutuhan Sistem

Sebelum menginstal, pastikan komputer sudah terpasang:

| Kebutuhan | Versi |
|-----------|-------|
| PHP | 8.2 atau lebih baru |
| Composer | Terbaru |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Node.js & npm | 18 atau lebih baru |

> 💡 Untuk pengguna Windows, cara paling mudah adalah memakai **XAMPP** atau **Laragon**.

---

## 🚀 Cara Instalasi

**1. Clone repository**

```bash
git clone https://github.com/fkhri96/catatan-guru.git
cd catatan-guru
```

**2. Install dependensi**

```bash
composer install
npm install
```

**3. Salin file konfigurasi**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Atur database**

Buat database baru (misalnya `catatan_guru`), lalu sesuaikan bagian ini di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=catatan_guru
DB_USERNAME=root
DB_PASSWORD=
```

**5. Buat tabel dan data awal**

```bash
php artisan migrate --seed
```

**6. Jalankan aplikasi**

```bash
npm run dev
php artisan serve
```

Buka browser dan akses **http://127.0.0.1:8000**

---

## 🧭 Cara Menggunakan

1. **Masuk / daftar**: buka aplikasi, lalu login dengan akun guru. Kalau belum punya akun, pilih **Daftar**.
2. **Tambah kelas**: buka menu **Kelas**, klik **Tambah Kelas**, isi nama kelas, lalu simpan.
3. **Tambah siswa**: masuk ke salah satu kelas, buka **Siswa**, lalu tambahkan siswa satu per satu.
4. **Tulis catatan**: buka menu **Catatan**, klik **Catatan Baru**, pilih kelas dan tanggal, isi materi atau kegiatan, lalu simpan.
5. **Lihat & cari catatan**: semua catatan tampil di halaman **Catatan**. Gunakan kolom pencarian atau filter kelas/tanggal untuk menemukannya dengan cepat.
6. **Ubah atau hapus**: klik catatan yang ingin diubah, lalu pilih **Edit** atau **Hapus**.

---

## 🛠️ Teknologi yang Digunakan

- **Laravel**: framework backend
- **Blade**: template tampilan
- **MySQL**: database
- **Vite**: build aset frontend

---

## 👤 Pembuat

**Alhady Fakhri Algayansyah**

[![GitHub](https://img.shields.io/badge/GitHub-fkhri96-111827?style=flat&logo=github)](https://github.com/fkhri96)

---

## 📄 Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
