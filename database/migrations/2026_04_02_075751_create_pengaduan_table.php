<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket')->unique();
            $table->enum('kategori', [
                'kualitas makanan',
                'keterlambatan',
                'porsi',
                'higienitas',
                'lainnya'
            ]);
            $table->string('nama_pelapor')->nullable();
            $table->string('kontak')->nullable();
            $table->text('isi_pengaduan');
            $table->string('foto')->nullable();
            $table->enum('status', [
                'terkirim',
                'dibaca',
                'diproses',
                'selesai'
            ])->default('terkirim');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
