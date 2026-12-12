<?php

use Symfony\Component\Process\Process;

/**
 * Menjalankan Larastan dengan cache milik uji aturan antar modul sendiri.
 */
function larastanAntarModul(array $argumen): Process
{
    // Di lingkungan agen, laravel/pao mengganti keluaran Larastan dengan
    // ringkasannya sendiri. Dimatikan supaya uji selalu membaca JSON bawaan.
    $proses = new Process(
        [PHP_BINARY, 'vendor/bin/phpstan', ...$argumen, '--configuration=phpstan/antar-modul.neon', '--no-ansi'],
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

it('menolak modul yang menyentuh kelas internal modul lain, tetapi membiarkan antarmuka publik', function () {
    expect(pelanggaranAntarModul())->toBe([
        'PemakaiBentukLain.php' => [
            'App\Modules\ContohPenerima\Domain\BendaInternal',
            'App\Modules\ContohPenerima\Infrastructure\Model\BarangInternal',
        ],
        'PemakaiInternal.php' => ['App\Modules\ContohPenerima\Domain\BendaInternal'],
    ]);
});
