<?php

namespace App\Modules\Permohonan\Infrastructure\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        return view('warga.beranda');
    }
}
