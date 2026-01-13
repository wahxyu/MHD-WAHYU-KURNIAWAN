<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kebakaran';
    protected $primaryKey = 'id_laporan';

    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'pelapor',
        'id_lokasi',
        'id_petugas',
        'deskripsi',
        'status',
    ];

    
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas');
    }
}