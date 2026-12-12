# 21: Terlambat, pengingat, dan "atas nama"

**What to build:** Permohonan yang 24 jam tidak diputuskan penyetuju memicu pengingat; yang 48 jam ditandai terlambat, muncul di antrean staf, dan warga diberi tahu "sedang dibantu petugas". Staf kelurahan dapat mencatat keputusan atas nama ketua RT atau RW yang tidak bisa memakai HP, ditandai jelas di jejak.

**Blocked by:** 15 (Keputusan RT dan RW dari tautan), 16 (Panel permohonan: daftar, detail, dan jejak)

**Status:** ready-for-agent

- [ ] Tugas terjadwal yang dijalankan lewat cron mengirim pengingat pada 24 jam (diulang tiap 24 jam, paling banyak 3 kali) dan menandai terlambat pada 48 jam, untuk semua tahap penyetuju: RT, RW, lurah, dan camat.
- [ ] Permohonan terlambat memakai tanda terlambat di daftar dan di kartu beranda panel, dan dapat disaring.
- [ ] Warga menerima kabar "sedang dibantu petugas" saat permohonan terlambat, dan halaman status menampilkan keterangan itu.
- [ ] Staf kelurahan dapat mencatat persetujuan atau pengembalian atas nama ketua RT atau RW; jejak menandai "atas nama" beserta petugas yang mencatat.
- [ ] Penyetuju yang nomor WhatsApp-nya kosong ditandai "penyetuju belum dapat dihubungi" pada permohonan.
- [ ] Uji lulus dengan waktu dimajukan dan tugas terjadwal dijalankan.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Notifikasi, Tautan persetujuan, Penjadwal dan antrean, serta Klarifikasi pengembang butir 3 dan 7.
