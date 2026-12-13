<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIMAK-ORTU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-6">
        <div class="text-center">
            <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white font-bold text-xl flex items-center justify-center mx-auto">S</div>
            <h1 class="text-xl font-bold text-slate-800 mt-3">Login SIMAK-ORTU</h1>
            <p class="text-xs text-slate-500 mt-1">Sistem Informasi Monitoring Akademik & Komunikasi Orang Tua</p>
        </div>

        @if ($errors->any())
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email', 'admin@simak.test') }}" required
                    class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" value="password123" required
                    class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-600">
            </div>

            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-[11px] text-slate-500 pt-3 border-t border-slate-100 space-y-1">
            <p class="font-semibold text-slate-700">Akun Uji Coba (Password: password123):</p>
            <p>• Admin Prodi: <b>admin@simak.test</b></p>
            <p>• Dosen Wali: <b>dosen@simak.test</b></p>
            <p>• Orang Tua: <b>ortu@simak.test</b></p>
            <p>• Mahasiswa: <b>mahasiswa@simak.test</b></p>
        </div>
    </div>
</body>
</html>