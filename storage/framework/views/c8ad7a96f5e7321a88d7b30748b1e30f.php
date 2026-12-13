<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($judul ?? 'Dashboard'); ?> — SIMAK-ORTU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white font-bold flex items-center justify-center">S</div>
            <div>
                <h1 class="font-bold text-slate-800 leading-tight">SIMAK-ORTU</h1>
                <p class="text-xs text-slate-500"><?php echo e($judul ?? 'Portal Akademik'); ?></p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="text-right">
                <p class="text-sm font-semibold text-slate-800"><?php echo e(Auth::user()->name); ?></p>
                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold uppercase rounded-full bg-indigo-50 text-indigo-600">
                    <?php echo e(str_replace('_', ' ', Auth::user()->role)); ?>

                </span>
            </div>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="px-3.5 py-2 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg">
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6 space-y-6">

        <?php if(session('sukses')): ?>
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                <?php echo e(session('sukses')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <!-- ================= 1. ADMIN (KELOLA AKUN USER + MONITORING DATA) ================= -->
        <?php if($role === 'admin'): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Tambah Akun User (Email & Role) -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-fit">
                    <h2 class="font-bold text-slate-800 mb-1">Tambah Akun Pengguna Baru</h2>
                    <p class="text-xs text-slate-500 mb-4">Daftarkan email & role untuk Dosen, Orang Tua, Mahasiswa, atau Admin.</p>
                    <form action="<?php echo e(route('admin.users.store')); ?>" method="POST" class="space-y-3">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" placeholder="Contoh: Budi Santoso" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Email Login</label>
                            <input type="email" name="email" placeholder="budi@simak.test" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Role / Hak Akses</label>
                            <select name="role" id="selectRoleUser" onchange="toggleRoleFields()" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl bg-white">
                                <option value="dosen">Dosen</option>
                                <option value="mahasiswa">Mahasiswa</option>
                                <option value="orang_tua">Orang Tua Wali</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <!-- Muncul otomatis jika pilih Mahasiswa -->
                        <div id="fieldMahasiswa" class="hidden space-y-2 p-3 bg-slate-50 rounded-xl border border-slate-200">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">NIM Mahasiswa</label>
                                <input type="text" name="nim" placeholder="2310511099" class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg bg-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Program Studi</label>
                                <input type="text" name="prodi" value="S1 Teknik Informatika" class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg bg-white">
                            </div>
                        </div>

                        <!-- Muncul otomatis jika pilih Orang Tua -->
                        <div id="fieldOrtu" class="hidden p-3 bg-slate-50 rounded-xl border border-slate-200">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Hubungkan ke Mahasiswa (Anak)</label>
                            <select name="mahasiswa_id" class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg bg-white">
                                <option value="">-- Pilih Mahasiswa --</option>
                                <?php $__currentLoopData = $mahasiswas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhsOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($mhsOpt->id); ?>"><?php echo e($mhsOpt->user->name ?? 'Mahasiswa'); ?> (<?php echo e($mhsOpt->nim); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Password Awal</label>
                            <input type="text" name="password" value="password123" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        </div>
                        <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl">
                            + Simpan Akun Baru
                        </button>
                    </form>
                </div>

                <!-- Daftar Semua Akun Sistem -->
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                    <h2 class="font-bold text-slate-800 mb-4">Daftar Akun Pengguna Sistem (<?php echo e(count($users ?? [])); ?>)</h2>
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                                <th class="pb-3">Nama</th>
                                <th class="pb-3">Email</th>
                                <th class="pb-3">Role</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php $__currentLoopData = $users ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="py-3 font-medium"><?php echo e($u->name); ?></td>
                                    <td class="py-3 text-slate-500"><?php echo e($u->email); ?></td>
                                    <td class="py-3"><span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 uppercase"><?php echo e($u->role); ?></span></td>
                                    <td class="py-3 text-right">
                                        <?php if($u->id !== Auth::id()): ?>
                                            <form action="<?php echo e(route('admin.users.destroy', $u->id)); ?>" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-xs text-slate-400">Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Monitoring Status Akademik & IPK Semua Mahasiswa (Read-Only) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <h2 class="font-bold text-slate-800 mb-4">Monitoring Status Keaktifan & Akademik Mahasiswa</h2>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                            <th class="pb-3">Mahasiswa</th>
                            <th class="pb-3">NIM</th>
                            <th class="pb-3">Program Studi</th>
                            <th class="pb-3">Dosen Wali</th>
                            <th class="pb-3">Semester</th>
                            <th class="pb-3">Total SKS</th>
                            <th class="pb-3">IPK</th>
                            <th class="pb-3">Status Keaktifan / UKT</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $mahasiswas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="py-3 font-medium"><?php echo e($mhs->user->name ?? '-'); ?></td>
                                <td class="py-3"><?php echo e($mhs->nim); ?></td>
                                <td class="py-3"><?php echo e($mhs->prodi); ?></td>
                                <td class="py-3"><?php echo e($mhs->dosenWali->name ?? '-'); ?></td>
                                <td class="py-3">Semester <?php echo e($mhs->semester); ?></td>
                                <td class="py-3"><?php echo e($mhs->total_sks); ?> SKS</td>
                                <td class="py-3 font-bold text-indigo-600"><?php echo e(number_format($mhs->ipk, 2)); ?></td>
                                <td class="py-3"><span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700"><?php echo e($mhs->status_ukt); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="8" class="py-4 text-center text-slate-400">Belum ada data mahasiswa.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Monitoring Seluruh Plotting Mata Kuliah & Nilai (Read-Only) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <h2 class="font-bold text-slate-800 mb-4">Monitoring Seluruh Mata Kuliah, Kehadiran & Nilai</h2>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                            <th class="pb-3">Mahasiswa</th>
                            <th class="pb-3">Mata Kuliah</th>
                            <th class="pb-3">Dosen Pengampu</th>
                            <th class="pb-3">Jadwal & Ruang</th>
                            <th class="pb-3">Hadir</th>
                            <th class="pb-3">Tugas</th>
                            <th class="pb-3">UTS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $semua_matkul ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="py-3 font-medium"><?php echo e($mk->mahasiswa->user->name ?? '-'); ?></td>
                                <td class="py-3"><?php echo e($mk->kode_mk); ?> - <?php echo e($mk->nama_mk); ?> (<?php echo e($mk->sks); ?> SKS)</td>
                                <td class="py-3"><?php echo e($mk->dosen->name ?? '-'); ?></td>
                                <td class="py-3 text-xs text-slate-500"><?php echo e($mk->jadwal); ?> • <?php echo e($mk->ruang); ?></td>
                                <td class="py-3"><?php echo e($mk->kehadiran); ?>%</td>
                                <td class="py-3"><?php echo e($mk->nilai_tugas); ?></td>
                                <td class="py-3 font-semibold"><?php echo e($mk->nilai_uts); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="7" class="py-4 text-center text-slate-400">Belum ada data mata kuliah.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <script>
                function toggleRoleFields() {
                    const role = document.getElementById('selectRoleUser').value;
                    document.getElementById('fieldMahasiswa').classList.toggle('hidden', role !== 'mahasiswa');
                    document.getElementById('fieldOrtu').classList.toggle('hidden', role !== 'orang_tua');
                }
            </script>
        <?php endif; ?>

        <!-- ================= 2. DOSEN (TAMBAH MAHASISWA, PLOTTING MK, STATUS IPK, NILAI & KOMUNIKASI) ================= -->
        <?php if($role === 'dosen'): ?>
            <div class="bg-white p-2 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap gap-2">
                <button type="button" onclick="showDosenTab('nilai')" id="btnTabNilai" class="px-4 py-2 text-xs font-semibold rounded-xl bg-indigo-600 text-white">
                    1. Input Nilai & Aktivitas Kuliah
                </button>
                <button type="button" onclick="showDosenTab('plotting')" id="btnTabPlotting" class="px-4 py-2 text-xs font-semibold rounded-xl text-slate-600 hover:bg-slate-100">
                    2. Tambah Mahasiswa, Plotting MK & Status IPK
                </button>
                <button type="button" onclick="showDosenTab('pesan')" id="btnTabPesan" class="px-4 py-2 text-xs font-semibold rounded-xl text-slate-600 hover:bg-slate-100">
                    3. Komunikasi Orang Tua Wali
                </button>
            </div>

            <!-- Tab 1: Input Nilai & Aktivitas -->
            <div id="tabDosenNilai" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm overflow-x-auto space-y-6">
                <div>
                    <h2 class="font-bold text-slate-800 mb-4">Input Nilai, Kehadiran, Tugas & Aktivitas Perkuliahan</h2>
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                                <th class="pb-3">Mahasiswa</th>
                                <th class="pb-3">Mata Kuliah</th>
                                <th class="pb-3">Hadir (%)</th>
                                <th class="pb-3">Tugas</th>
                                <th class="pb-3">UTS</th>
                                <th class="pb-3">Aktivitas Perkuliahan</th>
                                <th class="pb-3 text-right">Simpan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php $__empty_1 = true; $__currentLoopData = $jadwal_mengajar ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <form action="<?php echo e(route('dosen.matkul.update', $mk->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <td class="py-3 font-medium">
                                            <?php echo e($mk->mahasiswa->user->name ?? 'Mahasiswa'); ?>

                                            <span class="block text-xs text-slate-400">NIM: <?php echo e($mk->mahasiswa->nim ?? '-'); ?></span>
                                        </td>
                                        <td class="py-3"><?php echo e($mk->kode_mk); ?> - <?php echo e($mk->nama_mk); ?></td>
                                        <td class="py-3">
                                            <input type="number" name="kehadiran" value="<?php echo e($mk->kehadiran); ?>" min="0" max="100" class="w-16 px-2 py-1.5 border border-slate-300 rounded-lg">
                                        </td>
                                        <td class="py-3">
                                            <input type="number" name="nilai_tugas" value="<?php echo e($mk->nilai_tugas); ?>" min="0" max="100" class="w-16 px-2 py-1.5 border border-slate-300 rounded-lg">
                                        </td>
                                        <td class="py-3">
                                            <input type="number" name="nilai_uts" value="<?php echo e($mk->nilai_uts); ?>" min="0" max="100" class="w-16 px-2 py-1.5 border border-slate-300 rounded-lg">
                                        </td>
                                        <td class="py-3">
                                            <input type="text" name="aktivitas_kuliah" value="<?php echo e($mk->aktivitas_kuliah); ?>" placeholder="Catatan keaktifan/tugas..." class="w-48 px-2.5 py-1.5 text-xs border border-slate-300 rounded-lg">
                                        </td>
                                        <td class="py-3 text-right">
                                            <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700">Update</button>
                                        </td>
                                    </form>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-slate-400">Belum ada mata kuliah yang diplot. Klik tab "2. Tambah Mahasiswa, Plotting MK & Status IPK".</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Daftar Mahasiswa yang Belum Memiliki Mata Kuliah (Agar Langsung Terlihat) -->
                <?php
                    $mhsIdsSudahAdaMk = collect($jadwal_mengajar ?? [])->pluck('mahasiswa_id')->unique();
                    $mhsBelumAdaMk = collect($mahasiswas ?? [])->whereNotIn('id', $mhsIdsSudahAdaMk);
                ?>
                <?php if($mhsBelumAdaMk->count() > 0): ?>
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-amber-800 uppercase">Mahasiswa Terdaftar (Belum Diplot Mata Kuliah):</p>
                            <p class="text-sm text-amber-900 mt-0.5">
                                <?php $__currentLoopData = $mhsBelumAdaMk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mBaru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="font-semibold"><?php echo e($mBaru->user->name ?? 'Mahasiswa'); ?></span> (<?php echo e($mBaru->nim); ?>)<?php echo e(!$loop->last ? ', ' : ''); ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </p>
                        </div>
                        <button type="button" onclick="showDosenTab('plotting')" class="px-3.5 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg shrink-0">
                            Plot Mata Kuliah Sekarang →
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab 2: Tambah Mahasiswa, Plotting Mata Kuliah & Status Keaktifan / IPK -->
            <div id="tabDosenPlotting" class="hidden space-y-6">
                <!-- Card Atas: Input Mahasiswa Baru oleh Dosen -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <h2 class="font-bold text-slate-800 mb-1">Tambah Data & Akun Mahasiswa Baru</h2>
                    <p class="text-xs text-slate-500 mb-4">Daftarkan mahasiswa baru agar langsung terhubung ke perwalian dan dapat diplot mata kuliahnya (password default: password123).</p>
                    <form action="<?php echo e(route('dosen.mahasiswa.store')); ?>" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                        <?php echo csrf_field(); ?>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Mahasiswa</label>
                            <input type="text" name="name" placeholder="Contoh: Siti Aminah" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">NIM</label>
                            <input type="text" name="nim" placeholder="2310511099" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Program Studi</label>
                            <input type="text" name="prodi" value="S1 Teknik Informatika" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Email Login</label>
                            <input type="email" name="email" placeholder="siti@simak.test" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        </div>
                        <div class="flex gap-2">
                            <div class="w-20">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">SMT</label>
                                <input type="number" name="semester" value="1" min="1" max="14" required class="w-full px-2.5 py-2 text-sm border border-slate-300 rounded-xl">
                            </div>
                            <button type="submit" class="flex-1 py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl">
                                + Simpan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Grid Bawah: Plotting MK & Status Keaktifan -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <h2 class="font-bold text-slate-800 mb-1">Plotting Mata Kuliah & Jadwal Mahasiswa</h2>
                        <p class="text-xs text-slate-500 mb-4">Tambahkan mata kuliah agar dapat mengisi presensi, tugas, UTS & aktivitas kuliah.</p>
                        <form action="<?php echo e(route('dosen.matkul.store')); ?>" method="POST" class="space-y-3">
                            <?php echo csrf_field(); ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Mahasiswa</label>
                                    <select name="mahasiswa_id" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl bg-white">
                                        <?php $__currentLoopData = $mahasiswas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhsItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($mhsItem->id); ?>"><?php echo e($mhsItem->user->name ?? 'Mahasiswa'); ?> (<?php echo e($mhsItem->nim); ?>)</option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Dosen Pengampu</label>
                                    <select name="dosen_id" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl bg-white">
                                        <?php $__currentLoopData = $dosens ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dsn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($dsn->id); ?>" <?php echo e($dsn->id === Auth::id() ? 'selected' : ''); ?>><?php echo e($dsn->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kode MK</label>
                                    <input type="text" name="kode_mk" placeholder="IF502" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Mata Kuliah</label>
                                    <input type="text" name="nama_mk" placeholder="Pemrograman Web" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">SKS</label>
                                    <input type="number" name="sks" value="3" min="1" max="6" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Jadwal</label>
                                    <input type="text" name="jadwal" placeholder="Selasa, 10:00" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Ruang</label>
                                    <input type="text" name="ruang" placeholder="Lab Komputer" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                                </div>
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl">
                                + Tambahkan Mata Kuliah ke Mahasiswa
                            </button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                        <h2 class="font-bold text-slate-800 mb-1">Status Keaktifan & Akademik Mahasiswa</h2>
                        <p class="text-xs text-slate-500 mb-4">Kelola semester aktif, IPK, dan status keaktifan/UKT tiap mahasiswa.</p>
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                                    <th class="pb-3">Mahasiswa</th>
                                    <th class="pb-3">SMT</th>
                                    <th class="pb-3">IPK</th>
                                    <th class="pb-3">Status Keaktifan / UKT</th>
                                    <th class="pb-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php $__currentLoopData = $mahasiswas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <form action="<?php echo e(route('dosen.mahasiswa.status', $mhs->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <td class="py-3 font-medium">
                                                <?php echo e($mhs->user->name ?? 'Mahasiswa'); ?>

                                                <span class="block text-xs text-slate-400"><?php echo e($mhs->nim); ?> (<?php echo e($mhs->total_sks); ?> SKS)</span>
                                            </td>
                                            <td class="py-3">
                                                <input type="number" name="semester" value="<?php echo e($mhs->semester); ?>" min="1" max="14" class="w-14 px-2 py-1.5 border border-slate-300 rounded-lg">
                                            </td>
                                            <td class="py-3">
                                                <input type="number" step="0.01" name="ipk" value="<?php echo e($mhs->ipk); ?>" min="0" max="4" class="w-20 px-2 py-1.5 border border-slate-300 rounded-lg">
                                            </td>
                                            <td class="py-3">
                                                <select name="status_ukt" class="px-2.5 py-1.5 text-xs border border-slate-300 rounded-lg bg-white">
                                                    <option value="Aktif - Lunas" <?php echo e($mhs->status_ukt === 'Aktif - Lunas' ? 'selected' : ''); ?>>Aktif - Lunas</option>
                                                    <option value="Aktif - Belum Lunas" <?php echo e($mhs->status_ukt === 'Aktif - Belum Lunas' ? 'selected' : ''); ?>>Aktif - Belum Lunas</option>
                                                    <option value="Cuti Akademik" <?php echo e($mhs->status_ukt === 'Cuti Akademik' ? 'selected' : ''); ?>>Cuti Akademik</option>
                                                </select>
                                            </td>
                                            <td class="py-3 text-right">
                                                <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">Simpan</button>
                                            </td>
                                        </form>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Komunikasi Orang Tua -->
            <div id="tabDosenPesan" class="hidden bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                <h2 class="font-bold text-slate-800">Mahasiswa Bimbingan & Komunikasi Orang Tua</h2>
                <?php $__empty_1 = true; $__currentLoopData = $mahasiswa_bimbingan ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhsWali): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-4 rounded-xl border border-slate-200 space-y-3">
                        <p class="text-sm font-bold text-slate-800"><?php echo e($mhsWali->user->name ?? 'Mahasiswa'); ?> <span class="text-xs font-normal text-slate-500">(NIM: <?php echo e($mhsWali->nim); ?>)</span></p>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            <?php $__currentLoopData = $mhsWali->pesans ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                                    <p class="text-xs font-bold text-indigo-600"><?php echo e($pesan->pengirim->name ?? 'Pengguna'); ?> <span class="text-slate-400 font-normal">• <?php echo e($pesan->created_at->diffForHumans()); ?></span></p>
                                    <p class="text-sm text-slate-700 mt-1"><?php echo e($pesan->isi_pesan); ?></p>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <form action="<?php echo e(route('dosen.pesan.kirim')); ?>" method="POST" class="flex gap-2">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="mahasiswa_id" value="<?php echo e($mhsWali->id); ?>">
                            <input type="text" name="isi_pesan" placeholder="Tulis pesan untuk orang tua <?php echo e($mhsWali->user->name ?? ''); ?>..." required class="flex-1 px-3.5 py-2 text-sm border border-slate-300 rounded-xl">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl">Kirim</button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-slate-400">Belum ada mahasiswa perwalian yang terhubung.</p>
                <?php endif; ?>
            </div>

            <script>
                function showDosenTab(tab) {
                    const tabs = {
                        nilai: { panel: 'tabDosenNilai', btn: 'btnTabNilai' },
                        plotting: { panel: 'tabDosenPlotting', btn: 'btnTabPlotting' },
                        pesan: { panel: 'tabDosenPesan', btn: 'btnTabPesan' }
                    };

                    Object.keys(tabs).forEach(key => {
                        const panel = document.getElementById(tabs[key].panel);
                        const btn = document.getElementById(tabs[key].btn);
                        if (key === tab) {
                            panel.classList.remove('hidden');
                            btn.classList.add('bg-indigo-600', 'text-white');
                            btn.classList.remove('text-slate-600', 'hover:bg-slate-100');
                        } else {
                            panel.classList.add('hidden');
                            btn.classList.remove('bg-indigo-600', 'text-white');
                            btn.classList.add('text-slate-600', 'hover:bg-slate-100');
                        }
                    });
                }
            </script>
        <?php endif; ?>

        <!-- ================= 3. ORANG TUA ================= -->
        <?php if($role === 'orang_tua'): ?>
            <?php if($anak): ?>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-semibold text-slate-400 uppercase">Nama Mahasiswa</p>
                        <p class="text-lg font-bold text-slate-800 mt-1"><?php echo e($anak->user->name ?? '-'); ?></p>
                        <p class="text-xs text-slate-500">NIM: <?php echo e($anak->nim); ?></p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-semibold text-slate-400 uppercase">IPK Kumulatif</p>
                        <p class="text-2xl font-bold text-indigo-600 mt-1"><?php echo e(number_format($anak->ipk, 2)); ?></p>
                        <p class="text-xs text-slate-500">Semester <?php echo e($anak->semester); ?> (<?php echo e($anak->total_sks); ?> SKS)</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-semibold text-slate-400 uppercase">Status Keaktifan & UKT</p>
                        <p class="text-base font-bold text-emerald-600 mt-1"><?php echo e($anak->status_ukt); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e($anak->prodi); ?></p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-semibold text-slate-400 uppercase">Dosen Wali</p>
                        <p class="text-sm font-bold text-slate-800 mt-1"><?php echo e($anak->dosenWali->name ?? '-'); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e($anak->dosenWali->email ?? '-'); ?></p>
                    </div>
                </div>

                <!-- Tabel Perkembangan Kuliah Anak -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                    <h2 class="font-bold text-slate-800 mb-4">Perkembangan Studi, Kehadiran & Aktivitas Perkuliahan</h2>
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                                <th class="pb-3">Mata Kuliah</th>
                                <th class="pb-3">Dosen</th>
                                <th class="pb-3">Kehadiran</th>
                                <th class="pb-3">Tugas</th>
                                <th class="pb-3">UTS</th>
                                <th class="pb-3">Catatan Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php $__empty_1 = true; $__currentLoopData = $anak->matkuls ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="py-3 font-medium"><?php echo e($mk->kode_mk); ?> - <?php echo e($mk->nama_mk); ?> (<?php echo e($mk->sks); ?> SKS)</td>
                                    <td class="py-3"><?php echo e($mk->dosen->name ?? '-'); ?></td>
                                    <td class="py-3"><?php echo e($mk->kehadiran); ?>%</td>
                                    <td class="py-3"><?php echo e($mk->nilai_tugas); ?></td>
                                    <td class="py-3 font-semibold"><?php echo e($mk->nilai_uts); ?></td>
                                    <td class="py-3 text-slate-600"><?php echo e($mk->aktivitas_kuliah ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="6" class="py-4 text-center text-slate-400">Belum ada mata kuliah yang diplot.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Komunikasi Dua Arah dengan Dosen Wali -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <h2 class="font-bold text-slate-800">Komunikasi dengan Dosen Wali (<?php echo e($anak->dosenWali->name ?? 'Dosen'); ?>)</h2>
                    <div class="space-y-2 max-h-56 overflow-y-auto">
                        <?php $__empty_1 = true; $__currentLoopData = $anak->pesans ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                <p class="text-xs font-bold text-indigo-600"><?php echo e($pesan->pengirim->name ?? 'Pengguna'); ?> <span class="text-slate-400 font-normal">• <?php echo e($pesan->created_at->diffForHumans()); ?></span></p>
                                <p class="text-sm text-slate-700 mt-1"><?php echo e($pesan->isi_pesan); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-xs text-slate-400">Belum ada riwayat pesan. Mulai diskusi dengan Dosen Wali di bawah ini.</p>
                        <?php endif; ?>
                    </div>
                    <form action="<?php echo e(route('ortu.pesan.kirim')); ?>" method="POST" class="flex gap-2">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="mahasiswa_id" value="<?php echo e($anak->id); ?>">
                        <input type="text" name="isi_pesan" placeholder="Tulis pesan untuk Dosen Wali..." required class="flex-1 px-3.5 py-2 text-sm border border-slate-300 rounded-xl">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl">Kirim Pesan</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 text-center text-slate-500">
                    Akun Orang Tua belum dihubungkan ke data Mahasiswa oleh Admin.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- ================= 4. MAHASISWA ================= -->
        <?php if($role === 'mahasiswa'): ?>
            <?php if($mhs): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-semibold text-slate-400 uppercase">NIM & Program Studi</p>
                        <p class="text-lg font-bold text-slate-800 mt-1"><?php echo e($mhs->nim); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e($mhs->prodi); ?></p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-semibold text-slate-400 uppercase">IPK & Semester</p>
                        <p class="text-2xl font-bold text-indigo-600 mt-1"><?php echo e(number_format($mhs->ipk, 2)); ?></p>
                        <p class="text-xs text-slate-500">Semester <?php echo e($mhs->semester); ?> (<?php echo e($mhs->total_sks); ?> SKS)</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-semibold text-slate-400 uppercase">Status Keaktifan</p>
                        <p class="text-base font-bold text-emerald-600 mt-1"><?php echo e($mhs->status_ukt); ?></p>
                        <p class="text-xs text-slate-500">Dosen Wali: <?php echo e($mhs->dosenWali->name ?? '-'); ?></p>
                    </div>
                </div>

                <!-- Jadwal & Hasil Studi -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                    <h2 class="font-bold text-slate-800 mb-4">Jadwal Perkuliahan & Rekap Nilai</h2>
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                                <th class="pb-3">Mata Kuliah</th>
                                <th class="pb-3">Dosen</th>
                                <th class="pb-3">Jadwal & Ruang</th>
                                <th class="pb-3">Hadir</th>
                                <th class="pb-3">Tugas</th>
                                <th class="pb-3">UTS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php $__empty_1 = true; $__currentLoopData = $mhs->matkuls ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="py-3 font-medium"><?php echo e($mk->kode_mk); ?> - <?php echo e($mk->nama_mk); ?> (<?php echo e($mk->sks); ?> SKS)</td>
                                    <td class="py-3"><?php echo e($mk->dosen->name ?? '-'); ?></td>
                                    <td class="py-3 text-xs text-slate-500"><?php echo e($mk->jadwal); ?> • <?php echo e($mk->ruang); ?></td>
                                    <td class="py-3"><?php echo e($mk->kehadiran); ?>%</td>
                                    <td class="py-3"><?php echo e($mk->nilai_tugas); ?></td>
                                    <td class="py-3 font-semibold"><?php echo e($mk->nilai_uts); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="6" class="py-4 text-center text-slate-400">Belum ada mata kuliah semester ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Update Kontak Pribadi -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm max-w-md">
                    <h2 class="font-bold text-slate-800 mb-3">Kontak Pribadi Mahasiswa</h2>
                    <form action="<?php echo e(route('mahasiswa.profil.update')); ?>" method="POST" class="flex gap-2">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="no_hp" value="<?php echo e($mhs->no_hp); ?>" placeholder="0812xxxx" class="flex-1 px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl">Simpan</button>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </main>

</body>
</html><?php /**PATH C:\laragon\www\simak-ortu\resources\views/dashboard.blade.php ENDPATH**/ ?>