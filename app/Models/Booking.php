<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'nama_pemesan',
    'nomor_hp',
    'nama_ruangan',
    'tanggal_mulai',
    'tanggal_selesai',
];
}
