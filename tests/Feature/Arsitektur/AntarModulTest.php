<?php

use Symfony\Component\Process\Process;

/**
 * Menjalankan Larastan dengan cache milik uji aturan antar modul sendiri.
 */
function larastanAntarModul(array $argumen): Process
{
    // Di lingkungan agen, laravel/pao mengganti keluaran Larastan dengan
    // ringkasannya sendiri. Dimatikan supaya uji selalu membaca JSON bawaan.
    // Batas memori naik dari bawaan PHP (128M), karena proses pekerja Larastan
    // bisa kehabisan memori saat cache hasilnya sedang kosong.
    $proses = new Process(
        [PHP_BINARY, 'vendor/bin/phpstan', ...$argumen, '--memory-limit=512M', '--configuration=phpstan/antar-modul.neon', '--no-ansi'],
        base_path(),
        ['PAO_DISABLE' => '1'],
    );
    $proses->setTimeout(120);
    $proses->run();

    return $proses;
}

/*
 * Menjalankan Larastan pada berkas contoh, lalu mengembalikan per berkas
 * kelas modul lain yang disentuh tanpa tanda antarmuka publik.
 */
function pelanggaranAntarModul(): array
{
    // Cache hasil dihapus supaya perubahan pada aturan langsung terlihat. Wadah
    // internal Larastan dibiarkan, karena mahal dibangun ulang.
    array_map('unlink', glob(storage_path('framework/testing/phpstan-antar-modul/resultCache*.php')) ?: []);

    $proses = larastanAntarModul(['analyse', 'phpstan/Fixtures/AntarModul', '--error-format=json', '--no-progress']);

    $laporan = json_decode($proses->getOutput(), true);

    if (! is_array($laporan)) {
        test()->fail("Larastan tidak mengembalikan JSON:\n".$proses->getOutput().$proses->getErrorOutput());
    }

    // Larastan yang berhenti di tengah jalan melaporkan "tidak ada pelanggaran".
    if (($laporan['errors'] ?? []) !== []) {
        test()->fail("Larastan berhenti sebelum selesai:\n".implode("\n", $laporan['errors']));
    }

    $pelanggaran = [];

    foreach ($laporan['files'] ?? [] as $berkas => $pesanPerBerkas) {
        foreach ($pesanPerBerkas['messages'] as $pesan) {
            if (($pesan['identifier'] ?? null) !== 'digisurat.antarModul') {
                continue;
            }

            preg_match('/App\\\\Modules\\\\[\w\\\\]+/', $pesan['message'], $cocok);

            $pelanggaran[basename($berkas)][] = $cocok[0];
        }
    }

    ksort($pelanggaran);

    return array_map(fn (array $kelas) => array_values(array_unique($kelas)), $pelanggaran);
}

/*
 * Berkas contoh disusun meniru pohon sungguhan (app/Modules/...), karena
 * modul sebuah berkas dibaca dari ruang namanya atau dari jalurnya.
 */
it('menolak modul yang menyentuh kelas internal modul lain, tetapi membiarkan antarmuka publik', function () {
    expect(pelanggaranAntarModul())->toBe([
        // Berkas migrasi: tanpa ruang nama, kelas anonim.
        '2026_01_01_000000_buat_tabel_contoh.php' => ['App\Modules\ContohPenerima\Infrastructure\Model\BarangInternal'],
        'PemakaiBentukLain.php' => [
            'App\Modules\ContohPenerima\Domain\BendaInternal',
            'App\Modules\ContohPenerima\Infrastructure\Model\BarangInternal',
        ],
        // Rujukan hanya lewat PHPDoc: nama lengkap dan lewat alias impor.
        'PemakaiDoc.php' => [
            'App\Modules\ContohPenerima\Domain\BendaInternal',
            'App\Modules\ContohPenerima\Infrastructure\Model\BarangInternal',
        ],
        'PemakaiInternal.php' => ['App\Modules\ContohPenerima\Domain\BendaInternal'],
    ]);
});
