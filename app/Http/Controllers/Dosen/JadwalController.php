<?php

namespace App\Http\Controllers\Dosen;

use App\Models\{Dosen, Jadwal};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function jadwalMengajar()
    {
        $jadwals = Jadwal::with('dosen', 'matkul','kelas')->where('dosen_id', Auth::Id())->get();

        return view('frontend.dosen.jadwal.jadwal_mengajar', [
            'jadwals' => $jadwals,
        ]);
    }
}
