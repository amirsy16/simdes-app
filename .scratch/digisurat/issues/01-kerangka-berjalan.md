# 01: Kerangka DigiSurat berjalan

**What to build:** Aplikasi Laravel 13 (PHP 8.4) yang bisa dibuka dan diuji: beranda warga bertuliskan "DigiSurat" dengan tombol "Buat Surat", panel petugas Filament 5 yang dapat dimasuki oleh tiga akun contoh (admin kecamatan, staf kecamatan, staf kelurahan), struktur enam modul berlapis yang siap diisi, serta dasar pengujian. Kecamatan Alam Barajo dengan lima kelurahan sudah terisi sebagai data.

**Blocked by:** None (can start immediately)

**Status:** ready-for-agent

- [ ] Satu rangkaian perintah yang terdokumentasi (pasang dependensi, migrasi, isi data awal) menghasilkan aplikasi yang dapat dibuka di Laragon dengan PHP 8.4 dan MySQL.
- [ ] Beranda warga menampilkan nama "DigiSurat" dan tombol "Buat Surat", dan tidak memuat aset Filament.
- [ ] Panel petugas tersedia di alamat `/panel`; tiga akun contoh (satu per peran) dapat masuk; pengunjung tanpa akun diarahkan ke halaman masuk.
- [ ] Enam modul (Wilayah, Penduduk, Permohonan, Surat, Notifikasi, Pengguna) disiapkan dengan lapisan Domain, Application, dan Infrastructure di bawah namespace `App\Modules`.
- [ ] Konvensi antar modul (hanya boleh memanggil kelas publik modul lain) ditulis singkat dan diperiksa oleh Larastan.
- [ ] Pest menjalankan minimal satu uji HTTP untuk beranda dan satu uji masuk panel untuk tiap peran; Pint dan Larastan lulus tanpa galat.
- [ ] Antrean basis data dan penjadwal terkonfigurasi untuk shared hosting, tanpa proses latar yang berjalan terus; zona waktu aplikasi `Asia/Jakarta`.
- [ ] Data awal berisi satu kecamatan (Alam Barajo) dan lima kelurahan: Bagan Pete, Beliung, Kenali Besar, Mayang Mangurai, Rawa Sari.
- [ ] Berkas yang sudah ada di folder proyek (`AGENTS.md`, `docs/`, `.scratch/`) tetap utuh setelah kerangka dibuat.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Tumpukan, Arsitektur: modular monolith, Modul dan antarmuka publiknya, Penjadwal dan antrean.
