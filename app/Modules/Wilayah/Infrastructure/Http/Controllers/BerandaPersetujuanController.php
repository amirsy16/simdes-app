<?php

namespace App\Modules\Wilayah\Infrastructure\Http\Controllers;

use App\Modules\Wilayah\Application\LihatPenetuju;
use App\Modules\Wilayah\Domain\Tahap;
use App\Modules\Wilayah\Infrastructure\Model\TautanPersetujuan;
use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;

final class BerandaPersetujuanController extends Controller
{
    public function __construct(private readonly LihatPenetuju $lihatPenetuju) {}

    public function __invoke(string $token): View
    {
        // Token disimpan sebagai hash; token dicabut tidak lagi punya hash.
        $tautan = TautanPersetujuan::query()
            ->where('token_hash', hash('sha256', $token))
            ->firstOrFail();

        $penetuju = $this->lihatPenetuju->penetujuTahap(
            Tahap::from($tautan->tahap),
            $tautan->wilayah_id,
        );

        return view('persetujuan.beranda', ['penetuju' => $penetuju]);
    }
}
