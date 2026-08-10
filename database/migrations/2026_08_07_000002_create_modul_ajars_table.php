<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modul_ajars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('materi_id')->nullable()->constrained('materis')->nullOnDelete();
            $table->string('mata_pelajaran')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('penyusun')->nullable();
            $table->string('institusi')->nullable();
            $table->string('tahun_penyusunan')->nullable();
            $table->string('alokasi_waktu')->nullable();
            $table->string('jenjang_sekolah')->nullable();
            $table->longText('kompetensi_awal')->nullable();
            $table->json('profil_pelajar_pancasila')->nullable();
            $table->longText('sarana_prasarana')->nullable();
            $table->longText('target_peserta_didik')->nullable();
            $table->longText('tujuan_pembelajaran')->nullable();
            $table->longText('kegiatan_pembelajaran')->nullable();
            $table->longText('asesmen')->nullable();
            $table->longText('pengayaan_remedial')->nullable();
            $table->string('lkpd_file')->nullable();
            $table->string('link_lampiran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modul_ajars');
    }
};
