# 11: Suara "Dibacakan" dan aksesibilitas

**What to build:** Saat pertama kali membuka, warga ditanya "Mau dibacakan?" dengan dua tombol besar: Dibacakan atau Tidak perlu; pilihan diingat di HP. Bila ya, setiap layar dibacakan otomatis dengan suara Bahasa Indonesia, dan ada tombol untuk mengulang serta mematikan. Bila HP tidak punya suara Bahasa Indonesia, pilihan suara disembunyikan. Ukuran huruf, tombol, kontras, dan pengurangan gerakan memenuhi ketentuan.

**Blocked by:** 08 (Permohonan lahir: wizard sampai kirim)

**Status:** ready-for-agent

- [ ] Pertanyaan "Dibacakan" atau "Tidak perlu" muncul sekali; pilihan disimpan di HP dan tidak ditanya lagi.
- [ ] Bila dipilih "Dibacakan", teks setiap layar dibacakan otomatis saat layar muncul; tombol untuk mengulang dan mematikan tersedia.
- [ ] Bila HP tidak memiliki suara Bahasa Indonesia, pertanyaan dan tombol suara disembunyikan dan alur tetap berjalan.
- [ ] Huruf dasar paling sedikit 18 piksel; tombol utama tinggi paling sedikit 56 piksel; kontras memadai; satu tombol utama per layar; hijau untuk lanjut dan merah untuk kembali; pengaturan pengurangan gerakan dihormati.
- [ ] Uji peramban pada tampilan HP lulus: tombol suara hadir bila suara tersedia, dan ukuran elemen utama sesuai. Suara itu sendiri tidak diuji otomatis.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Halaman warga dan Testing Decisions.
