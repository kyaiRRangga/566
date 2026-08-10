<?php

namespace Database\Seeders;

use App\Models\HasilQuiz;
use App\Models\Materi;
use App\Models\ModulAjar;
use App\Models\PengumpulanTugas;
use App\Models\PertanyaanQuiz;
use App\Models\Pertemuan;
use App\Models\Presensi;
use App\Models\Quiz;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@lms.test'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
            ]
        );

        $guru = User::firstOrCreate(
            ['email' => 'guru@lms.test'],
            [
                'name' => 'Bapak Guru',
                'password' => 'password',
                'role' => User::ROLE_GURU,
            ]
        );

        $siswa1 = User::firstOrCreate(
            ['email' => 'siswa1@lms.test'],
            [
                'name' => 'Siswa Satu',
                'password' => 'password',
                'role' => User::ROLE_SISWA,
            ]
        );

        $siswa2 = User::firstOrCreate(
            ['email' => 'siswa2@lms.test'],
            [
                'name' => 'Siswa Dua',
                'password' => 'password',
                'role' => User::ROLE_SISWA,
            ]
        );

        $materi = Materi::create([
            'guru_id' => $guru->id,
            'judul' => 'Materi Dasar Algoritma',
            'konten' => '<p>Algoritma adalah langkah-langkah sistematis untuk menyelesaikan masalah.</p>',
            'lampiran_link' => null,
        ]);

        ModulAjar::create([
            'guru_id' => $guru->id,
            'materi_id' => $materi->id,
            'mata_pelajaran' => 'Informatika',
            'jurusan' => 'RPL',
            'penyusun' => $guru->name,
            'institusi' => 'SMK Nusantara',
            'tahun_penyusunan' => '2026',
            'alokasi_waktu' => '2 x 45 Menit',
            'jenjang_sekolah' => 'SMK/Fase F',
            'kompetensi_awal' => 'Peserta didik memahami konsep dasar komputer.',
            'profil_pelajar_pancasila' => ['Bernalar Kritis', 'Kreatif', 'Gotong Royong'],
            'sarana_prasarana' => 'Lab Komputer, LCD Proyektor, Jaringan Internet',
            'target_peserta_didik' => 'Peserta didik reguler/tipikal',
            'tujuan_pembelajaran' => '<p>Peserta didik mampu menjelaskan konsep algoritma.</p>',
            'kegiatan_pembelajaran' => '<p>Kegiatan pendahuluan, inti, dan penutup.</p>',
            'asesmen' => '<p>Asesmen formatif dan sumatif.</p>',
            'pengayaan_remedial' => '<p>Remedial bagi peserta didik yang belum tuntas.</p>',
        ]);

        $tugas = Tugas::create([
            'guru_id' => $guru->id,
            'judul' => 'Tugas 1: Membuat Flowchart',
            'deskripsi' => 'Buat flowchart dari algoritma sederhana.',
            'link_gdrive' => null,
            'instruksi_pengumpulan' => '<p>Kumpulkan melalui tautan Google Drive.</p>',
        ]);

        PengumpulanTugas::create([
            'tugas_id' => $tugas->id,
            'siswa_id' => $siswa1->id,
            'status_validasi' => PengumpulanTugas::STATUS_MENUNGGU,
            'komentar_siswa' => 'Mohon dicek, terima kasih.',
            'link_gdrive' => null,
        ]);

        $pertemuan = Pertemuan::create([
            'guru_id' => $guru->id,
            'judul' => 'Pertemuan 1: Pengenalan Algoritma',
            'waktu_mulai' => now(),
            'is_open' => true,
            'deskripsi' => 'Sesi pertama mata pelajaran Informatika.',
        ]);

        Presensi::create([
            'pertemuan_id' => $pertemuan->id,
            'siswa_id' => $siswa1->id,
            'status' => Presensi::STATUS_HADIR,
        ]);

        $quiz = Quiz::create([
            'guru_id' => $guru->id,
            'judul' => 'Quiz 1: Logika Dasar',
        ]);

        PertanyaanQuiz::create([
            'quiz_id' => $quiz->id,
            'pertanyaan' => '<p>Apa yang dimaksud dengan algoritma?</p>',
            'opsi_a' => 'Kumpulan data',
            'opsi_b' => 'Langkah-langkah sistematis',
            'opsi_c' => 'Bahasa pemrograman',
            'opsi_d' => 'Perangkat keras',
            'jawaban_benar' => 'b',
        ]);

        HasilQuiz::create([
            'quiz_id' => $quiz->id,
            'siswa_id' => $siswa1->id,
            'skor' => 100,
        ]);
    }
}
