# 17: Dari staf kelurahan sampai surat lurah terbit

**What to build:** Setelah RW menyetujui, staf kelurahan melihat permohonan di antreannya, membuka detail, dan meneruskan ke lurah. Lurah menyetujui dari tautan, dan surat Keterangan Domisili terbit otomatis: nomor surat dan PDF dengan kop, tanda tangan, stempel, serta QR. Warga menerima tautan unduh dan keterangan pengambilan; staf mencetak dan menandai "sudah diserahkan". Siapa pun dapat memindai QR untuk memastikan surat asli.

**Blocked by:** 07 (Kop, pejabat, tanda tangan, stempel, nomor, dan pratinjau draf), 15 (Keputusan RT dan RW dari tautan), 16 (Panel permohonan: daftar, detail, dan jejak)

**Status:** ready-for-agent

- [ ] Permohonan yang disetujui RW masuk ke antrean staf kelurahan (diperiksa kelurahan); staf dapat "Teruskan ke lurah" dan "Kembalikan ke warga" dengan alasan bawaan.
- [ ] Lurah menerima kabar dan membuka detail berisi draf surat, data warga, jejak RT dan RW, serta hasil pemeriksaan; "Setujui" (dengan konfirmasi) menerbitkan surat.
- [ ] Nomor surat diambil otomatis dalam transaksi dan unik per wilayah, jenis, dan tahun, sesuai format pengaturan.
- [ ] PDF memuat kop, isi surat, keterangan pengantar RT dan RW beserta tanggal persetujuannya, gambar tanda tangan, nama dan jabatan pejabat, stempel, dan QR.
- [ ] Status menjadi "Surat Siap Diambil"; warga menerima kabar berisi tautan unduh dan keterangan tempat pengambilan; PDF dapat diunduh dari halaman status melalui tautan ber-token sementara.
- [ ] Staf dapat mencetak PDF dan menekan "Sudah diserahkan" (tercatat petugas dan waktunya); status menjadi "Surat Sudah Diambil".
- [ ] QR membuka halaman verifikasi publik yang hanya menampilkan nomor, tanggal terbit, jenis surat, pejabat penanda tangan, dan nama tersamar; QR dengan token tidak sah ditolak.
- [ ] Lurah dapat mengembalikan permohonan ke warga dengan alasan bawaan.
- [ ] Uji HTTP lulus (penerbitan, unduh, serah, verifikasi QR, isi PDF), uji mesin status lulus, dan perjalanan peramban ketiga lulus.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Surat, Mesin status permohonan, dan Notifikasi.
