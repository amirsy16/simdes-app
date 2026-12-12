# 10: Struk, cek status, dan pembatalan

**What to build:** Setelah mengirim, warga melihat struk berisi nomor besar, QR, dan gambar tahapan; struk dapat diunduh sebagai gambar dan dibagikan ke WhatsApp. QR membuka halaman status lewat tautan ber-token. Halaman "Cek Status" di beranda menerima NIK dan tanggal lahir. Warga dapat membatalkan permohonan sendiri sebelum surat terbit.

**Blocked by:** 08 (Permohonan lahir: wizard sampai kirim)

**Status:** ready-for-agent

- [ ] Layar setelah mengirim menampilkan struk: nomor permohonan besar, QR, dan gambar tahapan.
- [ ] Tombol "Unduh gambar" menghasilkan berkas gambar struk; tombol "Bagikan ke WhatsApp" membuka WhatsApp dengan teks yang memuat tautan status.
- [ ] QR dan tautan status ber-token membuka halaman status tanpa mengetik apa pun; token disimpan dalam bentuk hash.
- [ ] Halaman "Cek Status" menerima NIK dan tanggal lahir, dengan pembatasan dan pesan seragam yang sama seperti wizard, dan menampilkan permohonan warga tersebut.
- [ ] Halaman status menampilkan gambar tahapan dengan nama yang ramah (Diperiksa Ketua RT, Diperiksa Ketua RW, Diperiksa Petugas Kelurahan, dan seterusnya).
- [ ] Tombol "Batalkan" meminta konfirmasi; permohonan menjadi dibatalkan dan tercatat di jejak; pembatalan hanya mungkin sebelum surat terbit.
- [ ] Wizard memperingatkan bila warga masih memiliki permohonan aktif untuk jenis surat yang sama, disertai tautan statusnya; warga tetap boleh melanjutkan.
- [ ] Kabar kepada warga kini memuat tautan status ber-token.
- [ ] Uji HTTP lulus untuk kedua cara membuka status, pembatalan, dan peringatan permohonan ganda.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Identitas warga tanpa akun, Mesin status permohonan, dan Halaman warga.
