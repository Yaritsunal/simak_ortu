<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Akun Mahasiswa
            $table->foreignId('orang_tua_id')->nullable()->constrained('users')->onDelete('set null'); // Akun Orang Tua
            $table->foreignId('dosen_wali_id')->nullable()->constrained('users')->onDelete('set null'); // Akun Dosen Wali
            $table->string('nim')->unique();
            $table->string('prodi')->default('S1 Teknik Informatika');
            $table->string('angkatan')->default('2023');
            $table->integer('semester')->default(5);
            $table->decimal('ipk', 3, 2)->default(0.00);
            $table->integer('total_sks')->default(0);
            $table->string('status_ukt')->default('Lunas');
            $table->string('no_hp')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};