<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JurnalKelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'jam_ke',
        'mata_pelajaran',
        'nama_guru',
        'kelas',
        'materi',
        'jumlah_siswa_hadir',
        'siswa_tidak_hadir',
        'catatan',
    ];
}