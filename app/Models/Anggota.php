<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = [
        'nama',
        'usia',
        'jenis_kelamin',
        'sabuk_sekarang',
        'sabuk_diuji',
        'kategori',
    ];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class);
    }

    public function pesertaUjian()
    {
        return $this->hasMany(PesertaUjian::class);
    }
}