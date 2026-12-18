<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Lowongan\Models\Lowongan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 akun admin + 1 akun pelamar
        User::updateOrCreate(
            ['email' => 'admin@jobfinder.test'],
            ['name' => 'Admin JobFinder', 'password' => 'admin12345', 'role' => 'admin']
        );
        User::updateOrCreate(
            ['email' => 'pelamar@jobfinder.test'],
            ['name' => 'Pelamar Contoh', 'password' => 'pelamar12345', 'role' => 'pelamar']
        );

        // Data contoh lowongan (12 data agar pagination 10/halaman terlihat)
        if (Lowongan::count() === 0) {
            $data = [
                ['Staf Administrasi', 'PT Mitra Bandung Sejahtera', 'Soreang', 4200000],
                ['Web Developer', 'CV Digital Priangan', 'Dayeuhkolot', 7500000],
                ['Operator Produksi', 'PT Textil Majalaya Jaya', 'Majalaya', 3800000],
                ['Customer Service', 'PT Telekom Bandung Raya', 'Baleendah', 4500000],
                ['Akuntan Junior', 'KAP Priangan Utama', 'Banjaran', 5200000],
                ['Teknisi Listrik', 'PT Energi Cicalengka', 'Cicalengka', 4800000],
                ['Desainer Grafis', 'Studio Kreatif Lembang', 'Margahayu', 5000000],
                ['Sales Executive', 'PT Distribusi Rancaekek', 'Rancaekek', 4300000],
                ['Guru Les Matematika', 'Bimbel Cerdas Ciparay', 'Ciparay', 3500000],
                ['Satpam', 'PT Pengamanan Nusantara', 'Cileunyi', 3900000],
                ['Admin Gudang', 'PT Logistik Katapang', 'Katapang', 4100000],
                ['Quality Control', 'PT Garmen Bojongsoang', 'Bojongsoang', 4600000],
            ];

            foreach ($data as [$posisi, $perusahaan, $lokasi, $gaji]) {
                Lowongan::create([
                    'posisi' => $posisi,
                    'perusahaan' => $perusahaan,
                    'lokasi_kerja' => $lokasi.', Kabupaten Bandung',
                    'deskripsi' => "Dibutuhkan {$posisi} di {$perusahaan}. Jujur, disiplin, dan mampu bekerja dalam tim.",
                    'gaji' => $gaji,
                ]);
            }
        }
    }
}