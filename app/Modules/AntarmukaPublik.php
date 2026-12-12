<?php

namespace App\Modules;

/**
 * Menandai kelas yang boleh dipanggil modul lain.
 *
 * Modul hanya boleh memakai kelas miliknya sendiri, atau kelas modul lain
 * yang bertanda ini. Kelas tanpa tanda dianggap internal: model Eloquent,
 * repository, halaman Filament, dan sebagainya. Aturan ini diperiksa
 * Larastan; lihat docs/adr/0001-antarmuka-publik-antar-modul.md.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final class AntarmukaPublik {}
