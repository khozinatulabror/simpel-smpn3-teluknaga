<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('layanan_administrasi', function (Blueprint $table) {
        $table->id();
        $table->string('nama_layanan');
        $table->string('slug')->unique();
        $table->string('kategori');
        $table->text('deskripsi');
        $table->text('persyaratan');
        $table->text('prosedur');
        $table->string('waktu_pengerjaan');
        $table->string('jam_pelayanan');
        $table->string('gambar');
        $table->boolean('aktif')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_administrasi');
    }
};
