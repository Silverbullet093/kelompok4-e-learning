<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{Absen, Jadwal, Materi, Mahasiswa};

class KelasController extends Controller
{
    public function masuk($jadwalId)
    {

        $id = decrypt($jadwalId);
        $jadwal = Jadwal::with(['kelas', 'matkul'])->findOrFail($id);

        return view('frontend.dosen.materi.create', compact('jadwal'));
    }

    public function storeAbsen()
    {
        $absen = collect(Absen::where('dosen_id', Auth::Id())
            ->where('jadwal_id', request('jadwal'))
            ->whereDate('created_at', date('Y-m-d'))
            ->first());

        if ($absen->isNotEmpty()) {
            for ($i = 0; $i < count(request('mahasiswa')); $i++) {
                Absen::updateOrCreate(
                    [
                        'mahasiswa_id' => request('mahasiswa')[$i],
                        'parent' => $absen['id']
                    ],
                    [
                        'parent' => request('parent'),
                        'status' => request('status')[$i],
                        'jadwal_id' => request('jadwal'),
                        'pertemuan' => request('pertemuan'),
                    ]
                );
            }
            return back()->with('success', 'Berhasil menyimpan data absen');
        }

        return back()->with('error', 'Ups!! Sepertinya anda belum membuat absen untuk hari ini');
    }

    public function materi($jadwalId)
    {
        // Setelah di decrypt cari apakah id ada di dalam table jadwal
        $jadwal = Jadwal::where('id', decrypt($jadwalId))->firstOrFail();

        $materis = Materi::with(['matkul', 'kelas'])
            ->where('matkul_id', $jadwal->matkul_id)
            ->where('dosen_id', $jadwal->dosen_id)
            ->where('kelas_id', $jadwal->kelas_id)
            ->latest()->get();

        return view('frontend.dosen.kelas.materi', compact('materis', 'jadwal'));
    }
}
