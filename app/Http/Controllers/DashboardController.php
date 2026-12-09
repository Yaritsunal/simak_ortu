<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\AkademikMatkul;
use App\Models\PesanKomunikasi;

class DashboardController extends Controller
{
    // 1. ADMIN (KELOLA AKUN USER + MONITORING DATA AKADEMIK)
    public function admin()
    {
        return view('dashboard', [
            'role'         => 'admin',
            'judul'        => 'Dashboard Administrator / Kaprodi',
            'deskripsi'    => 'Kelola akun pengguna sistem (Email & Role) serta monitoring seluruh data akademik.',
            'users'        => User::latest()->get(),
            'mahasiswas'   => Mahasiswa::with(['user', 'dosenWali'])->get(),
            'semua_matkul' => AkademikMatkul::with(['mahasiswa.user', 'dosen'])->get(),
        ]);
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'role'         => 'required|in:admin,dosen,orang_tua,mahasiswa',
            'password'     => 'required|min:3',
            'nim'          => 'nullable|string|max:30',
            'prodi'        => 'nullable|string|max:100',
            'mahasiswa_id' => 'nullable|exists:mahasiswas,id',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        if ($request->role === 'mahasiswa') {
            $dosenDefault = User::where('role', 'dosen')->value('id');

            Mahasiswa::create([
                'user_id'       => $user->id,
                'dosen_wali_id' => $dosenDefault,
                'nim'           => $request->nim ?: '2026' . rand(100000, 999999),
                'prodi'         => $request->prodi ?: 'S1 Teknik Informatika',
                'angkatan'      => date('Y'),
                'semester'      => 1,
                'ipk'           => 0.00,
                'total_sks'     => 0,
                'status_ukt'    => 'Aktif - Lunas',
                'no_hp'         => '-',
            ]);
        }

        if ($request->role === 'orang_tua' && $request->mahasiswa_id) {
            Mahasiswa::where('id', $request->mahasiswa_id)->update([
                'orang_tua_id' => $user->id,
            ]);
        }

        return back()->with('sukses', 'Akun ' . $user->name . ' (' . $user->role . ') berhasil dibuat!');
    }

    public function destroyUser($id)
    {
        if (Auth::id() == $id) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }
        User::findOrFail($id)->delete();
        return back()->with('sukses', 'Akun pengguna berhasil dihapus.');
    }

    // 2. DOSEN (TAMBAH MAHASISWA, PLOTTING MK, STATUS AKADEMIK/IPK, INPUT NILAI & KOMUNIKASI ORTU)
    public function dosen()
    {
        $dosenId = Auth::id();

        return view('dashboard', [
            'role'                => 'dosen',
            'judul'               => 'Dashboard Tenaga Pengajar (Dosen)',
            'deskripsi'           => 'Kelola data mahasiswa, plotting mata kuliah, status akademik/IPK, nilai & komunikasi orang tua.',
            'jadwal_mengajar'     => AkademikMatkul::with('mahasiswa.user')->where('dosen_id', $dosenId)->get(),
            'mahasiswa_bimbingan' => Mahasiswa::with(['user', 'pesans.pengirim'])->where('dosen_wali_id', $dosenId)->get(),
            'mahasiswas'          => Mahasiswa::with('user')->get(),
            'dosens'              => User::where('role', 'dosen')->get(),
        ]);
    }

    public function storeMahasiswa(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'nim'      => 'required|string|max:30|unique:mahasiswas,nim',
            'prodi'    => 'required|string|max:100',
            'semester' => 'required|integer|min:1|max:14',
            'password' => 'nullable|min:3',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => 'mahasiswa',
            'password' => Hash::make($request->password ?: 'password123'),
        ]);

        Mahasiswa::create([
            'user_id'       => $user->id,
            'dosen_wali_id' => Auth::id(),
            'nim'           => $request->nim,
            'prodi'         => $request->prodi,
            'angkatan'      => date('Y'),
            'semester'      => $request->semester,
            'ipk'           => 0.00,
            'total_sks'     => 0,
            'status_ukt'    => 'Aktif - Lunas',
            'no_hp'         => '-',
        ]);

        return back()->with('sukses', 'Mahasiswa ' . $user->name . ' (' . $request->nim . ') berhasil ditambahkan!');
    }

    public function storeMatkul(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'dosen_id'     => 'nullable|exists:users,id',
            'kode_mk'      => 'required|string|max:20',
            'nama_mk'      => 'required|string|max:255',
            'sks'          => 'required|integer|min:1|max:6',
            'jadwal'       => 'nullable|string|max:100',
            'ruang'        => 'nullable|string|max:50',
        ]);

        AkademikMatkul::create([
            'mahasiswa_id'     => $request->mahasiswa_id,
            'dosen_id'         => $request->dosen_id ?? Auth::id(),
            'kode_mk'          => $request->kode_mk,
            'nama_mk'          => $request->nama_mk,
            'sks'              => $request->sks,
            'jadwal'           => $request->jadwal ?: 'Senin, 08:00 - 10:30',
            'ruang'            => $request->ruang ?: 'R. Kuliah 101',
            'kehadiran'        => 100,
            'nilai_tugas'      => 0,
            'nilai_uts'        => 0,
            'aktivitas_kuliah' => 'Aktif mengikuti perkuliahan',
        ]);

        Mahasiswa::where('id', $request->mahasiswa_id)->increment('total_sks', $request->sks);

        return back()->with('sukses', 'Mata kuliah ' . $request->nama_mk . ' berhasil ditambahkan!');
    }

    public function updateStatusMahasiswa(Request $request, $id)
    {
        $request->validate([
            'semester'   => 'required|integer|min:1|max:14',
            'ipk'        => 'required|numeric|min:0|max:4',
            'status_ukt' => 'required|string|max:100',
        ]);

        Mahasiswa::findOrFail($id)->update([
            'semester'   => $request->semester,
            'ipk'        => $request->ipk,
            'status_ukt' => $request->status_ukt,
        ]);

        return back()->with('sukses', 'Status keaktifan & akademik mahasiswa berhasil diperbarui!');
    }

    public function updateNilai(Request $request, $id)
    {
        $request->validate([
            'kehadiran'        => 'required|integer|min:0|max:100',
            'nilai_tugas'      => 'nullable|numeric|min:0|max:100',
            'nilai_uts'        => 'nullable|numeric|min:0|max:100',
            'aktivitas_kuliah' => 'nullable|string|max:255',
        ]);

        $matkul = AkademikMatkul::findOrFail($id);
        $matkul->update([
            'kehadiran'        => $request->kehadiran,
            'nilai_tugas'      => $request->nilai_tugas ?? 0,
            'nilai_uts'        => $request->nilai_uts ?? 0,
            'aktivitas_kuliah' => $request->aktivitas_kuliah,
        ]);

        $semuaMatkul = AkademikMatkul::where('mahasiswa_id', $matkul->mahasiswa_id)->get();
        $totalSks = 0;
        $totalBobot = 0;

        foreach ($semuaMatkul as $mk) {
            $nilaiAkhir = ($mk->nilai_tugas * 0.4) + ($mk->nilai_uts * 0.6);

            if ($nilaiAkhir >= 85) {
                $bobot = 4.00;
            } elseif ($nilaiAkhir >= 75) {
                $bobot = 3.50;
            } elseif ($nilaiAkhir >= 65) {
                $bobot = 3.00;
            } elseif ($nilaiAkhir >= 55) {
                $bobot = 2.50;
            } elseif ($nilaiAkhir >= 45) {
                $bobot = 2.00;
            } else {
                $bobot = 1.00;
            }

            $totalSks += $mk->sks;
            $totalBobot += ($bobot * $mk->sks);
        }

        $ipkBaru = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.00;

        Mahasiswa::where('id', $matkul->mahasiswa_id)->update([
            'total_sks' => $totalSks,
            'ipk'       => $ipkBaru,
        ]);

        return back()->with('sukses', 'Nilai diperbarui & IPK otomatis terhitung menjadi ' . number_format($ipkBaru, 2) . '!');
    }

    // 3. ORANG TUA
    public function orangTua()
    {
        $anak = Mahasiswa::with(['user', 'dosenWali', 'matkuls.dosen', 'pesans.pengirim'])
            ->where('orang_tua_id', Auth::id())
            ->first();

        return view('dashboard', [
            'role'      => 'orang_tua',
            'judul'     => 'Portal Monitoring Orang Tua Mahasiswa',
            'deskripsi' => 'Pantau capaian IPK, kehadiran, tugas, aktivitas kuliah, status UKT, dan komunikasi dengan Dosen Wali.',
            'anak'      => $anak,
        ]);
    }

    // KOMUNIKASI DUA ARAH (ORTU <-> DOSEN)
    public function kirimPesan(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'isi_pesan'    => 'required|string|max:1000',
        ]);

        PesanKomunikasi::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'pengirim_id'  => Auth::id(),
            'isi_pesan'    => $request->isi_pesan,
        ]);

        return back()->with('sukses', 'Pesan berhasil dikirim!');
    }

    // 4. MAHASISWA
    public function mahasiswa()
    {
        $mhs = Mahasiswa::with(['user', 'dosenWali', 'matkuls.dosen'])
            ->where('user_id', Auth::id())
            ->first();

        return view('dashboard', [
            'role'      => 'mahasiswa',
            'judul'     => 'Dashboard Mahasiswa Aktif',
            'deskripsi' => 'Informasi akademik, jadwal perkuliahan semester aktif, dan data pribadi mahasiswa.',
            'mhs'       => $mhs,
        ]);
    }

    public function updateProfilMahasiswa(Request $request)
    {
        $mhs = Mahasiswa::where('user_id', Auth::id())->firstOrFail();
        $mhs->update(['no_hp' => $request->no_hp]);

        return back()->with('sukses', 'Nomor HP pribadi berhasil diperbarui!');
    }
}