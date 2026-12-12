# 06: Jenis surat: rantai, pertanyaan, dan tujuan

**What to build:** Lima jenis surat (SKTM, Keterangan Domisili, Keterangan Usaha, Pengantar Berobat, Keterangan Belum Menikah) terisi sebagai data: rantai tahapnya, pertanyaan yang berbentuk tombol pilihan, dan pemetaan tujuan bergambar ke surat. Admin mengubah ketiganya di panel.

**Blocked by:** 01 (Kerangka DigiSurat berjalan)

**Status:** ready-for-agent

- [ ] Data awal lima jenis surat sesuai spesifikasi: SKTM rantainya sampai camat; empat surat lainnya berhenti di lurah; pertanyaan tiap surat sesuai tabel.
- [ ] Pemetaan tujuan ke surat terisi: Berobat ke Pengantar Berobat; Bantuan ke SKTM; Usaha atau dagang ke Keterangan Usaha; Melamar kerja ke Keterangan Domisili dengan Keterangan Belum Menikah sebagai tambahan opsional; Untuk menikah ke Keterangan Belum Menikah.
- [ ] Admin dapat mengubah rantai (berhenti di lurah atau lanjut ke camat), pertanyaan beserta pilihan jawabannya, dan pemetaan tujuan di panel.
- [ ] Modul Surat menawarkan jenis surat beserta rantai, pertanyaan, dan pemetaannya sebagai use case publik yang dapat dipakai modul lain.
- [ ] Perubahan data jenis surat langsung terlihat melalui use case publik itu (dibuktikan uji).
- [ ] Hanya admin yang dapat mengubah jenis surat; uji untuk tiap peran lulus.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Jenis surat versi pertama dan Pemetaan tujuan ke surat.
