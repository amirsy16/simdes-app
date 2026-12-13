# 03: Wilayah, penyetuju, dan tautan pribadi

**What to build:** Admin kecamatan mengelola kelurahan, RW, dan RT beserta penyetuju: nama dan nomor WhatsApp ketua RT, ketua RW, lurah, dan camat. Setiap penyetuju mendapat satu tautan pribadi. Membuka tautan menampilkan "beranda persetujuan" miliknya, untuk sementara berisi keterangan bahwa belum ada permohonan. Admin dapat menyalin, mengganti, dan mencabut tautan.

**Blocked by:** 01 (Kerangka DigiSurat berjalan)

**Status:** ready-for-agent

- [x] Admin dapat menambah dan mengubah RW serta RT di bawah kelurahan, dan mengisi nama serta nomor WhatsApp ketua RT, ketua RW, lurah tiap kelurahan, dan camat.
- [x] Setiap penyetuju memiliki tautan pribadi dengan token acak panjang yang disimpan dalam bentuk hash; tautan ditampilkan pada saat dibuat atau diganti sehingga dapat disalin.
- [x] Admin dapat mengganti tautan (token lama tidak berlaku) dan mencabutnya.
- [x] Tautan yang sah membuka beranda persetujuan penyetuju tersebut (daftar masih kosong); tautan yang tidak sah, sudah dicabut, atau sudah diganti ditolak.
- [x] Modul Wilayah menawarkan cara publik untuk menyebutkan penyetuju suatu tahap dan wilayah seorang warga, yang dapat dipakai modul lain tanpa menyentuh data internalnya.
- [x] Uji melalui jalur Livewire dan HTTP lulus, termasuk: pencabutan tautan seketika membatalkan tautan lama, dan hanya admin yang dapat mengelola wilayah.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Tautan persetujuan dan Modul dan antarmuka publiknya.

## Comments

**2026-12-13 — dikerjakan agen, cabang `03-wilayah-penyetuju-tautan-pribadi`** (commit `fb7929d`, tindak lanjut tinjauan `2f67812`)

Enam kotak terpenuhi. Struktur wilayah (RW/RT di bawah kelurahan, lurah, camat) dengan nama dan nomor WhatsApp penyetujunya dikelola lewat tiga sumber daya panel dan halaman camat — hanya admin kecamatan (Gate `kelola-wilayah`). Tautan pribadi: token acak 64 karakter disimpan sebagai SHA-256 di `tautan_persetujuan`, tampil sekali pada notifikasi saat dibuat/diganti, bisa dicabut; `/persetujuan/{token}` membuka beranda persetujuan (tanpa aset Filament). Kosa kata publik modul Wilayah: `Tahap` dan `Penyetuju` bertanda `#[AntarmukaPublik]`, use case `LihatPenyetuju::penyetujuTahap(Tahap, int idWilayah)` — ADR-0001 diperluas untuk kosa kata domain. Cek data contoh §340 ikut: tiap kelurahan 3 RW, tiap RW 4 RT, dengan nama dan satu nomor WhatsApp demo.

Deferral dan keputusan desain yang perlu diketahui:
- **"Wilayah seorang warga" belum bisa dibangun**: belum ada modul Penduduk (tiket 04) sehingga belum ada hubungan warga → RT/RW/kelurahan. Kupernya sekarang "menyebutkan penyetuju suatu tahap"; paruh "wilayah seorang warga" dikerjakan di tiket 04 dengan data Penduduk.
- **`Tahap` dimiliki modul Wilayah** (bukan Permohonan yang menurut tabel modul menyimpan "tahapan"): arah dependensinya harus Permohonan → Wilayah, dan penawaran publik Wilayah memang "menyebutkan penyetuju untuk suatu tahap". Bila mesin status di Permohonan butuh tahap lain, penyesuaiannya ada di tiket mesin status.
- Token hanya tampil sekali di notifikasi panel (disalin saat itu); tidak ada cara melihatnya lagi kecuali mengganti tautan — sesuai permintaan tiket.
- Nomor WhatsApp contoh satu angka demo untuk semua penyetuju (§343), diganti saat fitur konfigurasi nomor demo hadir (tiket notifikasi).
