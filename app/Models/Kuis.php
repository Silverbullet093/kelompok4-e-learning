<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    use HasFactory;
    protected $table = 'kuis'; // Pastikan nama tabel benar

    // OPSI 1: Daftarkan semua kolom (TERMASUK durasi_menit)
    protected $fillable = [
       'jadwal_id',
        'dosen_id',
        'judul',
        'pertemuan',
        'durasi_menit',
        'deskripsi',
        'waktu_mulai',
        'waktu_selesai', // <--- TAMBAHKAN INI
    ];
    // Relasi ke soal
    public function soals()
    {
       return $this->hasMany(Soal::class, 'kuis_id', 'id');
    }

    // Relasi ke jadwal (opsional, sesuaikan kebutuhan)
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }
}
