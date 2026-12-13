<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tautan_persetujuan', function (Blueprint $table) {
            $table->id();
            // Simpul wilayah pemilik tautan, sesuai tahapnya (rt, rw, lurah,
            // camat). Satu tautan per penyetuju; integritas id dijaga aplikasi.
            $table->string('tahap');
            $table->unsignedBigInteger('wilayah_id');
            // Token disimpan hanya sebagai hash; tautan ditampilkan sekali.
            $table->string('token_hash')->nullable()->unique();
            $table->timestamp('dicabut_pada')->nullable();
            $table->timestamps();

            $table->unique(['tahap', 'wilayah_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tautan_persetujuan');
    }
};
