# 08: Permohonan lahir: wizard sampai kirim

**What to build:** Warga atau pendamping mengajukan surat dari HP tanpa akun: memilih jenis surat, mengetik NIK dan tanggal lahir, memastikan "Apakah ini Anda?", menjawab pertanyaan surat dengan tombol, mengetik nomor WhatsApp, melihat ringkasan, lalu mengirim. Layar berikutnya menampilkan terima kasih, nomor permohonan, dan gambar tahapan. Permohonan berstatus menunggu RT, jejaknya tercatat, dan kabar kepada ketua RT serta warga tercatat dalam mode simulasi.

**Blocked by:** 03 (Wilayah, penyetuju, dan tautan pribadi), 04 (Data penduduk: impor, cari, tambah, ubah), 06 (Jenis surat: rantai, pertanyaan, dan tujuan)

**Status:** ready-for-agent

- [ ] Wizard dapat diselesaikan hanya dengan menekan tombol, ditambah mengetik NIK, tanggal lahir, dan nomor WhatsApp; pertanyaan tiap surat mengikuti data jenis surat.
- [ ] Tidak ada data yang tampil sebelum NIK dan tanggal lahir cocok; pesan untuk "tidak ditemukan" dan "tanggal lahir salah" dibuat sama.
- [ ] Pencarian NIK dibatasi 5 percobaan per 10 menit per perangkat.
- [ ] Layar konfirmasi hanya menampilkan nama tersamar, RT, RW, dan kelurahan.
- [ ] Tombol Kembali (merah) dan Lanjut (hijau) konsisten di setiap layar; ringkasan menampilkan semua jawaban sebelum mengirim.
- [ ] Setelah mengirim, nomor permohonan pendek (8 karakter, tanpa huruf atau angka yang mirip bentuknya) tampil di layar.
- [ ] Permohonan tersimpan berstatus menunggu RT dengan jejaknya; kabar kepada ketua RT (tautan persetujuan) dan kepada warga (bukti permohonan) tercatat melalui port notifikasi dalam mode Simulasi.
- [ ] Keadaan wizard disimpan di sisi server; data pribadi tidak muncul di alamat halaman.
- [ ] Mesin status permohonan berada di lapisan Domain dan diuji untuk pembuatan permohonan.
- [ ] Uji HTTP mengikuti wizard langkah demi langkah untuk kelima surat, serta pembatasan dan pesan seragam.
- [ ] Halaman warga ringan: tidak memuat aset Filament dan skrip awalnya hanya Alpine.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Identitas warga tanpa akun, Mesin status permohonan, Notifikasi, dan Halaman warga.
