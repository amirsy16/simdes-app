# 01: Kerangka DigiSurat berjalan

**What to build:** Aplikasi Laravel 13 (PHP 8.4) yang bisa dibuka dan diuji: beranda warga bertuliskan "DigiSurat" dengan tombol "Buat Surat", panel petugas Filament 5 yang dapat dimasuki oleh tiga akun contoh (admin kecamatan, staf kecamatan, staf kelurahan), struktur enam modul berlapis yang siap diisi, serta dasar pengujian. Kecamatan Alam Barajo dengan lima kelurahan sudah terisi sebagai data.

**Blocked by:** None (can start immediately)

**Status:** ready-for-agent

- [x] Satu rangkaian perintah yang terdokumentasi (pasang dependensi, migrasi, isi data awal) menghasilkan aplikasi yang dapat dibuka di Laragon dengan PHP 8.4 dan MySQL.
- [x] Beranda warga menampilkan nama "DigiSurat" dan tombol "Buat Surat", dan tidak memuat aset Filament.
- [x] Panel petugas tersedia di alamat `/panel`; tiga akun contoh (satu per peran) dapat masuk; pengunjung tanpa akun diarahkan ke halaman masuk.
- [x] Enam modul (Wilayah, Penduduk, Permohonan, Surat, Notifikasi, Pengguna) disiapkan dengan lapisan Domain, Application, dan Infrastructure di bawah namespace `App\Modules`.
- [x] Konvensi antar modul (hanya boleh memanggil kelas publik modul lain) ditulis singkat dan diperiksa oleh Larastan.
- [x] Pest menjalankan minimal satu uji HTTP untuk beranda dan satu uji masuk panel untuk tiap peran; Pint dan Larastan lulus tanpa galat.
- [x] Antrean basis data dan penjadwal terkonfigurasi untuk shared hosting, tanpa proses latar yang berjalan terus; zona waktu aplikasi `Asia/Jakarta`.
- [x] Data awal berisi satu kecamatan (Alam Barajo) dan lima kelurahan: Bagan Pete, Beliung, Kenali Besar, Mayang Mangurai, Rawa Sari.
- [x] Berkas yang sudah ada di folder proyek (`AGENTS.md`, `docs/`, `.scratch/`) tetap utuh setelah kerangka dibuat.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Tumpukan, Arsitektur: modular monolith, Modul dan antarmuka publiknya, Penjadwal dan antrean.

## Comments

**2026-12-12 — dikerjakan agen, cabang `01-kerangka-berjalan`** (commit `a5b3d48`, tindak lanjut tinjauan `e56c866`)

Semua kotak terpenuhi dan diperiksa: `composer setup` berjalan sampai selesai, beranda dan panel dibuka penuh lewat `php artisan serve` di peramban (termasuk keluar-masuk tiga akun), 16 uji Pest (57 asersi) hijau, Pint bersih, Larastan 0 galat dengan cache hasil dingin (`--memory-limit=512M`).

Tinjauan kode dua sumbu (standar dan spesifikasi) tidak menemukan pelanggaran keras. Temuan lunak yang ditindaklanjuti: aturan antar modul kini membaca rujukan di PHPDoc dan memeriksa berkas tanpa ruang nama (migrasi) menurut jalurnya di `app/Modules`; pesan validasi panel berbahasa Indonesia (`lang/id`); seeder akun contoh memakai `firstOrCreate` sehingga mengisi ulang tidak menimpa nama dan kata sandi yang sudah diganti; pendaftaran migrasi modul dipindah ke `AppServiceProvider` (dua penyedia per modul dihapus); aset Filament diperiksa tanpa memandang besar kecil huruf; jadwal diuji ketat (satu tugas, tiap menit, argumen lengkap); README dan ADR disesuaikan, termasuk perintah `phpstan` yang kini memakai `--memory-limit=512M` karena analisis cache dingin kehabisan memori dengan bawaan PHP.

Batasan tercatat di ADR-0001: rujukan lewat string dan impor `use function`/`use const` tidak terdeteksi aturan antar modul.

Tersisa untuk pengguna: tekan **Reload** di Laragon agar `http://sistemdesa.test` mengarah ke `public/` — belum terverifikasi dari sisi agen karena Reload adalah aksi GUI; cadangannya `php artisan serve`.
