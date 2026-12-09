<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dosen_wali_id',
        'orang_tua_id',
        'nim',
        'prodi',
        'angkatan',
        'semester',
        'ipk',
        'total_sks',
        'status_ukt',
        'no_hp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dosenWali()
    {
        return $this->belongsTo(User::class, 'dosen_wali_id');
    }

    public function orangTua()
    {
        return $this->belongsTo(User::class, 'orang_tua_id');
    }

    public function matkuls()
    {
        return $this->hasMany(AkademikMatkul::class, 'mahasiswa_id');
    }

    public function pesans()
    {
        return $this->hasMany(PesanKomunikasi::class, 'mahasiswa_id');
    }
}