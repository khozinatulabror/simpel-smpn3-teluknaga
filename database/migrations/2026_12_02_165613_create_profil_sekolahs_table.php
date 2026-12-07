<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_sekolahs', function (Blueprint $table) {
            $table->id();

            // Identitas Sekolah
            $table->string('nama_sekolah');
            $table->string('npsn')->nullable();
            $table->string('status_sekolah')->nullable();
            $table->string('jenjang')->nullable();
            $table->text('alamat')->nullable();

            // Sejarah, Visi, dan Misi
            $table->longText('sejarah')->nullable();
            $table->text('visi')->nullable();
            $table->longText('misi')->nullable();

            // Kontak Sekolah
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();

            // Foto Sekolah
            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_sekolahs');
    }
};
