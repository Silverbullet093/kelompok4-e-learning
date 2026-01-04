<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    use HasFactory;

    // Pastikan fillable lengkap seperti ini:
    protected $fillable = [
        'kuis_id', 
        'pertanyaan', 
        'pil_a', 'pil_b', 'pil_c', 'pil_d', // Gunakan pil_a, pil_b, dst
        'kunci'
    ];

    public function kuis()
    {
        return $this->belongsTo(Kuis::class, 'kuis_id', 'id');
    }
}
