<?php

namespace App\Modules\Permohonan\Infrastructure\Http\Controllers;

use App\Modules\Pengguna\Application\LihatIdentitasSitus;
use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;

class BerandaController extends Controller
{
    public function __construct(private readonly LihatIdentitasSitus $lihatIdentitas) {}

    public function __invoke(): View
    {
        $identitas = $this->lihatIdentitas->ambil();

        return view('warga.beranda', [
            'identitas' => $identitas,
            'logoUrl' => $this->lihatIdentitas->urlLogo($identitas),
        ]);
    }
}
