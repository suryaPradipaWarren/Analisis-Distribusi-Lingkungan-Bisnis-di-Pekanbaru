<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bisnis extends Model
{
    use HasFactory;

    protected $table = 'data_sig_kel4_num'; // Nama tabel di database
    protected $fillable = [
        'ID',
        'Nama_Bisnis',
        'Alamat',
        'jam_buka',
        'jam_tutup',
        'frekuensi_kunjungan',
        'foto'
    ];
}

