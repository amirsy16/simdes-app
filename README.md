# DigiSurat

Layanan surat warga Kecamatan Alam Barajo: warga mengajukan surat dari HP, lalu permohonannya berjalan lewat RT, RW, lurah, dan camat.

Ini adalah demo portofolio. Semua data dan akun di dalamnya contoh. Rancangan lengkapnya ada di [`docs/spesifikasi-digisurat.md`](docs/spesifikasi-digisurat.md), dan daftar pekerjaannya di [`.scratch/digisurat/issues`](.scratch/digisurat/issues).

## Tumpukan

Laravel 13, PHP 8.4, MySQL 8. Panel petugas memakai Filament 5; halaman warga memakai Blade, Alpine, dan Tailwind 4. Pengujian memakai Pest, gaya kode Pint, dan analisis statis Larastan.

## Menjalankan

Diperlukan PHP 8.4, Composer, Node, dan MySQL 8. Di Laragon semuanya sudah ada.

1. Buat dua basis data kosong di MySQL: `digisurat` untuk aplikasi dan `digisurat_test` untuk pengujian.
2. Kalau pengguna atau kata sandi MySQL Anda bukan `root` tanpa kata sandi, salin `.env.example` menjadi `.env` lalu sesuaikan `DB_*`.
3. Jalankan satu rangkaian perintah berikut dari folder proyek:

   ```bash
   composer setup
   ```

   Perintah itu memasang dependensi, membuat kunci aplikasi, menjalankan migrasi, mengisi data awal, dan membangun aset.

   Sama artinya dengan menjalankannya satu per satu:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   npm install
   npm run build
   ```

4. Di Laragon, tekan **Reload** sekali setelah folder `public` ada, supaya `http://sistemdesa.test` mengarah ke folder itu.

| Halaman | Alamat |
| --- | --- |
| Beranda warga | `http://sistemdesa.test/` |
| Panel petugas | `http://sistemdesa.test/panel` |

Tanpa Laragon, jalankan `php artisan serve` lalu buka `http://localhost:8000`.

Selama mengubah tampilan warga, biarkan `npm run dev` berjalan supaya aset diperbarui otomatis. Panel Filament tidak perlu dibangun.

## Akun contoh

Panel petugas dimasuki dengan nama pengguna dan kata sandi.

| Peran | Nama pengguna | Kata sandi |
| --- | --- | --- |
| Admin kecamatan | `admin-kecamatan` | `password` |
| Staf kecamatan | `staf-kecamatan` | `password` |
| Staf kelurahan | `staf-kelurahan` | `password` |

Mengisi ulang data awal boleh diulang: `php artisan db:seed` hanya menambah akun contoh yang belum ada, tanpa mengubah akun yang sudah ada.

## Pemeriksaan kode

```bash
vendor/bin/pint --test                          # gaya kode, tanpa mengubah berkas
vendor/bin/pint                                 # gaya kode, sekaligus memperbaiki
vendor/bin/phpstan analyse --memory-limit=512M  # analisis statis, termasuk aturan antar modul
php artisan test                                # seluruh uji
```

Batas memori 512M perlu untuk analisis dengan cache hasil yang kosong; dengan bawaan PHP (128M) proses analisisnya bisa kehabisan memori.

Uji memakai basis data MySQL `digisurat_test` dan mengosongkannya setiap kali dijalankan, jadi jangan pakai nama itu untuk data lain.

## Antrean dan penjadwal

Dibuat untuk shared hosting tanpa proses latar. Cukup satu baris cron:

```
* * * * * cd /home/akun/digisurat && php artisan schedule:run >> /dev/null 2>&1
```

Penjadwal di `routes/console.php` menguras antrean basis data setiap menit (`queue:work --stop-when-empty --max-time=50`), lalu berhenti. Tugas terjadwal lain ditambahkan ke berkas yang sama.

## Struktur proyek

```
app/
├── Modules/
│   ├── Wilayah/        Kecamatan, kelurahan, RW, RT, dan penyetujunya
│   ├── Penduduk/       Data kependudukan warga
│   ├── Permohonan/     Permohonan, tahapan, dan jejaknya
│   ├── Surat/          Jenis surat dan penerbitan dokumen
│   ├── Notifikasi/     Pesan keluar dan tautan ajaib
│   └── Pengguna/       Akun panel dan peran
└── Providers/          Rangkaian aplikasi, termasuk panel Filament
lang/id/                Terjemahan pesan bawaan Laravel dalam bahasa Indonesia
phpstan/                Aturan Larastan antar modul beserta berkas contohnya
```

Tiap modul berlapis `Domain`, `Application`, dan `Infrastructure`. Modul hanya boleh memakai kelas publik modul lain; aturan itu dijelaskan di [`docs/adr/0001-antarmuka-publik-antar-modul.md`](docs/adr/0001-antarmuka-publik-antar-modul.md).
