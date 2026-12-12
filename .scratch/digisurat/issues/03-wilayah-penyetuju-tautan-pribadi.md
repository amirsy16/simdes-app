# 03: Wilayah, penyetuju, dan tautan pribadi

**What to build:** Admin kecamatan mengelola kelurahan, RW, dan RT beserta penyetuju: nama dan nomor WhatsApp ketua RT, ketua RW, lurah, dan camat. Setiap penyetuju mendapat satu tautan pribadi. Membuka tautan menampilkan "beranda persetujuan" miliknya, untuk sementara berisi keterangan bahwa belum ada permohonan. Admin dapat menyalin, mengganti, dan mencabut tautan.

**Blocked by:** 01 (Kerangka DigiSurat berjalan)

**Status:** ready-for-agent

- [ ] Admin dapat menambah dan mengubah RW serta RT di bawah kelurahan, dan mengisi nama serta nomor WhatsApp ketua RT, ketua RW, lurah tiap kelurahan, dan camat.
- [ ] Setiap penyetuju memiliki tautan pribadi dengan token acak panjang yang disimpan dalam bentuk hash; tautan ditampilkan pada saat dibuat atau diganti sehingga dapat disalin.
- [ ] Admin dapat mengganti tautan (token lama tidak berlaku) dan mencabutnya.
- [ ] Tautan yang sah membuka beranda persetujuan penyetuju tersebut (daftar masih kosong); tautan yang tidak sah, sudah dicabut, atau sudah diganti ditolak.
- [ ] Modul Wilayah menawarkan cara publik untuk menyebutkan penyetuju suatu tahap dan wilayah seorang warga, yang dapat dipakai modul lain tanpa menyentuh data internalnya.
- [ ] Uji melalui jalur Livewire dan HTTP lulus, termasuk: pencabutan tautan seketika membatalkan tautan lama, dan hanya admin yang dapat mengelola wilayah.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Tautan persetujuan dan Modul dan antarmuka publiknya.
