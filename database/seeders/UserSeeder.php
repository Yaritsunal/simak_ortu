<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\AkademikMatkul;
use App\Models\PesanKomunikasi;

class UserSeeder extends Seeder
{
    public function run(): void
    {
       $admin = User::create([
            'name' => 'Aris (Admin Prodi)',
            'email' => 'admin@simak.test',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);
        $dosen = User::create([
            'name' => 'Dr. Hendra Wijaya, M.Kom.',
            'email' => 'dosen@simak.test',
            'role' => 'dosen',
            'password' => Hash::make('password123'),
        ]);

        $ortu = User::create([
            'name' => 'Bpk. Budi Santoso',
            'email' => 'ortu@simak.test',
            'role' => 'orang_tua',
            'password' => Hash::make('password123'),
        ]);

        $mhsUser = User::create([
            'name' => 'Raka Pratama',
            'email' => 'mahasiswa@simak.test',
            'role' => 'mahasiswa',
            'password' => Hash::make('password123'),
        ]);

        $mhs = Mahasiswa::create([
            'user_id' => $mhsUser->id,
            'orang_tua_id' => $ortu->id,
            'dosen_wali_id' => $dosen->id,
            'nim' => '2310511042',
            'prodi' => 'S1 Teknik Informatika',
            'angkatan' => '2023',
            'semester' => 5,
            'ipk' => 3.78,
            'total_sks' => 96,
            'status_ukt' => 'Lunas (Semester 5)',
            'no_hp' => '0812-3456-7890',
        ]);

        AkademikMatkul::create([
            'mahasiswa_id' => $mhs->id,
            'dosen_id' => $dosen->id,
            'kode_mk' => 'IF501',
            'nama_mk' => 'Rekayasa Perangkat Lunak',
            'sks' => 3,
            'jadwal' => 'Senin, 08:00 - 10:30',
            'ruang' => 'Lab RPL 1',
            'kehadiran' => 100,
            'nilai_uts' => 88,
        ]);

        AkademikMatkul::create([
            'mahasiswa_id' => $mhs->id,
            'dosen_id' => $dosen->id,
            'kode_mk' => 'IF503',
            'nama_mk' => 'Kecerdasan Buatan',
            'sks' => 3,
            'jadwal' => 'Rabu, 13:00 - 15:30',
            'ruang' => 'R. Teori 302',
            'kehadiran' => 86,
            'nilai_uts' => 78,
        ]);

        PesanKomunikasi::create([
            'mahasiswa_id' => $mhs->id,
            'pengirim_id' => $dosen->id,
            'isi_pesan' => 'Selamat pagi Bapak/Ibu, progres kuliah Raka semester 5 sangat baik. Mohon tetap diingatkan untuk menjaga presensi di mata kuliah Kecerdasan Buatan.',
        ]);
    }
}