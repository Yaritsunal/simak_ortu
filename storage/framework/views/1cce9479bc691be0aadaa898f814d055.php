<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIMAK-ORTU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-6">
        <div class="text-center space-y-2">
            <div class="w-11 h-11 rounded-xl bg-indigo-600 text-white font-bold text-lg flex items-center justify-center mx-auto">S</div>
            <h1 class="text-xl font-bold text-slate-800">Login SIMAK-ORTU</h1>
            <p class="text-xs text-slate-500">Sistem Informasi Monitoring Akademik & Komunikasi Orang Tua</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.post')); ?>" method="POST" autocomplete="off" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Terdaftar</label>
                <input type="email" name="email" value="" autocomplete="off" placeholder="Masukkan email Anda..." required
                    class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                <input type="password" name="password" value="" autocomplete="new-password" placeholder="Masukkan kata sandi..." required
                    class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-600">
            </div>

            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition">
                Masuk ke Dashboard
            </button>
        </form>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\simak-ortu\resources\views/auth/login.blade.php ENDPATH**/ ?>