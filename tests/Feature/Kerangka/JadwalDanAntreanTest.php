<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PekerjaanPenandaAntrean implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Cache::put('pekerjaan-penanda-dijalankan', true);
    }
}

it('memproses antrean basis data lewat perintah sekali jalan', function () {
    // phpunit.xml memakai QUEUE_CONNECTION=sync supaya uji lain tidak butuh
    // pekerja antrean. Di sini koneksi database dipilih secara eksplisit
    // karena itulah yang dipakai di penyebaran tanpa proses jangka panjang.
    config(['queue.default' => 'database']);

    PekerjaanPenandaAntrean::dispatch();

    expect(DB::table('jobs')->count())->toBe(1);

    $this->artisan('queue:work', [
        '--stop-when-empty' => true,
        '--max-time' => 10,
        '--sleep' => 0,
    ])->assertExitCode(0);

    expect(DB::table('jobs')->count())->toBe(0)
        ->and(Cache::get('pekerjaan-penanda-dijalankan'))->toBeTrue();
});

/*
 * `schedule:run` menjalankan tiap tugas dalam proses PHP terpisah, jadi yang
 * diperiksa di sini adalah tugas yang akan dijalankannya, bukan hasilnya.
 */
it('menjadwalkan pengurasan antrean tiap menit untuk dijalankan lewat cron', function () {
    $tugas = collect(app(Schedule::class)->dueEvents($this->app))
        ->map(fn (object $event) => ['perintah' => (string) $event->command, 'ekspresi' => $event->expression]);

    // Satu-satunya tugas terjadwal adalah penguras antrean. Ekspresi * * * * *
    // berarti setiap menit; --max-time menjaga tugas berhenti sebelum cron
    // berikutnya menembaknya lagi. Jalur php di depan perintah tergantung
    // mesin, jadi yang disandingkan hanya argumennya.
    expect($tugas)->toHaveCount(1)
        ->and($tugas[0]['ekspresi'])->toBe('* * * * *')
        ->and($tugas[0]['perintah'])->toContain('queue:work --stop-when-empty --max-time=50');
});
