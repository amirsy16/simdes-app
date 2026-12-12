# 09: Tujuan bergambar dan saran surat

**What to build:** Beranda warga menanyakan "Untuk apa suratnya?" dengan pilihan berupa gambar besar: Berobat, Bantuan, Usaha atau dagang, Melamar kerja, dan Untuk menikah. Setelah memilih, DigiSurat menyarankan surat yang sesuai beserta alasan singkatnya, lalu melanjutkan ke wizard. Jalur langsung bagi warga yang sudah tahu nama suratnya tetap tersedia.

**Blocked by:** 08 (Permohonan lahir: wizard sampai kirim)

**Status:** ready-for-agent

- [ ] Beranda menampilkan pilihan tujuan berupa gambar besar dengan label; memilih satu menampilkan surat yang disarankan beserta alasan singkatnya.
- [ ] Tombol untuk melanjutkan membawa jenis surat terpilih ke wizard; tombol "Sudah tahu nama suratnya" menuju daftar lima surat.
- [ ] Untuk tujuan Melamar kerja, Keterangan Belum Menikah ditawarkan sebagai tambahan opsional; bila ditambahkan, dibuat permohonan tersendiri dengan data warga yang sama.
- [ ] Pemetaan tujuan ke surat mengikuti data jenis surat, bukan ditulis tetap di kode, sehingga perubahan admin langsung berlaku.
- [ ] Uji HTTP lulus: setiap tujuan mengarahkan ke surat yang tepat.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Pemetaan tujuan ke surat dan Halaman warga.
