<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeUkt extends Model
{
    use HasFactory;

    protected $table = 'periode_ukt';

    protected $fillable = [
        'nama_periode',
        'tanggal_pelaksanaan',
        'status',
    ];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class);
    }

    public function ujian()
    {
        return $this->hasMany(Ujian::class);
    }
}