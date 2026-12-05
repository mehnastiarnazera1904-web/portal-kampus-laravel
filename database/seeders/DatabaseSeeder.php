<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Pengumuman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Admin Kemahasiswaan',
                'role'     => 'admin',
                'nim'      => null,
                'password' => Hash::make('admin123'),
            ]
        );

        $lomba = Kategori::firstOrCreate(['nama_kategori' => 'Juara Lomba'], ['warna_badge' => 'amber']);
        $seminar = Kategori::firstOrCreate(['nama_kategori' => 'Seminar & Workshop'], ['warna_badge' => 'blue']);
        $event = Kategori::firstOrCreate(['nama_kategori' => 'Event Kampus'], ['warna_badge' => 'emerald']);
        $akademik = Kategori::firstOrCreate(['nama_kategori' => 'Info Akademik'], ['warna_badge' => 'purple']);

        if (Pengumuman::count() === 0) {
            Pengumuman::create([
                'user_id'        => $admin->id,
                'kategori_id'    => $lomba->id,
                'judul'          => 'Mahasiswa Sistem Informasi Juara 1 Badminton',
                'isi'            => 'Selamat dan apresiasi setinggi-tingginya kepada mahasiswa Program Studi Sistem Informasi atas prestasi gemilang meraih Juara 1 pada Kejuaraan Badminton Antar-Fakultas/Mahasiswa Tingkat Regional 2026.',
                'tanggal_terbit' => now()->toDateString(),
                'status'         => 'Terbit',
            ]);

            Pengumuman::create([
                'user_id'        => $admin->id,
                'kategori_id'    => $lomba->id,
                'judul'          => 'Selamat! Tim Sistem Informasi Raih Juara 1 Lomba UI/UX Nasional 2026',
                'isi'            => 'Tim mahasiswa Program Studi Sistem Informasi berhasil meraih Juara 1 pada kompetisi desain aplikasi tingkat nasional.',
                'tanggal_terbit' => now()->toDateString(),
                'status'         => 'Terbit',
            ]);

            Pengumuman::create([
                'user_id'        => $admin->id,
                'kategori_id'    => $seminar->id,
                'judul'          => 'Seminar Nasional Cloud Computing & AI di Auditorium Kampus',
                'isi'            => 'Terbuka untuk seluruh mahasiswa dengan e-sertifikat resmi. Pendaftaran ditutup 2 hari sebelum acara.',
                'tanggal_terbit' => now()->subDays(1)->toDateString(),
                'status'         => 'Terbit',
            ]);
        }
    }
}