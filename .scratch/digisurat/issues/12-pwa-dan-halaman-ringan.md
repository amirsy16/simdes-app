# 12: PWA dan halaman ringan

**What to build:** Situs dapat dipasang ke layar utama HP seperti aplikasi dan terbuka layar penuh. Halaman yang pernah dibuka tetap terbuka tanpa sinyal. Halaman warga ringan sehingga cepat terbuka di HP murah dengan sinyal lemah.

**Blocked by:** 08 (Permohonan lahir: wizard sampai kirim)

**Status:** ready-for-agent

- [ ] Manifest dan ikon tersedia; situs dapat dipasang ke layar utama di Chrome Android dan terbuka tanpa bilah alamat.
- [ ] Service worker menyimpan kerangka halaman dan halaman yang pernah dibuka; membukanya tanpa sinyal tetap menampilkan isinya.
- [ ] Mengirim permohonan tanpa sinyal menampilkan pemberitahuan yang jelas dan tidak kehilangan isian.
- [ ] Halaman warga tidak memuat aset panel dan skrip awalnya hanya Alpine; anggaran ukuran halaman warga ditetapkan dan diperiksa otomatis oleh uji.
- [ ] Saat versi baru terbit, service worker diperbarui sehingga warga tidak terjebak di versi lama.
- [ ] Uji peramban lulus: manifest sah dan halaman terbuka saat luring.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Halaman warga.
