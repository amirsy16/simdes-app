# 16: Panel permohonan: daftar, detail, dan jejak

**What to build:** Petugas melihat daftar permohonan di panel: mencari berdasarkan NIK, nama, atau nomor permohonan, serta menyaring berdasarkan status, kelurahan, dan jenis surat. Petugas membuka detail lengkap dengan jejak, dan beranda panel menampilkan kartu antrean dengan angka nyata. Staf kelurahan terbatas pada kelurahannya. Sifatnya masih baca-saja.

**Blocked by:** 08 (Permohonan lahir: wizard sampai kirim)

**Status:** ready-for-agent

- [ ] Daftar permohonan dapat dicari (NIK, nama, nomor permohonan) dan disaring (status, kelurahan, jenis surat).
- [ ] Beranda panel menampilkan kartu antrean dengan angka nyata yang menyesuaikan peran dan kelurahan akun.
- [ ] Detail permohonan menampilkan data warga, jawaban, jejak lengkap, dan dokumen bila ada.
- [ ] Staf kelurahan hanya melihat permohonan kelurahannya (pembatasan pada tingkat query); staf kecamatan dan admin melihat semua.
- [ ] Tidak ada tindakan ubah pada tiket ini.
- [ ] Uji melalui jalur Livewire lulus untuk pencarian, penyaringan, dan pembatasan antar-kelurahan.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Panel petugas.
