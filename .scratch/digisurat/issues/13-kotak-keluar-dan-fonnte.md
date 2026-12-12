# 13: Kotak Keluar dan WhatsApp Fonnte

**What to build:** Staf kecamatan dan admin melihat halaman Kotak Keluar berisi semua pesan keluar: penerima, isi, saluran, status, dan waktu; tautan di dalam pesan dapat dibuka. Dengan mode Fonnte, pesan benar-benar terkirim ke WhatsApp. Konfigurasi satu nomor WhatsApp demo membuat semua tautan persetujuan tiba di HP pemilik demo.

**Blocked by:** 08 (Permohonan lahir: wizard sampai kirim)

**Status:** ready-for-agent

- [ ] Setiap pesan tercatat di Kotak Keluar terlepas dari modenya: penerima, isi, saluran, status (tersimulasi, terkirim, atau gagal), dan waktu; tautan dalam pesan dapat dibuka.
- [ ] Halaman Kotak Keluar hanya dapat diakses staf kecamatan dan admin, dan dapat disaring berdasarkan status serta penerima.
- [ ] Mode ditentukan konfigurasi: Simulasi (bawaan) atau Fonnte (butuh token); pergantian mode tidak mengubah alur aplikasi.
- [ ] Implementasi Fonnte mengirim melalui antrean; kegagalan dicoba ulang paling banyak 3 kali dan statusnya tercatat.
- [ ] Konfigurasi nomor WhatsApp demo: bila terisi, data awal penyetuju memakai nomor itu.
- [ ] Uji lulus: setiap kejadian notifikasi yang ada menghasilkan baris Kotak Keluar yang benar; mode Fonnte diuji dengan klien HTTP palsuan.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Notifikasi dan Data contoh.
