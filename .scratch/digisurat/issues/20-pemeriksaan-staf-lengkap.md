# 20: Pemeriksaan staf yang lengkap

**What to build:** Staf dapat mengubah isian surat (tercatat di jejak) dan melihat pratinjau draf sebelum meneruskan. Lurah dan camat dapat mengembalikan ke petugas (tanpa warga perlu bertindak) atau ke warga; staf kecamatan dapat mengembalikan ke staf kelurahan.

**Blocked by:** 17 (Dari staf kelurahan sampai surat lurah terbit)

**Status:** ready-for-agent

- [ ] Staf kelurahan dan staf kecamatan dapat mengubah jawaban isian surat dari detail permohonan, tetapi tidak identitas warga; perubahan tercatat di jejak.
- [ ] Pratinjau draf (PDF "DRAF") tersedia pada detail permohonan sebelum diteruskan.
- [ ] Lurah dan camat dapat "Kembalikan ke petugas": permohonan kembali ke tahap pemeriksaan staf terkait dengan alasan, tanpa kabar kepada warga, dan muncul lagi di antrean staf.
- [ ] Lurah dan camat dapat "Kembalikan ke warga": permohonan menjadi perlu diperbaiki.
- [ ] Staf kecamatan dapat "Kembalikan ke staf kelurahan": permohonan kembali ke diperiksa kelurahan.
- [ ] Jejak mencatat arah pengembalian dan alasannya.
- [ ] Uji mesin status lulus untuk semua kombinasi pengembalian, dan uji melalui jalur Livewire lulus untuk mengubah isian dan pratinjau.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Mesin status permohonan dan Klarifikasi pengembang butir 1 dan 2.
