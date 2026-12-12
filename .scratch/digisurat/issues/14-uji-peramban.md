# 14: Uji peramban: kerangka dan perjalanan warga

**What to build:** Kerangka uji peramban sungguhan pada tampilan HP, plus perjalanan pertama: warga memilih tujuan, menyelesaikan wizard, melihat struk, lalu memeriksa status.

**Blocked by:** 09 (Tujuan bergambar dan saran surat), 10 (Struk, cek status, dan pembatalan)

**Status:** ready-for-agent

- [ ] Kerangka uji peramban dapat dijalankan dengan satu perintah pada tampilan HP (ukuran layar HP Android murah) dan terdokumentasikan.
- [ ] Perjalanan pertama lulus: tujuan, NIK dan tanggal lahir, konfirmasi, pertanyaan surat, nomor WhatsApp, ringkasan, kirim, struk dengan QR, lalu cek status menampilkan "Diperiksa Ketua RT".
- [ ] Perjalanan memakai data awal dan dapat dijalankan ulang tanpa saling memengaruhi.
- [ ] Tiket berikutnya dapat menambahkan perjalanan dengan pola yang sama.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Testing Decisions.
