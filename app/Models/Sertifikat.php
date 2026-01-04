<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    use HasFactory;

    protected $guarded = [];

public function mahasiswa()
{
    // Sesuaikan dengan nama model user/mahasiswa Anda
    return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
}
public function dosen()
{
    return $this->belongsTo(Dosen::class, 'dosen_id'); // Pastikan Model Dosen ada
}
}
