<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lingkup staf kelurahan: null berarti semua kelurahan (staf kecamatan
        // dan admin kecamatan).
        Schema::table('pengguna', function (Blueprint $table) {
            $table->foreignId('kelurahan_id')->nullable()->constrained('kelurahan');
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelurahan_id');
        });
    }
};
