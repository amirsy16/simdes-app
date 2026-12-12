# 04: Data penduduk: impor, cari, tambah, ubah

**What to build:** Petugas mengelola data penduduk di panel: mengimpor lewat berkas Excel atau CSV, mencari berdasarkan NIK atau nama, serta menambah dan mengubah satu warga. Staf kelurahan hanya melihat dan mengubah penduduk kelurahannya sendiri; staf kecamatan dan admin melihat semua kelurahan.

**Blocked by:** 01 (Kerangka DigiSurat berjalan)

**Status:** ready-for-agent

- [ ] Impor Excel atau CSV berjalan di antrean dan memeriksa tiap baris; baris yang gagal menghasilkan berkas laporan yang dapat diunduh beserta alasannya.
- [ ] Baris dengan NIK yang sudah ada memperbarui data yang lama, sehingga mengimpor ulang aman.
- [ ] Petugas dapat mencari warga berdasarkan NIK atau nama, serta menambah dan mengubah satu warga melalui formulir.
- [ ] Staf kelurahan hanya melihat dan mengubah penduduk kelurahannya; pembatasan diterapkan pada tingkat query, bukan hanya menyembunyikan menu.
- [ ] Staf kecamatan dan admin dapat mengimpor dan mengelola penduduk semua kelurahan.
- [ ] Modul Penduduk menawarkan pencarian warga oleh NIK dan tanggal lahir sebagai use case publik; pesan untuk "tidak ditemukan" dan "tanggal lahir salah" dibuat sama.
- [ ] Uji melalui jalur Livewire dengan ketiga peran lulus, termasuk staf kelurahan yang satu tidak dapat melihat kelurahan lain.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Panel petugas dan Identitas warga tanpa akun.
