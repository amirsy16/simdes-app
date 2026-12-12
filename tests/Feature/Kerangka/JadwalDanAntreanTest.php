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

it('memakai zona waktu Asia/Jakarta', function () {
    expect(config('app.timezone'))->toBe('Asia/Jakarta');
});

it('memproses antrean basis data lewat perintah sekali jalan', function () {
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
        ->map(fn (object $event) => (string) $event->command)
        ->implode("\n");

    expect($tugas)->toContain('queue:work --stop-when-empty');
});
