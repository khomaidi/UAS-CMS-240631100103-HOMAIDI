# Catatan Pengeluaran Mahasiswa

Aplikasi web untuk mencatat pengeluaran harian mahasiswa (tanggal, kategori, keterangan, nominal),
lengkap dengan total pengeluaran dan ringkasan per kategori.

Proyek UAS **Pemrograman CMS**.

| | |
|---|---|
| Nama | HOMAIDI |
| NIM | 240631100103 |
| Kelas | 5C |
| Dosen | Krisna Raditya Pratama, M. Pd. |

**Repositori:** https://github.com/khomaidi/UAS-CMS-240631100103-HOMAIDI/edit/main/README.md

**Halaman Aplikasi:**
<img width="1917" height="1077" alt="Cuplikan layar 2026-12-13 232506" src="https://github.com/user-attachments/assets/bb77d87c-a689-4ba3-9708-357cf86e467f" />


## Teknologi

- **CodeIgniter 3** (3.1.13), pola MVC
- **PHP** 7.4 / 8.0
- **MySQL** (lewat XAMPP / phpMyAdmin)
- **Bootstrap 5.3** (CDN) dan font Newsreader (Google Fonts)

## Fitur

**Pengelolaan data pengeluaran (CRUD)**

- **Create**: form tambah pengeluaran
- **Read**: daftar pengeluaran dari database, diurutkan dari tanggal terbaru, dengan total di bagian bawah tabel
- **Update**: form ubah dengan data lama terisi otomatis
- **Delete**: konfirmasi sebelum data dihapus
- Validasi server: semua kolom wajib diisi, nominal harus angka dan lebih dari 0
- Pesan sukses setelah tambah, ubah, dan hapus (flashdata)

**Halaman beranda**

- Statistik: total pengeluaran, jumlah transaksi, dan rata-rata per transaksi
- Ringkasan pengeluaran per kategori beserta persentasenya
- Lima transaksi terbaru

**Tampilan**

- Gaya editorial majalah: font serif bergaya Times, warna hijau tua dan putih
- Animasi muncul saat halaman di-scroll dan garis kemajuan scroll di bagian atas
- Navbar menandai halaman yang sedang dibuka
- Responsif untuk laptop maupun ponsel

## Struktur Folder (bagian yang dibuat)

```
application/
├── config/
│   ├── autoload.php          # memuat database, session, form_validation, helper url & form
│   ├── config.php            # base_url dan index_page
│   ├── database.php          # koneksi ke db_pengeluaran
│   └── routes.php            # default_controller = home
├── controllers/
│   ├── Home.php              # halaman beranda
│   └── Pengeluaran.php       # index, tambah, ubah, hapus
├── models/
│   └── Pengeluaran_model.php # get_all, get_by_id, insert, update, delete, get_total, get_per_kategori
└── views/
    ├── layout/header.php, footer.php
    ├── home.php
    └── pengeluaran/index.php, form.php
.htaccess                     # URL tanpa index.php
db_pengeluaran.sql            # struktur tabel dan data contoh
system/                       # inti CodeIgniter 3 (tidak diubah)
index.php
```

## Instalasi

1. **Unduh repositori ini** (tombol *Code → Download ZIP*, atau `git clone`), lalu ekstrak.
2. **Pindahkan foldernya** ke `C:\xampp\htdocs\`.
3. **Jalankan Apache dan MySQL** dari XAMPP Control Panel.
4. **Import database**: buka <http://localhost/phpmyadmin>, buat database baru bernama `db_pengeluaran`,
   buka tab **Impor**, pilih file `db_pengeluaran.sql`, lalu klik **Kirim**.
5. **Cek koneksi** di `application/config/database.php` (default XAMPP: user `root`, password kosong).
6. **Sesuaikan `base_url`** di `application/config/config.php` dengan nama foldermu, misalnya
   `http://localhost/pengeluaran/`.
7. **Buka** <http://localhost/pengeluaran/> di browser.

> Bootstrap dan font dimuat dari CDN, jadi komputer perlu terhubung ke internet.
> Jika halaman selain beranda menampilkan 404, pastikan modul `mod_rewrite` Apache aktif
> dan file `.htaccess` berada sejajar dengan `index.php`.

### URL penting

| Halaman | URL |
|---|---|
| Beranda | `http://localhost/pengeluaran/` |
| Daftar pengeluaran | `http://localhost/pengeluaran/pengeluaran` |
| Tambah pengeluaran | `http://localhost/pengeluaran/pengeluaran/tambah` |
| Ubah pengeluaran | `http://localhost/pengeluaran/pengeluaran/ubah/1` |
| Hapus pengeluaran | `http://localhost/pengeluaran/pengeluaran` |

## Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Buka beranda | Statistik, ringkasan kategori, dan transaksi terbaru tampil dari database |
| 2 | Buka halaman Data Pengeluaran | Seluruh data tampil beserta total pengeluaran |
| 3 | Tambah data dengan isian lengkap | Data tersimpan, muncul pesan sukses |
| 4 | Tambah data dengan kolom kosong | Pesan error "wajib diisi" di tiap kolom yang kosong |
| 5 | Isi nominal dengan huruf atau angka 0 | Ditolak dengan pesan validasi |
| 6 | Ubah data | Data lama terisi otomatis, perubahan tersimpan |
| 7 | Hapus data, pilih Batal | Data tetap ada |
| 8 | Hapus data, pilih OK | Data terhapus, muncul pesan sukses |
| 9 | Tambah atau hapus data lalu buka beranda | Angka statistik dan ringkasan kategori ikut berubah |
| 10 | Perkecil lebar jendela browser | Menu menjadi tombol, tabel bisa digeser |

## Sumber & Bantuan

- Framework: CodeIgniter 3 (British Columbia Institute of Technology, lisensi MIT)
- Tampilan: Bootstrap 5.3 (lisensi MIT), font Newsreader (Google Fonts, OFL)
- **Bantuan AI**: panduan pembuatan kode dan tampilan disusun dengan bantuan Claude (Anthropic),
  kemudian dipelajari, diuji, dan disesuaikan oleh penulis. Penulis memahami dan dapat menjelaskan
  alur kode saat demonstrasi.
- Susunan README ini terinspirasi dari contoh README proyek lain. Isinya ditulis sesuai aplikasi ini,
  dan tidak ada kode yang disalin dari proyek tersebut.
- Seluruh data di `db_pengeluaran.sql` adalah data contoh (dummy).
