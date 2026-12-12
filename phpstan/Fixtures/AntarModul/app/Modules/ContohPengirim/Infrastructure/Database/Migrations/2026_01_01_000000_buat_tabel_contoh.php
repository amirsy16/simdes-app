<?php

use App\Modules\ContohPenerima\Infrastructure\Model\BarangInternal;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tanpa ruang nama dan tanpa nama kelas, seperti berkas migrasi pada umumnya.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contoh', function (Blueprint $table): void {
            $table->foreignIdFor(BarangInternal::class)->constrained();
        });
    }
};
