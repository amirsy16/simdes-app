<?php

namespace App\Modules\Permohonan\Infrastructure\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;

class BuatSuratController extends Controller
{
    public function __invoke(): View
    {
        return view('warga.buat-surat');
    }
}
