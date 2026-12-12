# 02: Tema panel dan identitas situs

**What to build:** Admin kecamatan mengatur nama situs dan logo di panel; keduanya tampil di halaman masuk panel, di navigasi panel, dan di beranda warga. Panel memakai tema kustom (warna, font, halaman masuk, beranda sendiri) sehingga tidak terlihat seperti Filament bawaan.

**Blocked by:** 01 (Kerangka DigiSurat berjalan)

**Status:** ready-for-agent

- [ ] Admin kecamatan dapat mengubah nama situs dan mengunggah logo dari panel; perubahan langsung tampil di halaman masuk panel, di navigasi panel, dan di beranda warga.
- [ ] Tema panel memakai palet warna, font, halaman masuk, dan beranda buatan sendiri, tanpa mengganti komponen bawaan Filament.
- [ ] Beranda panel menampilkan halaman beranda sendiri; kartu antrean pada beranda masih kosong dan diisi angka nyata oleh tiket permohonan.
- [ ] Hanya admin kecamatan yang dapat mengubah identitas situs; peran lain tidak melihat menu itu.
- [ ] Uji melalui jalur Livewire dengan tiap peran lulus: menyimpan identitas, menampilkannya di kedua sisi, dan menolak peran lain.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Panel petugas.
