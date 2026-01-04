<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Kuis, Soal, Jadwal};

class KuisController extends Controller
{

    public function create($jadwalId)
    {

        $jadwal = Jadwal::with(['kelas', 'matkul'])->findOrFail(decrypt($jadwalId));
        return view('frontend.dosen.kuis.create', compact('jadwal'));
    }


    public function store(Request $request)
    {

       $jadwalId = decrypt($request->jadwal);

       $kuis = \App\Models\Kuis::create([
           'jadwal_id' => $jadwalId,
           'dosen_id' => Auth::guard('dosen')->id(),
           'judul' => $request->judul,
           'pertemuan' => $request->pertemuan,
           'durasi_menit' => $request->durasi_menit,
           'deskripsi' => $request->deskripsi,
           'waktu_mulai' => now(),

           'waktu_selesai' => now()->addMinutes($request->durasi_menit),
           // ---------------------------------------------------------
       ]);


    if ($request->has('soal')) {
        foreach ($request->soal as $soal) {
            // Pastikan input soal tidak kosong
            if (!empty($soal['pertanyaan'])) {
                \App\Models\Soal::create([
                    'kuis_id'    => $kuis->id,
                    'pertanyaan' => $soal['pertanyaan'],

                    // PETAKAN INPUT 'a' KE KOLOM 'pil_a'
                    'pil_a'      => $soal['a'],
                    'pil_b'      => $soal['b'],
                    'pil_c'      => $soal['c'],
                    'pil_d'      => $soal['d'],

                    'kunci'      => $soal['kunci'],
                ]);
            }
        }
    }

    return redirect()->route('dosen.mengajar', $request->jadwal)
                     ->with('success', 'Kuis berhasil dibuat!');
}
    // Menampilkan Halaman Edit Kuis
    public function edit($id)
    {
        $kuis = \App\Models\Kuis::with('soals')->findOrFail($id);

        return view('frontend.dosen.kuis.edit', compact('kuis'));
    }

    // Menyimpan Perubahan Kuis
    public function update(\Illuminate\Http\Request $request, $id)
    {
       $kuis = \App\Models\Kuis::findOrFail($id);

        $kuis->update([
            'judul'         => $request->judul,
            'durasi_menit'  => $request->durasi_menit,
            'deskripsi'     => $request->deskripsi,

            // --- SET OTOMATIS JUGA DI UPDATE ---
            'waktu_mulai'   => now(),
            'waktu_selesai' => now()->addYears(100),
        ]);

        // ... kode update soal ...
    }


    // Menghapus Kuis
    public function destroy($id)
    {
        $kuis = \App\Models\Kuis::findOrFail($id);

        // Hapus kuis (Soal akan ikut terhapus jika sudah di-setup cascade di database,
        // jika belum, kita hapus manual soalnya)
        $kuis->soals()->delete();
        $kuis->delete();

        return back()->with('success', 'Kuis dan semua soalnya berhasil dihapus');
    }
}
