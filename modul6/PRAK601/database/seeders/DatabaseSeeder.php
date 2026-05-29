<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\Experience;
use App\Models\Profile;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $profile = Profile::create([
            'nama' => 'Muhammad Ibnu Sina',
            'nim' => '2410817210024',
            'asal_prodi' => 'Teknologi Informasi',
            'hobi' => 'Jogging',
            'skill' => 'PHP, Python, Java, Editing Video',
            'gambar' => 'pp.jpg'
        ]);

        Experience::create([
            'profile_id' => $profile->id,
            'judul' => 'Workshop Cyber Security',
            'deskripsi' => 'Di Workshop Cyber Security ini kami memecahkan tantangan keamanan siber dan menganalisis celah web server menggunakan inspeksi network tab dan command line curl.',
            'waktu' => '13 Mei 2026',
            'gambar' => 'ws.jpg',
            'kesan' => 'Sangat seru! Melatih kemampuan problem solving tingkat tinggi dan memberikan pemahaman yang jauh lebih dalam tentang struktur jaringan HTTP.'
        ]);

        Experience::create([
            'profile_id' => $profile->id,
            'judul' => 'Perkuliahan Kelas Agama',
            'deskripsi' => 'Mengikuti sesi perkuliahan dan diskusi mendalam mengenai konsep Masyarakat Madani (Civil Society) bersama dosen di ruang kelas.',
            'waktu' => '27 November 2025',
            'gambar' => 'kelas.jpg',
            'kesan' => 'Memberikan wawasan baru yang berharga tentang pentingnya etika sosial dan peran mahasiswa dalam membangun lingkungan masyarakat yang lebih baik.'
        ]);

        Experience::create([
            'profile_id' => $profile->id,
            'judul' => 'Praktikum JARKOMDAT',
            'deskripsi' => 'Belajar langsung cara melakukan splicing (penyambungan) kabel fiber optik menggunakan alat khusus (Splicer) bersama instruktur profesional.',
            'waktu' => '25 Desember 2025',
            'gambar' => 'prak.jpg',
            'kesan' => 'Pengalaman praktis yang luar biasa karena akhirnya bisa mencoba langsung menggunakan alat standar industri yang benar-benar dipakai di lapangan.'
        ]);

        Experience::create([
            'profile_id' => $profile->id,
            'judul' => 'Ruangan Bersama',
            'deskripsi' => 'Menghabiskan waktu menunggu untuk Mata Kuliah selanjutnya.',
            'waktu' => '25 Mei 2026',
            'gambar' => 'rb.jpg',
            'kesan' => 'Sangat menyegarkan pikiran berisitirahat dari Mata Kuliah sebelumnya.'
        ]);
    }
}
