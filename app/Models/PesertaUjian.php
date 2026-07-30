<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaUjian extends Model
{
    use HasFactory;

    protected $table = 'peserta_ujian';

    protected $fillable = [
        'ujian_id',
        'anggota_id',
    ];

    public function ujian()
    {
        return $this->belongsTo(Ujian::class);
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    // 1. Relasi utama (Jamak - digunakan oleh SawService)
    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'peserta_ujian_id');
    }

    // 2. Alias/Relasi Tunggal (digunakan oleh PenilaianController)
    public function penilaian()
    {
        return $this->penilaians();
    }

    public function hasilSaw()
    {
        return $this->hasOne(HasilSaw::class, 'peserta_ujian_id');
    }
}