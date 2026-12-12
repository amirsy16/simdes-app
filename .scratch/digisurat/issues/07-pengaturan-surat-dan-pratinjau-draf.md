# 07: Kop, pejabat, tanda tangan, stempel, nomor, dan pratinjau draf

**What to build:** Admin mengatur pengaturan surat tiap kelurahan dan kecamatan: kop, pejabat bertanda tangan, gambar tanda tangan, stempel, dan format nomor. Admin juga dapat melihat pratinjau PDF berlabel "DRAF" untuk satu jenis surat (Keterangan Domisili) dengan data contoh. Ini menjadi jalur pencetakan surat yang dipakai tiket berikutnya.

**Blocked by:** 06 (Jenis surat: rantai, pertanyaan, dan tujuan)

**Status:** ready-for-agent

- [ ] Admin dapat mengatur kop (nama wilayah, alamat, keterangan), pejabat (nama dan jabatan), mengunggah gambar tanda tangan dan stempel, serta mengatur format nomor surat, untuk tiap kelurahan dan untuk kecamatan.
- [ ] Pratinjau PDF "DRAF" untuk Keterangan Domisili tersedia di panel: tanpa nomor surat, bergaris "DRAF", dan memuat kop, gambar tanda tangan, stempel, serta contoh nomor sesuai format yang diatur.
- [ ] Jalur pencetakan surat (data surat, templat Blade, PDF) berada di modul Surat dan dapat dipakai tiket berikutnya tanpa perubahan.
- [ ] Penanda tangan dokumen berada di belakang port tersendiri dengan implementasi tanda tangan terpindai dan stempel, sehingga tanda tangan elektronik dapat dipasang kemudian tanpa mengubah alur.
- [ ] Uji lulus: isi PDF pratinjau memuat unsur-unsur tersebut, dan hanya admin yang dapat mengubah pengaturan.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Surat.
