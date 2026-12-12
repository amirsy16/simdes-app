# 15: Keputusan RT dan RW dari tautan

**What to build:** Ketua RT membuka tautan dari WhatsApp, melihat daftar permohonan yang menunggunya, membuka detailnya, lalu menyetujui atau mengembalikan. Demikian pula ketua RW setelah RT menyetujui. Bila dikembalikan, warga melihat alasannya, memperbaiki isian tanpa mengetik ulang, dan mengirim ulang; proses dimulai lagi dari RT.

**Blocked by:** 03 (Wilayah, penyetuju, dan tautan pribadi), 14 (Uji peramban: kerangka dan perjalanan warga)

**Status:** ready-for-agent

- [ ] Kabar kepada ketua RT terkirim saat permohonan dibuat atau dikirim ulang; kabar kepada ketua RW terkirim saat RT menyetujui.
- [ ] Beranda persetujuan penyetuju mencantumkan permohonan yang tahap aktifnya sedang berada pada penyetuju itu, serta riwayat yang sudah diputuskan (hanya-baca).
- [ ] Detail permohonan untuk penyetuju menampilkan data warga, jenis surat, jawaban keperluan, dan jejak; tidak menampilkan warga lain.
- [ ] "Setujui" meminta konfirmasi lalu memajukan tahap.
- [ ] "Kembalikan" memakai alasan bawaan dan dapat ditambah catatan; permohonan menjadi perlu diperbaiki dan warga menerima alasannya melalui notifikasi.
- [ ] Warga membuka status, melihat alasan, menekan "Perbaiki", mengubah jawaban tanpa mengetik ulang, lalu mengirim ulang; status kembali ke menunggu RT dan ketua RT menerima kabar.
- [ ] Penyetuju tidak dapat melihat atau memutuskan tahap milik penyetuju lain, termasuk RT dan RW lain; tautan yang dicabut tidak berlaku.
- [ ] Setiap keputusan tercatat di jejak: penyetuju, waktu, keputusan, alasan, dan sumber keputusan (langsung).
- [ ] Uji HTTP dengan tautan lulus, uji mesin status untuk peralihan ini lulus, dan perjalanan peramban kedua (RT lalu RW menyetujui) lulus.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Tautan persetujuan, Mesin status permohonan, dan Notifikasi.
