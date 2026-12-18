# 04: Data penduduk: impor, cari, tambah, ubah

**What to build:** Petugas mengelola data penduduk di panel: mengimpor lewat berkas Excel atau CSV, mencari berdasarkan NIK atau nama, serta menambah dan mengubah satu warga. Staf kelurahan hanya melihat dan mengubah penduduk kelurahannya sendiri; staf kecamatan dan admin melihat semua kelurahan.

**Blocked by:** 01 (Kerangka DigiSurat berjalan)

**Status:** ready-for-agent

- [x] Impor Excel atau CSV berjalan di antrean dan memeriksa tiap baris; baris yang gagal menghasilkan berkas laporan yang dapat diunduh beserta alasannya.
- [x] Baris dengan NIK yang sudah ada memperbarui data yang lama, sehingga mengimpor ulang aman.
- [x] Petugas dapat mencari warga berdasarkan NIK atau nama, serta menambah dan mengubah satu warga melalui formulir.
- [x] Staf kelurahan hanya melihat dan mengubah penduduk kelurahannya; pembatasan diterapkan pada tingkat query, bukan hanya menyembunyikan menu.
- [x] Staf kecamatan dan admin dapat mengimpor dan mengelola penduduk semua kelurahan.
- [x] Modul Penduduk menawarkan pencarian warga oleh NIK dan tanggal lahir sebagai use case publik; pesan untuk "tidak ditemukan" dan "tanggal lahir salah" dibuat sama.
- [x] Uji melalui jalur Livewire dengan ketiga peran lulus, termasuk staf kelurahan yang satu tidak dapat melihat kelurahan lain.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Panel petugas dan Identitas warga tanpa akun.

## Comments

**2026-12-18 — dikerjakan agen, cabang `04-data-penduduk`** (commit `6bf8125`, tindak lanjut tinjauan `91598bb`)

Tujuh kotak terpenuhi. Tabel `penduduk` (NIK unik 16 digit) terhubung ke RT; seeder 600 warga contoh 10 per RT (§Data contoh). Panel: sumber daya Penduduk (cari NIK/nama, form bertingkat kelurahan→RW→RT dengan validasi server RT dalam lingkup), impor lewat kerangka impor Filament (berjalan di antrean kerangka, tiap baris diperiksa, NIK lama diperbarui, baris gagal tercatat dengan alasannya dan laporannya dapat diunduh). Cakupan: `pengguna.kelurahan_id` + use case publik `LihatLingkupAkun`; daftar dibatasi di tingkat query dan `PendudukPolicy` menjaga ubah warga kelurahan lain. Penduduk publik: `CariPenduduk::cari(nik, tanggalLahir)` — NIK tak dikenal dan tanggal lahir salah sama-sama null (pesan tunggal). Modul Wilayah menutup deferral tiket 03: `LihatWilayahWarga::wargaDariRt`, `DaftarWilayah`, `CariSimpulWilayah`.

Tinjauan dua sumbu menutup satu bug nyata: staf kelurahan bisa mengubah/memindahkan NIK milik kelurahan lain lewat impor — kini pemeriksaan lingkup juga menyangkut NIK yang sudah terdaftar, dengan uji yang menargetkan persis jalur itu. Admin kecamatan ikut diuji via Livewire sehingga ketiga peran lengkap.

Catatan desain:
- Tabel `imports`/`failed_import_rows` dibuat sebagai migrasi proyek (migrasi bawaan Filament merujuk tabel `users` yang tidak ada), `user_id` menuju `pengguna`; alias tipis `App\Models\User` untuk jalur fallback kerangka impor. Identitas akun tetap model Pengguna.
- Antrean: pekerjaan impor memakai kerangka impor Filament (`ShouldQueue`); di pengembangan/tests `QUEUE_CONNECTION=sync` sehingga berjalan langsung — penjadwal `queue:work` tiket 01 tetap yang menguras di penyebaran.
- `PendudukPolicy` hanya menulis `edit`/`update`: bila suatu kemampuan tak ada di policy, Filament mengizinkan (allow-by-default) — saat ini sesuai tabel kemampuan (semua peran boleh melihat/membuat); keketatan diperlakukan di tingkat query dan validasi form.
- Seeder modul membaca tabel wilayah lewat `DB::table` (pragmatik §Arsitektur: daftar boleh membaca langsung); diterima sebagai keputusan, bukan pelanggaran.
