# Antarmuka publik antar modul

DigiSurat adalah modular monolith: enam modul di `app/Modules` (Wilayah, Penduduk, Permohonan, Surat, Notifikasi, Pengguna), masing-masing berlapis `Domain`, `Application`, dan `Infrastructure`. Supaya sebuah modul bisa diubah tanpa menggetarkan modul lain, modul hanya boleh memakai kelas miliknya sendiri atau kelas modul lain yang bertanda `#[AntarmukaPublik]`. Kelas tanpa tanda dianggap internal, termasuk model Eloquent dan repository. Efek samping antar modul (misalnya notifikasi) dipicu lewat event domain, bukan panggilan langsung.

## Consequences

- Yang bertanda `#[AntarmukaPublik]` hanyalah yang memang ditawarkan ke modul lain: use case di `Application`, event domain yang didengar modul lain, serta kosa kata `Domain` yang menjadi tipe kembangan atau parameter use case publik (misalnya `Tahap` dan `Penyetuju` milik modul Wilayah). Penandanya ada di `App\Modules\AntarmukaPublik`.
- Kode di luar modul (`app/Providers`, `routes/`, `config/`, `database/seeders`) boleh menyentuh kelas mana pun. Di sanalah modul-modul dirangkai.
- Aturan ini dijaga Larastan lewat `Digisurat\PhpStan\AntarModulRule` (`vendor/bin/phpstan analyse --memory-limit=512M`), dengan pengenal galat `digisurat.antarModul`. Berkas contoh dan ujinya ada di `phpstan/Fixtures/AntarModul` dan `tests/Feature/Arsitektur/AntarModulTest.php`.
- Pemeriksaan membaca nama kelas dari kode, termasuk yang hanya disebut di PHPDoc. Berkas tanpa ruang nama kelas, misalnya migrasi, ikut diperiksa selama berkasnya ada di `app/Modules/<Modul>/`: modulnya dibaca dari jalur berkas.
- Rujukan lewat string (`app('App\Modules\...')`) dan impor `use function` / `use const` tidak terdeteksi, jadi pakailah `X::class` dan type hint.
