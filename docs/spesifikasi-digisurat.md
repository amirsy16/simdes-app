# DigiSurat — Spesifikasi

- **Nama produk:** DigiSurat (Layanan Surat Kecamatan Alam Barajo)
- **Status:** hasil sesi grill-me 12 Desember 2026, disetujui pengguna. Repo masih kosong; belum ada kode.
- **Bahasa produk:** Bahasa Indonesia, seluruhnya.
- **Sifat:** demo portofolio yang rapi, bukan pemakaian nyata. Isinya hanya layanan surat.

## Problem Statement

Warga Kecamatan Alam Barajo yang butuh surat, misalnya Surat Keterangan Tidak Mampu (SKTM), harus mengerjakannya satu per satu dari rumah ke rumah: ke ketua RT, lalu ketua RW, lalu kantor kelurahan, lalu kecamatan. Setiap pihak menulis atau mengetik ulang data yang sama.

Bagi warga lansia, rantai itu sangat berat. Mereka tidak terbiasa membuka situs; di HP mereka hanya memakai YouTube, Facebook, dan WhatsApp. Mereka tidak tahu nama surat yang mereka butuhkan, hanya tahu tujuannya ("mau berobat", "mau minta bantuan"). Mereka tidak tahu urusannya sudah di mana, dan bila ditolak mereka harus mengulang dari awal tanpa tahu apa yang salah. Anak atau keluarga yang ingin membantu dari jauh tidak punya jalan, karena tidak ada alur digital.

Bagi ketua RT, ketua RW, lurah, dan camat, pengantar datang dalam bentuk kertas dan dicatat manual, sehingga sulit dilacak dan mudah tertinggal. Pihak luar yang menerima surat, misalnya rumah sakit, tidak punya cara cepat memastikan surat itu asli.

## Solution

DigiSurat adalah satu situs milik kecamatan yang memindahkan seluruh rantai surat ke HP, tanpa akun bagi warga maupun para penyetuju.

- **Warga mulai dari tujuan, bukan dari nama surat.** Mereka memilih gambar tujuan (berobat, bantuan, usaha, melamar kerja, menikah), dan DigiSurat menyarankan surat yang tepat. Setiap layar hanya berisi satu pertanyaan besar dengan tombol besar, dan bisa dibacakan dengan suara.
- **Tanpa akun, tanpa unggah berkas.** Warga cukup mengetik NIK dan tanggal lahir; sisanya terisi dari data penduduk. Anak, keluarga, atau pendamping bisa mengerjakannya di HP mereka sendiri.
- **Semua penyetuju memutuskan dari WhatsApp.** Ketua RT, ketua RW, lurah, dan camat menerima tautan, menekan "Setujui" atau "Kembalikan", tanpa login dan tanpa kertas.
- **Petugas kantor tetap memeriksa.** Staf kelurahan dan staf kecamatan memakai satu panel untuk memeriksa, menyiapkan, dan mencetak surat.
- **Surat terbit otomatis** sebagai PDF dengan tanda tangan, stempel, dan QR yang bisa diperiksa siapa pun.

## User Stories

### Warga dan pendamping

1. Sebagai warga lansia, saya ingin membuka DigiSurat lewat tautan WhatsApp tanpa mengetik alamat situs, supaya saya tidak perlu mengenal browser.
2. Sebagai warga, saya ingin memindai kode QR yang terpampang di rumah RT, posyandu, atau kantor untuk membuka DigiSurat, supaya saya bisa mulai tanpa mengetik apa pun.
3. Sebagai warga, saya ingin memasang DigiSurat ke layar utama HP seperti aplikasi, supaya lain kali tinggal menekan ikon.
4. Sebagai warga, saya ingin ditanya sekali apakah mau dibacakan, supaya saya yang kurang lancar membaca tetap bisa mengikuti.
5. Sebagai warga, saya ingin setiap pertanyaan dibacakan dengan suara Bahasa Indonesia, supaya saya tidak salah paham.
6. Sebagai warga, saya ingin mematikan suara kapan saja, supaya tidak mengganggu saat saya di tempat umum.
7. Sebagai warga, saya ingin satu pertanyaan besar per layar dengan tombol besar, supaya saya tidak bingung harus menekan apa.
8. Sebagai warga, saya ingin memilih tujuan saya lewat gambar, supaya saya tidak perlu hafal nama surat.
9. Sebagai warga, saya ingin DigiSurat menyarankan surat yang tepat beserta alasan singkatnya, supaya saya tidak salah mengambil jenis surat.
10. Sebagai warga yang sudah tahu nama suratnya, saya ingin memilih jenis surat langsung dari daftar, supaya lebih cepat.
11. Sebagai warga, saya ingin cukup mengetik NIK dan tanggal lahir dari KTP, supaya saya tidak mengisi formulir panjang.
12. Sebagai warga, saya ingin data saya terisi otomatis setelah NIK dikenali, supaya saya tidak mengetik ulang.
13. Sebagai warga, saya ingin memastikan "Apakah ini Anda?" sebelum lanjut, supaya surat tidak dibuat untuk orang lain.
14. Sebagai warga, saya ingin nama saya tampil tersamar sampai identitas saya dipastikan, supaya orang di sekitar saya tidak melihat data pribadi saya.
15. Sebagai warga, saya ingin menjawab pertanyaan surat dengan menekan tombol pilihan, supaya saya tidak perlu mengetik.
16. Sebagai warga, saya ingin mengetik nomor WhatsApp untuk menerima kabar, supaya saya diberi tahu perkembangannya.
17. Sebagai pendamping (anak, keluarga, atau kader), saya ingin mengajukan surat untuk orang lain lewat HP saya tanpa akun khusus, supaya saya bisa membantu dari jauh.
18. Sebagai pendamping, saya ingin memasukkan nomor WhatsApp saya sendiri sebagai kontak kabar, supaya warga yang tidak punya WhatsApp tetap terlayani.
19. Sebagai warga, saya ingin melihat ringkasan jawaban sebelum mengirim, supaya saya bisa memperbaiki yang salah.
20. Sebagai warga, saya ingin tombol "Kembali" yang warnanya selalu sama untuk memperbaiki jawaban sebelumnya, supaya saya tidak takut salah.
21. Sebagai warga, saya ingin menerima "struk" bergambar berisi nomor permohonan, QR, dan tahapan setelah mengirim, supaya saya punya bukti dan tahu apa yang terjadi berikutnya.
22. Sebagai warga, saya ingin menyimpan struk sebagai gambar atau membagikannya ke WhatsApp, supaya keluarga saya bisa ikut memantau.
23. Sebagai warga, saya ingin menerima pesan WhatsApp saat permohonan saya diterima, supaya saya yakin permohonan sudah masuk.
24. Sebagai warga, saya ingin melihat posisi permohonan saya sebagai gambar tahapan yang mudah dipahami, supaya saya tahu urusan saya ada di mana.
25. Sebagai warga, saya ingin memeriksa status lewat halaman "Cek Status" dengan NIK dan tanggal lahir, supaya saya tetap bisa memantau bila tautannya hilang.
26. Sebagai warga, saya ingin membuka halaman status lewat QR pada struk, supaya saya tidak perlu mengetik apa pun.
27. Sebagai warga, saya ingin diberi tahu alasan yang jelas bila permohonan saya dikembalikan, supaya saya tahu apa yang harus diperbaiki.
28. Sebagai warga, saya ingin memperbaiki hanya bagian yang salah lalu mengirim ulang tanpa mengetik ulang, supaya saya tidak mulai dari nol.
29. Sebagai warga, saya ingin melihat keterangan "sedang dibantu petugas" bila RT atau RW lambat merespons, supaya saya tidak menunggu tanpa kepastian.
30. Sebagai warga, saya ingin permohonan yang tidak ditanggapi RT atau RW dalam dua hari otomatis ditangani petugas kelurahan, supaya saya tidak menunggu tanpa batas.
31. Sebagai warga, saya ingin membatalkan permohonan sendiri sebelum surat diterbitkan, supaya permohonan yang salah tidak diteruskan.
32. Sebagai warga, saya ingin diberi tahu bila permohonan saya dibatalkan petugas beserta alasannya, supaya saya tahu harus berbuat apa.
33. Sebagai warga, saya ingin menerima kabar dan tautan unduh PDF saat surat selesai, supaya saya bisa memperlihatkannya lebih dahulu bila perlu.
34. Sebagai warga, saya ingin tahu di mana dan kapan surat resmi bisa diambil, supaya saya tidak datang dua kali.
35. Sebagai warga, saya ingin menekan satu tombol "Bantuan" di setiap layar, supaya saya bisa menelepon kantor atau chat petugas saat bingung.
36. Sebagai warga yang biasa memakai YouTube, saya ingin menonton video panduan singkat dari tombol Bantuan, supaya saya bisa meniru langkahnya.
37. Sebagai warga, saya ingin halaman tetap ringan dan cepat terbuka di HP murah dengan sinyal lemah, supaya saya tidak gagal di tengah jalan.
38. Sebagai warga, saya ingin halaman yang sudah dibuka tetap terbuka saat sinyal hilang, supaya saya tidak kehilangan apa yang sedang saya kerjakan.
39. Sebagai warga, saya ingin huruf dan tombol besar serta warna yang konsisten (hijau untuk lanjut, merah untuk kembali), supaya saya yakin tombol mana yang aman ditekan.
40. Sebagai warga yang NIK-nya tidak ditemukan, saya ingin diberi tahu cara mendaftarkan data ke kelurahan, supaya saya tahu langkah berikutnya.
41. Sebagai warga, saya ingin data saya tidak tampil bila tanggal lahir yang saya ketik salah, supaya orang lain tidak bisa melihat data saya hanya dengan mengetahui NIK.

### Ketua RT dan ketua RW

42. Sebagai ketua RT, saya ingin menerima WhatsApp saat ada permohonan baru untuk warga RT saya, supaya saya tidak menunggu warga datang ke rumah.
43. Sebagai ketua RT, saya ingin membuka permohonan lewat tautan di WhatsApp tanpa nama pengguna dan kata sandi, supaya saya tidak perlu mengingat akun.
44. Sebagai ketua RT, saya ingin melihat data warga, jenis surat, dan keperluannya dalam satu layar, supaya saya bisa memastikan benar warga RT saya.
45. Sebagai ketua RT, saya ingin menekan satu tombol besar "Setujui" atau "Kembalikan", supaya keputusan saya selesai dalam hitungan detik.
46. Sebagai ketua RT, saya ingin memilih alasan pengembalian dari daftar tanpa mengetik, supaya saya bisa memberi alasan yang jelas dengan mudah.
47. Sebagai ketua RT, saya ingin diminta konfirmasi sebelum keputusan terkirim, supaya saya tidak salah tekan.
48. Sebagai ketua RT, saya ingin melihat daftar semua permohonan yang menunggu saya di satu halaman, supaya saya bisa memprosesnya sekaligus.
49. Sebagai ketua RT, saya ingin menerima pengingat bila saya belum memproses permohonan selama satu hari, supaya warga tidak menunggu terlalu lama.
50. Sebagai ketua RT, saya ingin keputusan saya tercatat otomatis sebagai jejak digital, supaya saya tidak perlu menulis surat pengantar kertas.
51. Sebagai ketua RW, saya ingin permohonan baru muncul di saya hanya setelah RT menyetujui, supaya saya tidak memeriksa permohonan yang belum lengkap.
52. Sebagai ketua RW, saya ingin tahu bahwa RT sudah menyetujui beserta waktunya, supaya saya yakin pengantar RT sah.
53. Sebagai ketua RW, saya ingin menerima WhatsApp berisi tautan persetujuan, supaya saya bisa memutuskan dari rumah.
54. Sebagai ketua RT atau RW, saya ingin keputusan saya tercantum di surat akhir, supaya peran saya tetap terlihat.
55. Sebagai ketua RT atau RW yang tidak bisa memakai HP, saya ingin persetujuan saya dicatat petugas kelurahan atas nama saya, supaya warga wilayah saya tetap terlayani.
56. Sebagai ketua RT atau RW, saya ingin melihat kembali permohonan yang pernah saya proses, supaya saya bisa menjawab bila ditanya warga.

### Lurah dan camat

57. Sebagai lurah, saya ingin menerima WhatsApp saat ada permohonan yang sudah diperiksa staf dan menunggu persetujuan saya, supaya saya bisa memutuskan dari mana saja.
58. Sebagai lurah, saya ingin membuka tautan tanpa login, supaya saya tidak terbebani kata sandi.
59. Sebagai lurah, saya ingin melihat draf surat, data warga, jejak persetujuan RT dan RW, serta hasil pemeriksaan staf dalam satu layar, supaya saya memutuskan dengan yakin.
60. Sebagai lurah, saya ingin surat terbit otomatis dengan tanda tangan dan stempel saya setelah saya menekan "Setujui", supaya tidak ada pengetikan ulang.
61. Sebagai lurah, saya ingin mengembalikan permohonan ke petugas atau ke warga dengan alasan, supaya kesalahan diperbaiki sebelum surat terbit.
62. Sebagai lurah, saya ingin melihat daftar semua permohonan yang menunggu saya, supaya tidak ada yang terlewat.
63. Sebagai lurah, saya ingin menerima pengingat bila ada permohonan yang menunggu saya lebih dari satu hari, supaya pelayanan tidak macet di saya.
64. Sebagai camat, saya ingin menerima WhatsApp untuk permohonan yang memerlukan tanda tangan saya setelah diperiksa staf kecamatan, supaya saya bisa menyetujui dari HP.
65. Sebagai camat, saya ingin melihat surat kelurahan yang menjadi dasarnya, supaya saya yakin persyaratannya lengkap.
66. Sebagai camat, saya ingin menyetujui atau mengembalikan dari satu layar tanpa login, supaya keputusan cepat.
67. Sebagai camat, saya ingin surat kecamatan terbit otomatis dengan tanda tangan dan stempel saya setelah saya menyetujui, supaya tidak ada langkah manual.
68. Sebagai lurah atau camat, saya ingin setiap keputusan saya tercatat atas nama saya beserta waktunya, supaya akuntabilitasnya jelas.
69. Sebagai lurah atau camat, saya ingin tautan persetujuan saya bersifat pribadi dan dicabut saat saya diganti, supaya tidak dipakai orang lain.

### Staf kelurahan

70. Sebagai staf kelurahan, saya ingin melihat antrean permohonan kelurahan saya di beranda panel, supaya saya tahu apa yang harus dikerjakan.
71. Sebagai staf kelurahan, saya ingin permohonan masuk ke antrean saya setelah RW menyetujui, supaya saya tidak memeriksa permohonan yang belum lengkap.
72. Sebagai staf kelurahan, saya ingin melihat data warga, jawaban, dan jejak persetujuan dalam satu layar, supaya pemeriksaan cepat.
73. Sebagai staf kelurahan, saya ingin memperbaiki kesalahan kecil pada isian surat, supaya warga tidak perlu mengulang.
74. Sebagai staf kelurahan, saya ingin melihat pratinjau draf surat sebelum diteruskan ke lurah, supaya saya yakin isinya benar.
75. Sebagai staf kelurahan, saya ingin meneruskan permohonan ke lurah dengan satu tombol, supaya lurah segera menerima kabar.
76. Sebagai staf kelurahan, saya ingin mengembalikan permohonan ke warga dengan alasan bawaan, supaya warga memperbaiki isianya.
77. Sebagai staf kelurahan, saya ingin melihat tanda "terlambat" pada permohonan yang tidak ditanggapi RT atau RW selama dua hari, supaya saya bisa menghubungi mereka.
78. Sebagai staf kelurahan, saya ingin mencatat persetujuan atau pengembalian atas nama ketua RT atau RW yang tidak bisa memakai HP, supaya permohonan tetap berjalan.
79. Sebagai staf kelurahan, saya ingin catatan "atas nama" ditandai jelas di jejak, supaya tidak dianggap keputusan langsung RT atau RW.
80. Sebagai staf kelurahan, saya ingin mencetak surat resmi setelah diterbitkan, supaya siap diserahkan kepada warga.
81. Sebagai staf kelurahan, saya ingin menandai surat "sudah diserahkan" setelah mencocokkan KTP, supaya status permohonan selesai.
82. Sebagai staf kelurahan, saya ingin mengimpor data penduduk dengan mengunggah Excel atau CSV, supaya ribuan warga tidak dimasukkan satu per satu.
83. Sebagai staf kelurahan, saya ingin melihat laporan baris yang gagal saat impor beserta alasannya, supaya saya bisa memperbaiki dan mengunggah ulang.
84. Sebagai staf kelurahan, saya ingin menambah atau mengubah data satu warga melalui formulir, supaya data tetap mutakhir.
85. Sebagai staf kelurahan, saya ingin mencari warga berdasarkan NIK atau nama, supaya saya cepat menemukan data saat warga datang.
86. Sebagai staf kelurahan, saya ingin hanya melihat dan memproses kelurahan saya sendiri, supaya saya tidak salah mengubah data kelurahan lain.
87. Sebagai staf kelurahan, saya ingin membatalkan permohonan dengan alasan bila permohonan tidak dapat diproses, supaya warga diberi tahu lewat WhatsApp.
88. Sebagai staf kelurahan, saya ingin melihat jejak lengkap setiap permohonan, supaya saya bisa menjawab pertanyaan warga.

### Staf kecamatan

89. Sebagai staf kecamatan, saya ingin melihat antrean permohonan yang menunggu pemeriksaan kecamatan, supaya saya bisa memproses surat yang memerlukan tanda tangan camat.
90. Sebagai staf kecamatan, saya ingin melihat surat kelurahan yang menjadi dasar permohonan, supaya pemeriksaan sesuai ketentuan.
91. Sebagai staf kecamatan, saya ingin meneruskan permohonan ke camat dengan satu tombol, supaya camat menerima kabar.
92. Sebagai staf kecamatan, saya ingin mengembalikan permohonan ke petugas kelurahan atau ke warga dengan alasan, supaya kekurangannya diperbaiki.
93. Sebagai staf kecamatan, saya ingin mencetak surat kecamatan dan menandainya "sudah diserahkan", supaya warga menerima surat resmi.
94. Sebagai staf kecamatan, saya ingin melihat rekap permohonan semua kelurahan (masuk, selesai, terlambat), supaya kecamatan bisa memantau pelayanan.
95. Sebagai staf kecamatan, saya ingin melihat daftar permohonan terlambat di semua kelurahan, supaya bisa ditindaklanjuti.
96. Sebagai staf kecamatan, saya ingin mencetak poster QR DigiSurat untuk dibagikan ke kelurahan dan RT, supaya warga tahu cara masuk.
97. Sebagai staf kecamatan, saya ingin mengimpor data penduduk untuk kelurahan mana pun, supaya pelayanan tidak berhenti bila kelurahan belum mengimpor.

### Admin kecamatan

98. Sebagai admin kecamatan, saya ingin mengelola data wilayah (kelurahan, RW, RT) beserta nama dan nomor WhatsApp ketuanya, supaya tautan persetujuan sampai ke orang yang tepat.
99. Sebagai admin kecamatan, saya ingin mengganti ketua RT, ketua RW, lurah, atau camat dan mencabut tautan lama, supaya bekas pejabat tidak bisa memutuskan lagi.
100. Sebagai admin kecamatan, saya ingin mengatur rantai tiap jenis surat (berhenti di lurah atau lanjut ke camat), supaya alur menyesuaikan ketentuan.
101. Sebagai admin kecamatan, saya ingin mengatur pertanyaan tiap jenis surat dan pilihan jawabannya, supaya isian warga bisa disesuaikan tanpa programmer.
102. Sebagai admin kecamatan, saya ingin mengatur pemetaan tujuan ke jenis surat, supaya saran surat tetap tepat.
103. Sebagai admin kecamatan, saya ingin mengelola kop surat, pejabat bertanda tangan, gambar tanda tangan, dan stempel tiap kelurahan dan kecamatan, supaya surat tercetak benar.
104. Sebagai admin kecamatan, saya ingin mengatur format nomor surat per wilayah dan jenis, supaya penomoran sesuai kantor.
105. Sebagai admin kecamatan, saya ingin mengelola daftar alasan bawaan pengembalian, supaya bahasanya mudah dipahami warga.
106. Sebagai admin kecamatan, saya ingin mengatur isi tombol Bantuan (telepon kantor, WhatsApp petugas, tautan video panduan), supaya warga diarahkan ke yang benar.
107. Sebagai admin kecamatan, saya ingin mengelola akun petugas dan perannya, supaya hanya orang yang berhak masuk panel.
108. Sebagai admin kecamatan, saya ingin mengatur ulang kata sandi petugas, supaya akun yang lupa kata sandi bisa dipakai lagi.
109. Sebagai admin kecamatan, saya ingin melihat semua permohonan dari semua kelurahan, supaya saya bisa membantu mencari bila warga bertanya.
110. Sebagai admin kecamatan, saya ingin melihat "Kotak Keluar" berisi semua notifikasi yang seharusnya terkirim, supaya saya bisa memeriksa isinya dan membuka tautannya.
111. Sebagai admin kecamatan, saya ingin mengunggah logo dan mengatur identitas situs, supaya tampilan sesuai identitas DigiSurat.

### Pihak luar

112. Sebagai petugas rumah sakit atau instansi penerima surat, saya ingin memindai QR pada surat untuk memastikan surat asli, supaya saya tidak menerima surat palsu.
113. Sebagai pemindai QR, saya ingin halaman verifikasi hanya menampilkan nomor, tanggal, jenis surat, dan nama tersamar, supaya data pribadi warga tidak terbongkar.

### Pemilik demo

114. Sebagai pemilik demo, saya ingin satu perintah yang menyiapkan seluruh data contoh (5 kelurahan, 60 RT, sekitar 600 warga, akun tiap peran), supaya demo bisa disiapkan ulang kapan saja.
115. Sebagai pemilik demo, saya ingin semua nomor WhatsApp penyetuju diarahkan ke satu nomor demo lewat konfigurasi, supaya saya bisa membuktikan alur "setujui dari HP" di WhatsApp saya sendiri.
116. Sebagai pemilik demo, saya ingin daftar akun demo terdokumentasi, supaya orang lain bisa mencoba sendiri.
117. Sebagai pemilik demo, saya ingin situs bisa dibuka online dari HP, supaya bisa dipamerkan lewat tautan.
118. Sebagai pemilik demo, saya ingin panel petugas tidak terlihat seperti Filament bawaan (warna, font, logo, halaman login, dan beranda sendiri), supaya tampilannya khas.

## Implementation Decisions

### Tumpukan

- Laravel 13, PHP 8.4, MySQL 8.
- **"Hybrid monolith"**: satu aplikasi Laravel modular. Filament 5 hanya untuk satu panel petugas. Halaman warga dan halaman persetujuan dibuat sendiri dengan Blade, Alpine, dan Tailwind 4, tanpa memuat aset Filament.
- PDF melalui dompdf. Uji memakai Pest.

### Arsitektur: modular monolith

- Enam modul, masing-masing berlapis Domain, Application, Infrastructure, dengan namespace `App\Modules\<Modul>`. Tanpa paket Composer terpisah.
- **Domain**: entitas PHP polos, nilai objek, enum status, dan mesin status rantai persetujuan. Tidak bergantung pada Laravel.
- **Application**: satu kelas use case per aksi. Bergantung pada antarmuka repository dan pada "port" untuk hal di luar aplikasi (pengirim notifikasi, perender PDF dan penanda tangan dokumen, jam).
- **Infrastructure**: Eloquent sebagai implementasi repository, HTTP dan Livewire, Filament, Fonnte, dompdf.
- **Pragmatis**: repository dan pemetaan hanya untuk agregat utama (Penduduk, Permohonan, Surat). Daftar, antrean, dan dashboard boleh membaca Eloquent langsung.
- **Aturan antar modul**: modul hanya boleh memanggil kelas publik modul lain, tidak boleh menyentuh model atau repository internalnya. Efek samping antar modul (misalnya notifikasi) dipicu lewat event domain. Aturan ini dijaga Larastan.

### Modul dan antarmuka publiknya

| Modul | Menyimpan | Yang ditawarkan ke modul lain |
|---|---|---|
| Wilayah | Kecamatan, kelurahan, RW, RT, serta penyetuju tiap wilayah (nama, nomor WhatsApp) | Menemukan wilayah seorang warga; menyebutkan penyetuju untuk suatu tahap |
| Penduduk | Data kependudukan | Mencari warga oleh NIK dan tanggal lahir; impor; ubah data |
| Permohonan | Permohonan, isian, tahapan, jejak | Membuat, mengirim ulang, memutuskan tahap, memeriksa, membatalkan, menandai serah |
| Surat | Jenis surat (rantai, pertanyaan, tujuan), pengaturan kop dan pejabat, dokumen surat | Menerbitkan surat, pratinjau draf, verifikasi QR |
| Notifikasi | Pesan keluar, tautan ajaib | Mengirim kabar; menerbitkan, memeriksa, dan mencabut tautan |
| Pengguna | Akun panel, peran, lingkup kelurahan | Pemeriksaan hak akses (policy); kelola akun |

### Jenis surat versi pertama

| Jenis surat | Rantai | Dokumen yang diterbitkan | Ditanyakan ke warga |
|---|---|---|---|
| Keterangan Tidak Mampu (SKTM) | RT → RW → Periksa kelurahan → Lurah → Periksa kecamatan → Camat | Surat lurah, lalu surat camat | Keperluan; ditujukan kepada |
| Keterangan Domisili | RT → RW → Periksa kelurahan → Lurah | Surat lurah | Keperluan; ditujukan kepada |
| Keterangan Usaha | RT → RW → Periksa kelurahan → Lurah | Surat lurah | Jenis usaha; nama usaha (boleh dikosongkan) |
| Pengantar Berobat | RT → RW → Periksa kelurahan → Lurah | Surat lurah | Untuk siapa; tujuan berobat |
| Keterangan Belum Menikah | RT → RW → Periksa kelurahan → Lurah | Surat lurah | Untuk apa |

- Semua pertanyaan berupa tombol pilihan. Hanya nomor WhatsApp dan catatan tambahan (opsional) yang diketik.
- Rantai, pertanyaan, dan pilihan jawaban disimpan sebagai data dan dapat diubah admin di panel.

**Pemetaan tujuan ke surat**

| Tujuan (gambar) | Surat yang disarankan |
|---|---|
| Berobat | Pengantar Berobat |
| Bantuan (tidak mampu) | SKTM |
| Usaha atau dagang | Keterangan Usaha |
| Melamar kerja | Keterangan Domisili (Belum Menikah sebagai tambahan opsional) |
| Untuk menikah | Keterangan Belum Menikah |
| Sudah tahu nama surat | Daftar lima surat |

### Mesin status permohonan

| Status | Nama untuk warga | Kejadian yang diizinkan | Hasil |
|---|---|---|---|
| `menunggu_rt` | Diperiksa Ketua RT | Disetujui RT / dikembalikan RT | `menunggu_rw` / `perlu_diperbaiki` |
| `menunggu_rw` | Diperiksa Ketua RW | Disetujui RW / dikembalikan RW | `diperiksa_kelurahan` / `perlu_diperbaiki` |
| `diperiksa_kelurahan` | Diperiksa Petugas Kelurahan | Diteruskan staf / dikembalikan ke warga | `menunggu_lurah` / `perlu_diperbaiki` |
| `menunggu_lurah` | Menunggu Persetujuan Lurah | Disetujui lurah / dikembalikan ke staf / dikembalikan ke warga | Surat lurah terbit, lalu `selesai` atau `diperiksa_kecamatan` / `diperiksa_kelurahan` / `perlu_diperbaiki` |
| `diperiksa_kecamatan` | Diperiksa Petugas Kecamatan | Diteruskan staf / dikembalikan ke staf kelurahan / dikembalikan ke warga | `menunggu_camat` / `diperiksa_kelurahan` / `perlu_diperbaiki` |
| `menunggu_camat` | Menunggu Persetujuan Camat | Disetujui camat / dikembalikan ke staf / dikembalikan ke warga | Surat camat terbit, lalu `selesai`; atau `diperiksa_kecamatan` / `perlu_diperbaiki` |
| `perlu_diperbaiki` | Perlu Diperbaiki | Dikirim ulang oleh warga | `menunggu_rt` |
| `selesai` | Surat Siap Diambil | Ditandai sudah diserahkan oleh petugas | `diserahkan` |
| `diserahkan` | Surat Sudah Diambil | Tidak ada | Selesai |
| `dibatalkan` | Dibatalkan | Tidak ada | Selesai |

- Permohonan baru dan permohonan yang dikirim ulang selalu mulai dari `menunggu_rt`.
- Hanya satu tahap yang aktif pada satu waktu, dan hanya penyetuju tahap aktif yang boleh memutuskan.
- Warga dapat membatalkan dari status apa pun sebelum `selesai`. Petugas dapat membatalkan kapan pun sebelum `diserahkan`, dengan alasan.
- Setiap perubahan status menulis satu baris jejak: siapa, kapan, keputusan, alasan, dan sumber keputusan (langsung atau atas nama).
- Permohonan pada tahap penyetuju (RT, RW, lurah, camat) mendapat tanda **terlambat** bila 48 jam tidak diputuskan.

### Identitas warga tanpa akun

- Warga dikenali lewat NIK dan tanggal lahir yang dicocokkan dengan data penduduk.
- Tidak ada data yang ditampilkan sebelum keduanya cocok. Pesan untuk "NIK tidak ditemukan" dan "tanggal lahir salah" dibuat sama.
- Pencarian dibatasi 5 percobaan per 10 menit per perangkat.
- Setelah cocok, layar konfirmasi hanya menampilkan nama tersamar, RT, RW, dan kelurahan.
- Keadaan langkah wizard disimpan di sisi server. Data pribadi tidak ditempatkan di alamat halaman.
- Bila warga masih memiliki permohonan aktif untuk jenis surat yang sama, wizard menampilkan peringatan dan tautan statusnya; warga tetap boleh membuat yang baru.
- Nomor permohonan pendek (8 karakter, tanpa huruf atau angka yang mirip bentuknya) agar mudah dibaca dan disebut lewat telepon.

### Tautan persetujuan

- Setiap penyetuju tanpa akun (ketua RT, ketua RW, lurah, camat) memiliki satu tautan pribadi dengan token acak panjang yang disimpan dalam bentuk hash.
- Tautan membuka "beranda persetujuan": daftar permohonan yang tahap aktifnya sedang berada pada penyetuju tersebut, ditambah riwayat yang sudah diputuskan (hanya-baca).
- Tautan tidak bisa membuka atau memutuskan tahap milik penyetuju lain.
- Setiap keputusan diminta konfirmasi kedua sebelum dikirim.
- Admin dapat mencabut atau mengganti tautan seketika saat penyetuju berganti.
- Bila nomor WhatsApp penyetuju belum terisi, permohonan tetap berjalan: ia muncul di antrean staf dengan tanda "penyetuju belum dapat dihubungi" untuk dicatat atas nama.
- Mengendalikan tautan sama dengan berwenang memutuskan. Untuk pemakaian nyata nanti perlu lapisan tambahan (misalnya kode verifikasi); hal itu di luar cakupan.

### Notifikasi

- Satu port `PengirimNotifikasi` dengan dua implementasi: **Simulasi** (pesan masuk ke Kotak Keluar di panel) dan **Fonnte** (WhatsApp). Mode ditentukan konfigurasi.
- Semua pesan dicatat di Kotak Keluar terlepas dari modenya, lengkap dengan penerima, isi, saluran, dan status.
- Pengiriman lewat antrean. Pesan yang gagal dicoba ulang paling banyak 3 kali.
- Tidak ada pesan WhatsApp untuk staf; staf melihat antrean di panel.

| Kejadian | Penerima pesan |
|---|---|
| Permohonan dibuat atau dikirim ulang | Warga (bukti dan tautan status); ketua RT (tautan persetujuan) |
| 24 jam belum diputuskan | Penyetuju tahap aktif (pengingat) |
| 48 jam belum diputuskan | Warga ("sedang dibantu petugas"); permohonan ditandai terlambat di panel |
| Dikembalikan ke warga | Warga (alasan dan tautan perbaiki) |
| Diteruskan ke lurah atau camat | Lurah atau camat (tautan persetujuan) |
| Surat terbit | Warga (tautan unduh dan keterangan pengambilan) |
| Dibatalkan petugas | Warga (alasan) |

- Pengingat diulang setiap 24 jam setelah pengingat pertama, paling banyak 3 kali.
- Isi pesan singkat dalam bahasa sehari-hari: nama jenis surat, nama warga tersamar, satu tautan, dan satu ajakan bertindak.

### Surat

- **Dua dokumen untuk SKTM.** Surat lurah terbit saat lurah menyetujui. Surat camat terbit saat camat menyetujui, dan mencantumkan nomor serta tanggal surat lurah sebagai dasar.
- Isi surat: kop wilayah, nomor, tanggal, isi sesuai templat Blade, keterangan pengantar RT dan RW beserta tanggal persetujuannya, gambar tanda tangan, nama dan jabatan pejabat, stempel, dan QR verifikasi.
- **Nomor surat** otomatis: diambil dalam transaksi saat penerbitan, unik per wilayah, jenis, dan tahun; urutan mulai lagi tiap tahun. Polanya dapat diatur, termasuk bulan Romawi dan kode wilayah.
- **QR verifikasi** memuat token bertanda tangan. Halaman verifikasi publik hanya menampilkan nomor, tanggal terbit, jenis surat, pejabat penanda tangan, dan nama tersamar.
- Tanda tangan elektronik BSrE tidak diterapkan. Port penanda tangan dokumen disiapkan agar dapat ditukar tanpa mengubah alur.
- Staf dapat melihat pratinjau draf: PDF tanpa nomor dan bergaris "DRAF".
- PDF disimpan di luar akar publik dan diunduh lewat tautan ber-token sementara.

### Panel petugas

- Satu panel Filament 5 di alamat `/panel`. Masuk dengan nama pengguna dan kata sandi, dibatasi jumlah percobaannya.
- Kata sandi diatur ulang oleh admin kecamatan; tidak bergantung pada email.
- Beranda menampilkan kartu antrean: menunggu pemeriksaan, menunggu pejabat, terlambat, dan selesai hari ini. Isinya menyesuaikan peran dan kelurahan akun.
- Tema kustom: palet warna, font, logo, halaman login, dan beranda sendiri, tanpa mengganti kerangka komponen Filament.

| Kemampuan | Staf kelurahan | Staf kecamatan | Admin kecamatan |
|---|---|---|---|
| Antrean dan memproses permohonan | Kelurahan sendiri | Semua kelurahan (pemeriksaan kecamatan) | Melihat semua |
| Mengubah isian surat, pratinjau, teruskan, kembalikan | Ya | Ya (tahap kecamatan) | Tidak |
| Mencatat keputusan atas nama RT atau RW | Ya | Tidak | Tidak |
| Mencetak dan menandai serah surat | Ya (kelurahan) | Ya (kecamatan) | Tidak |
| Penduduk: cari, tambah, ubah, impor | Kelurahan sendiri | Semua kelurahan | Semua kelurahan |
| Wilayah dan penyetuju | Tidak | Tidak | Ya |
| Jenis surat, rantai, pertanyaan, tujuan | Tidak | Tidak | Ya |
| Kop, pejabat, tanda tangan, stempel, format nomor | Tidak | Tidak | Ya |
| Alasan bawaan, isi tombol Bantuan | Tidak | Tidak | Ya |
| Akun petugas, identitas situs | Tidak | Tidak | Ya |
| Kotak Keluar | Tidak | Ya | Ya |
| Poster QR | Tidak | Ya | Ya |
| Rekap semua kelurahan | Tidak | Ya | Ya |

- Hak akses memakai tiga peran tetap dan policy Laravel. Tanpa tabel hak akses yang dapat diatur.
- Pembatasan kelurahan diterapkan pada tingkat query, bukan hanya menyembunyikan menu.
- Impor penduduk memakai kerangka impor bawaan Filament: berjalan di antrean, memeriksa tiap baris, dan menghasilkan berkas laporan baris yang gagal. Baris dengan NIK yang sudah ada memperbarui data yang lama.

### Halaman warga

- **Urutan wizard**: Beranda → tujuan atau jenis surat → NIK dan tanggal lahir → "Apakah ini Anda?" → pertanyaan surat → nomor WhatsApp → ringkasan → kirim → struk.
- **Suara** memakai kemampuan baca suara bawaan HP. Pilihan "Dibacakan" atau "Tidak perlu" diminta sekali dan disimpan di HP. Bila HP tidak punya suara Bahasa Indonesia, tombol suara disembunyikan.
- **Struk** dirender sebagai kartu di layar, dengan tombol "Unduh gambar" dan "Bagikan ke WhatsApp". QR pada struk membuka halaman status lewat tautan ber-token.
- **Cek Status** menerima NIK dan tanggal lahir, atau tautan ber-token dari struk dan WhatsApp.
- **Tombol Bantuan** selalu tampil: telepon kantor, chat WhatsApp petugas, dan video panduan YouTube yang baru dimuat setelah ditekan.
- **PWA**: dapat dipasang ke layar utama; kerangka halaman dan halaman yang pernah dibuka tersimpan agar tetap terbuka tanpa sinyal. Mengirim permohonan tetap membutuhkan sinyal, dan halaman memberi tahu dengan jelas saat sedang luring.
- **Ringan**: halaman warga tidak memuat aset Filament; skrip awal sekecil mungkin (hanya Alpine); ikon berupa SVG kecil.
- **Aksesibilitas**: huruf dasar paling sedikit 18 piksel, tombol tinggi paling sedikit 56 piksel, kontras memadai, satu tombol utama per layar, hijau untuk lanjut dan merah untuk kembali, dan menghormati pengaturan pengurangan gerakan.
- **Arah rupa**: hangat dan ramah, ikon gambar (KTP, rumah, rumah sakit), bahasa sehari-hari.

### Penjadwal dan antrean

- Antrean basis data dan penjadwal dijalankan lewat cron, tanpa proses latar yang berjalan terus. Cocok untuk shared hosting cPanel.
- Tugas terjadwal: pengingat 24 jam, tanda terlambat 48 jam, dan pencobaan ulang notifikasi.
- Zona waktu aplikasi `Asia/Jakarta`.

### Data contoh

- 5 kelurahan nyata: Bagan Pete, Beliung, Kenali Besar, Mayang Mangurai, Rawa Sari. Tiap kelurahan 3 RW, tiap RW 4 RT (60 RT).
- Sekitar 600 warga fiktif (10 per RT). NIK, nama, alamat, nomor WhatsApp, nama ketua, logo, kop, gambar tanda tangan, stempel, alamat kantor, dan tautan video semuanya contoh sampai admin mengunggah yang asli.
- Akun demo untuk admin kecamatan, staf kecamatan, dan staf kelurahan. Daftarnya terdokumentasi di berkas readme proyek.
- Konfigurasi satu nomor WhatsApp demo: bila terisi, semua penyetuju contoh memakai nomor itu, sehingga tautan persetujuan tiba di HP pemilik demo.

### Keamanan dan privasi

- HTTPS, sesi ber-cookie, perlindungan pemalsuan permintaan, pembatasan laju pada pencarian NIK dan masuk panel.
- Token tautan (persetujuan dan status) disimpan dalam bentuk hash.
- Catat log tidak mencatat NIK lengkap.
- Surat dan PDF hanya dapat diunduh oleh warga yang berhak atau petugas yang berhak.

## Testing Decisions

- **Uji yang baik** hanya menguji perilaku yang tampak dari luar: permintaan masuk, lalu respons dan keadaan yang dapat diamati. Uji diberi nama menurut perilakunya, memakai data paling sedikit, dan tidak bergantung pada struktur kelas di dalam.
- **Titik uji utama: HTTP.** Hampir semua perilaku diuji lewat permintaan ke route aplikasi.
  - **Wizard warga**: uji fitur Pest yang mengikuti langkah demi langkah, lalu menegaskan respons, keadaan permohonan di basis data, jejak, dan pesan yang masuk Kotak Keluar.
  - **Tautan persetujuan**: tautan sah membuka halaman keputusan; keputusan mengubah status dan menghasilkan pesan berikutnya; tautan tidak sah atau yang sudah dicabut ditolak; penyetuju tidak bisa memutuskan tahap milik orang lain.
  - **Status, pembatalan, QR, dan unduh PDF**: isi PDF diperiksa dengan pembaca teks PDF.
  - **Panel**: diuji lewat pemanggilan Livewire, jalur yang sama dengan yang dipakai peramban, dengan pengguna dari tiap peran. Menegaskan bahwa staf kelurahan yang satu tidak dapat melihat atau mengubah data kelurahan lain.
  - **Penjadwal**: waktu dimajukan, tugas terjadwal dijalankan, lalu tanda terlambat dan pesannya ditegaskan.
- **Palsuan**: WhatsApp memakai implementasi Simulasi (Kotak Keluar), sehingga tidak memerlukan layanan luar; waktu dikendalikan dengan fungsi perjalanan waktu bawaan.
- **Pelengkap 1**: mesin status diuji langsung dengan tabel lengkap peralihan, yaitu setiap status bertemu setiap kejadian. Di sinilah satu-satunya tempat pengujian menembus di bawah HTTP.
- **Pelengkap 2**: tiga sampai empat perjalanan dijalankan di peramban sungguhan dengan tampilan HP:
  1. Warga: tujuan → NIK → kirim → struk → cek status.
  2. Ketua RT menyetujui lewat tautan, lalu ketua RW.
  3. Staf memeriksa, lurah menyetujui, PDF terunduh.
  4. SKTM sampai ke camat dan menghasilkan dua dokumen.
- Suara tidak diuji otomatis; yang ditegaskan hanya kehadiran tombolnya.
- **Acuan terdahulu**: belum ada, karena repo masih kosong. Uji pertama yang ditulis menjadi pola untuk sisanya.

## Out of Scope

- Pemakaian nyata dan data warga asli.
- Integrasi Dukcapil atau data bansos; verifikasi NIK ke sumber resmi.
- Tanda tangan elektronik BSrE sungguhan (hanya port-nya).
- WhatsApp Cloud API resmi (hanya port-nya).
- Kode verifikasi tambahan pada tautan persetujuan.
- Modul di luar surat: pengaduan, bansos, berita, agenda, profil kecamatan.
- Aplikasi Android atau iOS.
- Jenis surat lain (pengantar nikah dan sebagainya). Arsitekturnya siap menambah, tetapi tidak dibangun.
- Akun panel untuk lurah, camat, ketua RT, dan ketua RW.
- Editor teks surat di panel.
- WhatsApp untuk staf.
- PDF surat pengantar RT atau RW.
- Unggah berkas dari warga.
- Banyak kecamatan (multi-tenant), penagihan, pendaftaran mandiri.
- Alat ukur penelitian: kuesioner dan pencatatan waktu untuk skripsi.
- Suara berupa rekaman, dan bahasa daerah.
- Kebijakan penyimpanan dan penghapusan data jangka panjang.

## Further Notes

### Klarifikasi pengembang

Butir-butir berikut bukan keputusan tegas pengguna. Isinya adalah konsekuensi atau nilai bawaan yang masuk akal, dan perlu ditinjau:

1. Penolakan selalu berbentuk pengembalian yang bisa diperbaiki. Pengakhiran permanen hanya lewat pembatalan oleh warga atau petugas.
2. Lurah dan camat dapat mengembalikan ke dua arah: ke petugas (tanpa warga perlu bertindak) atau ke warga (dengan alasan bawaan).
3. Tanda terlambat 48 jam berlaku untuk semua penyetuju tanpa akun (RT, RW, lurah, camat), bukan hanya RT dan RW.
4. Tautan ajaib: satu token per penyetuju, bukan per tahap. Token berumur panjang, tetapi hanya membuka tahap yang sedang aktif milik penyetuju itu.
5. Kata sandi petugas diatur ulang oleh admin kecamatan, tanpa email.
6. Warga tidak menerima pesan terpisah untuk setiap tahap yang selesai. Pesan warga: diterima, dikembalikan, "sedang dibantu petugas", selesai, dan dibatalkan.
7. Bila nomor WhatsApp penyetuju kosong, permohonan ditandai dan ditangani staf (atas nama).
8. Surat resmi untuk rantai sampai camat diserahkan di kantor kecamatan; sisanya di kantor kelurahan.
9. Warga yang masih punya permohonan aktif untuk jenis surat yang sama diberi peringatan, tetapi boleh melanjutkan.
10. Data kelurahan mengikuti Wikipedia; jumlah RW dan RT bersifat contoh.

### Kriteria selesai untuk demo

1. Warga dapat menyelesaikan wizard dari HP hanya dengan menekan tombol, ditambah mengetik NIK, tanggal lahir, dan nomor WhatsApp.
2. Ketua RT, ketua RW, lurah, dan camat dapat memutuskan lewat tautan dari WhatsApp tanpa login.
3. Permohonan SKTM menghasilkan dua PDF (surat lurah dan surat camat); empat surat lain menghasilkan satu.
4. QR pada surat membuka halaman verifikasi.
5. Permohonan yang dikembalikan dapat diperbaiki dan dikirim ulang tanpa mengetik ulang.
6. Permohonan yang tidak ditanggapi 48 jam ditandai terlambat dan muncul di antrean staf.
7. Staf kelurahan tidak dapat melihat atau mengubah data kelurahan lain.
8. Kotak Keluar memuat setiap pesan yang seharusnya terkirim, dan tautannya bisa dibuka.
9. Panel tidak terlihat seperti Filament bawaan.
10. Satu perintah menyiapkan seluruh data contoh, dan situs dapat dibuka online dari HP.

### Dasar riset

Dikumpulkan agen riset pada 12 Desember 2026 dari halaman resmi. Sebagian baru dilihat sebagai cuplikan mesin pencari dan belum terverifikasi.

- Surat pengantar RT atau RW tidak dihapus. Untuk desa masih tercantum di Permendagri 2/2017; untuk kelurahan diatur SOP setempat. Langkah RT dan RW di dalam aplikasi melampaui sistem sejenis (JAKEVO Jakarta mengunggah pindaian pengantar).
- SKTM tingkat kecamatan membutuhkan pengantar RT atau RW, ditambah SKTM kelurahan, lalu pengesahan camat. Karena itu SKTM menghasilkan dua dokumen.
- WhatsApp Cloud API membebankan biaya per pesan yang diinisiasi sistem. Fonnte tidak resmi dan berisiko diblokir; cukup untuk demo, tidak untuk nomor kecamatan sungguhan.
- Kode QR saja bukan tanda tangan digital. Lurah berstatus PNS sehingga dapat mengikuti TTE BSrE bila nanti diperlukan.

### Kamus istilah

- **Warga**: orang yang dimintakan surat; datanya ada di data penduduk.
- **Pendamping**: anak, keluarga, atau kader yang membantu warga; bukan akun.
- **Permohonan**: satu permintaan surat.
- **Jenis surat**: salah satu dari lima surat, lengkap dengan rantai, pertanyaan, dan templatnya.
- **Tujuan**: gambar pilihan di beranda (berobat, bantuan, usaha, melamar kerja, menikah).
- **Tahap**: satu simpul dalam rantai (RT, RW, Periksa kelurahan, Lurah, Periksa kecamatan, Camat).
- **Penyetuju**: pihak yang memutuskan suatu tahap tanpa akun: ketua RT, ketua RW, lurah, camat.
- **Petugas**: pemakai panel: staf kelurahan, staf kecamatan, admin kecamatan.
- **Alasan bawaan**: alasan pengembalian yang tinggal dipilih.
- **Atas nama**: keputusan penyetuju yang dicatat petugas.
- **Tautan persetujuan**: tautan pribadi ber-token penyetuju.
- **Struk**: kartu bukti setelah mengirim, berisi nomor, QR, dan tahapan.
- **Terlambat**: tanda pada permohonan yang 48 jam tidak diputuskan penyetuju.
- **Kotak Keluar**: catatan semua pesan keluar.
- **Jejak**: riwayat setiap perubahan status.
