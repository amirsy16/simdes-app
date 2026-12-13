# 02: Tema panel dan identitas situs

**What to build:** Admin kecamatan mengatur nama situs dan logo di panel; keduanya tampil di halaman masuk panel, di navigasi panel, dan di beranda warga. Panel memakai tema kustom (warna, font, halaman masuk, beranda sendiri) sehingga tidak terlihat seperti Filament bawaan.

**Blocked by:** 01 (Kerangka DigiSurat berjalan)

**Status:** ready-for-agent

- [x] Admin kecamatan dapat mengubah nama situs dan mengunggah logo dari panel; perubahan langsung tampil di halaman masuk panel, di navigasi panel, dan di beranda warga.
- [x] Tema panel memakai palet warna, font, halaman masuk, dan beranda buatan sendiri, tanpa mengganti komponen bawaan Filament.
- [x] Beranda panel menampilkan halaman beranda sendiri; kartu antrean pada beranda masih kosong dan diisi angka nyata oleh tiket permohonan.
- [x] Hanya admin kecamatan yang dapat mengubah identitas situs; peran lain tidak melihat menu itu.
- [x] Uji melalui jalur Livewire dengan tiap peran lulus: menyimpan identitas, menampilkannya di kedua sisi, dan menolak peran lain.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Panel petugas.

## Comments

**2026-12-13 — dikerjakan agen, cabang `02-tema-panel-dan-identitas-situs`** (commit `f4d1ec8`, tindak lanjut tinjauan `f9fa7a0`)

Semua kotak terpenuhi. Identitas situs disimpan di modul Pengguna (tabel `identitas_situs`), ditawarkan lewat use case publik `LihatIdentitasSitus` sesuai ADR-0001, dan dipakai beranda warga (modul Permohonan) serta penyedia panel. Halaman panel `HalamanIdentitasSitus` (Livewire) menyimpan nama dan logo dengan policy `IdentitasSitusPolicy` — hanya admin kecamatan. Tema: palet hijau DigiSurat lewat `->colors()`, font Plus Jakarta Sans lewat `->font()` (dibuktikan pada HTML terlayani), beranda panel sendiri (`BerandaPanel`) dengan empat kartu antrean berisi 0. Cek visual dilakukan di peramban sungguhan: beranda warga, halaman masuk, beranda panel, dan alur ubah nama sampai tampil di kedua sisi.

Tinjauan dua sumbu memperbaiki dua hal nyata: font kustom yang tadinya ditimpa variabel inline bawaan Filament (kini `->font()`), dan uji berurutan-sensitif karena statik injeksi aset Livewire bocor ke uji halaman warga (`flushState()` di `tests/Pest.php`).

Catatan deferral dan sampingan:
- Logo contoh belum diunggah; spesifikasi §341 menaruhnya pada data contoh (tiket data contoh berikutnya) — sampai itu, situs tampil dengan nama saja.
- Angka kartu antrean menyesuaikan peran baru datang bersama tiket permohonan (deferral eksplisit di tiket ini).
- `package.json`/`package-lock.json`: `tailwindcss` naik ke `^4.3.5` sebagai efek samping `make:filament-theme`.
- Batas unggah logo 1 MB, direktori `logo` pada disk `public`; `storage:link` masuk `composer setup`.
