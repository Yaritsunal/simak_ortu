<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pesan_komunikasis')) {
            Schema::create('pesan_komunikasis', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->onDelete('cascade');
                $table->foreignId('pengirim_id')->constrained('users')->onDelete('cascade');
                $table->text('isi_pesan');
                $table->timestamps();
            });
        } else {
            Schema::table('pesan_komunikasis', function (Blueprint $table) {
                if (!Schema::hasColumn('pesan_komunikasis', 'mahasiswa_id')) {
                    $table->foreignId('mahasiswa_id')->after('id')->constrained('mahasiswas')->onDelete('cascade');
                }
                if (!Schema::hasColumn('pesan_komunikasis', 'pengirim_id')) {
                    $table->foreignId('pengirim_id')->after('mahasiswa_id')->constrained('users')->onDelete('cascade');
                }
                if (!Schema::hasColumn('pesan_komunikasis', 'isi_pesan')) {
                    $table->text('isi_pesan')->after('pengirim_id');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_komunikasis');
    }
};