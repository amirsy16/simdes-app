# 18: Jalur sampai camat (SKTM)

**What to build:** Untuk SKTM, setelah lurah menyetujui, surat lurah terbit dan permohonan dilanjutkan ke kecamatan: staf kecamatan memeriksa dengan melihat surat lurah, lalu meneruskan ke camat. Camat menyetujui dari tautan, dan surat camat terbit dengan merujuk surat lurah. Warga menerima dua PDF dan mengambilnya di kantor kecamatan.

**Blocked by:** 17 (Dari staf kelurahan sampai surat lurah terbit)

**Status:** ready-for-agent

- [ ] Saat lurah menyetujui SKTM, surat lurah terbit dan status menjadi diperiksa kecamatan (bukan selesai); untuk empat surat lain status tetap selesai.
- [ ] Antrean staf kecamatan memuat permohonan semua kelurahan yang menunggu pemeriksaan kecamatan; detailnya menampilkan surat lurah yang menjadi dasar.
- [ ] Staf kecamatan dapat "Teruskan ke camat" dan "Kembalikan ke warga" dengan alasan bawaan.
- [ ] Camat menerima kabar, membuka detail beserta surat lurah, dan menyetujui dengan konfirmasi; surat camat terbit dengan nomor kecamatan sendiri dan mencantumkan nomor serta tanggal surat lurah sebagai dasar.
- [ ] Status menjadi "Surat Siap Diambil"; warga menerima dua tautan unduh (surat lurah dan surat camat) dan keterangan pengambilan di kantor kecamatan; staf kecamatan mencetak dan menandai "sudah diserahkan".
- [ ] Templat SKTM lurah dan SKTM camat tersedia dengan isi yang benar.
- [ ] Rantai diambil dari data jenis surat, bukan ditulis tetap di kode.
- [ ] Uji HTTP lulus, uji mesin status lulus, dan perjalanan peramban keempat lulus.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Surat dan Mesin status permohonan.
