# 05: Kelola akun petugas

**What to build:** Admin kecamatan membuat, mengubah, dan menonaktifkan akun petugas dengan perannya (admin kecamatan, staf kecamatan, staf kelurahan) dan, untuk staf kelurahan, kelurahan yang melekat. Admin juga mengatur ulang kata sandi. Menu panel menyesuaikan peran.

**Blocked by:** 01 (Kerangka DigiSurat berjalan)

**Status:** ready-for-agent

- [ ] Admin dapat membuat akun baru dengan peran dan, untuk staf kelurahan, kelurahan yang melekat.
- [ ] Admin dapat mengubah akun dan menonaktifkannya; akun yang dinonaktifkan tidak dapat masuk.
- [ ] Admin dapat mengatur ulang kata sandi akun tanpa email, dan akun itu dapat masuk dengan kata sandi barunya.
- [ ] Peran ditetapkan sebagai peran tetap dan diperiksa lewat policy Laravel; tidak ada tabel hak akses yang dapat diatur.
- [ ] Menu yang tidak berlaku untuk suatu peran disembunyikan, dan akses langsung kepadanya ditolak.
- [ ] Uji melalui jalur Livewire untuk tiap peran lulus.

Rujukan: spesifikasi DigiSurat di `docs/spesifikasi-digisurat.md`, bagian Panel petugas.
