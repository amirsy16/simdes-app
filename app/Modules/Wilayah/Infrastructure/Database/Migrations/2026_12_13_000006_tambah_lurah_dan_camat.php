<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelurahan', function (Blueprint $table) {
            $table->string('nama_lurah')->nullable();
            $table->string('nomor_wa_lurah')->nullable();
        });

        Schema::table('kecamatan', function (Blueprint $table) {
            $table->string('nama_camat')->nullable();
            $table->string('nomor_wa_camat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('kelurahan', function (Blueprint $table) {
            $table->dropColumn(['nama_lurah', 'nomor_wa_lurah']);
        });

        Schema::table('kecamatan', function (Blueprint $table) {
            $table->dropColumn(['nama_camat', 'nomor_wa_camat']);
        });
    }
};
