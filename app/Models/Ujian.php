<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ujian extends Model
{
    use HasFactory;

    protected $table = 'ujian';

    protected $fillable = [
        'periode_ukt_id',
        'jenis_kategori',
        'kategori_usia',
        'ambang_batas',
        'status',
    ];

    public function periodeUkt()
    {
        return $this->belongsTo(PeriodeUkt::class);
    }

    public function pesertaUjian()
    {
        return $this->hasMany(PesertaUjian::class);
    }

    // Helper label yang enak dibaca (dipakai di view)
    public function labelJenisKategori(): string
    {
        return $this->jenis_kategori === 'jurus_tunggal' ? 'Jurus Tunggal' : 'Tanding';
    }

    public function labelKategoriUsia(): string
    {
        return str_replace('_', ' ', ucwords($this->kategori_usia));
    }
}