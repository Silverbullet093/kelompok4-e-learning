<?php

namespace App\Http\Controllers\Mahasiswa;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Nilai;
use App\Models\{Absen, Jadwal, Materi, Tugas};

class KelasController extends Controller
{
    public function waktuSekarang()
    {
        return Carbon::now('Asia/Jakarta')->format('H:i');
    }

   // Pastikan di dalam kurung ada tulisan $jadwal
    public function masuk($jadwal)
    {
        // 1. Decrypt ID dari parameter
        $id = decrypt($jadwal);

        // 2. Ambil Data Jadwal dari Database (Menggunakan variabel $jadwal lagi)
        $jadwal = \App\Models\Jadwal::findOrFail($id);

        // 3. Ambil Materi
        $materis = \App\Models\Materi::where('jadwal_id', $id)->get();

        // 4. Ambil Kuis
        $quizzes = \App\Models\Kuis::where('jadwal_id', $id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        // 5. Kirim ke View (Pastikan nama view sesuai lokasi file Anda)
        // Berdasarkan error log Anda, lokasi view ada di: frontend.mahasiswa.kelas.materi
        return view('frontend.mahasiswa.kelas.materi', compact('jadwal', 'materis', 'quizzes'));
    }

    public function absen()
    {
        $jadwal_id = decrypt(request('jadwal'));
        $absen = Absen::where('jadwal_id', $jadwal_id)->where('parent', 0)->latest()->first();
        $isAbsen = Auth::user()->isAbsen($jadwal_id)->first();


        //Jika Mahasiswa yang login sudah absen pada waktu yang ditentukan jangan kasih absen lagi
        if (!$isAbsen) {
            //Jika belum izinkan absen
            Absen::updateOrCreate([
                'mahasiswa_id' => Auth::Id(),
                'parent' => $absen->id
            ], [
                'jadwal_id' => $jadwal_id,
                'pertemuan' => $absen->pertemuan,
                'parent' => $absen->id,
                'status' => true,
            ]);
        }

        return back();
    }

    public function materi($id)
    {
      $jadwal_id = decrypt($id);

        // Ambil Data Jadwal
        $jadwal = Jadwal::whereId($jadwal_id)->first();

        // Ambil Data Materi
        $materis = Materi::where('matkul_id', $jadwal->matkul_id)
            ->where('dosen_id', $jadwal->dosen_id)
            ->where('kelas_id', $jadwal->kelas_id)
            ->latest()->get();

        // --- TAMBAHKAN INI AGAR TIDAK ERROR ---
        $quizzes = \App\Models\Kuis::where('jadwal_id', $jadwal->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
        // -------------------------------------

        if (Auth::guard('mahasiswa')->user()->kelas_id != $jadwal->kelas_id) {
            abort(404);
        }

        // Masukkan 'quizzes' ke dalam compact
        return view('frontend.mahasiswa.kelas.materi', compact('materis', 'jadwal', 'quizzes'));
    }

    public function tugas($jadwalId)
    {
        $jadwal = Jadwal::whereId(decrypt($jadwalId))->first();

        $tugas = Tugas::whereJadwalId($jadwal->id)->whereParent(0)->latest()->paginate(10);
        $tugasHasBeenSent = Auth::user()->tugas()->whereJadwalId($jadwal->id)->paginate(10);

        return view('frontend.mahasiswa.kelas.tugas.index', compact('jadwal', 'tugas', 'tugasHasBeenSent'));
    }

    public function sendTugas($jadwalId, $tugasId)
    {
        $jadwal = Jadwal::whereId(decrypt($jadwalId))->firstOrFail();
        $tugas = Tugas::whereId($tugasId)->firstOrFail();

        // kondisi jika tugas pengumpulan sudah lebih dari batas waktu
        if ($tugas->pengumpulan < date('Y-m-d H:i:s')) {
            return back()->with('error', 'Batas waktu pengumpulan tugas sudah lebih dari batas waktu');
        }

        return view('frontend.mahasiswa.kelas.tugas.kirim_tugas', compact('jadwal', 'tugas'));
    }

    public function store($jadwalId, $tugasId)
    {
        request()->validate([
            'link' => 'required',
        ]);

        $jadwal = Jadwal::whereId(decrypt($jadwalId))->firstOrFail();
        $tugas = Tugas::whereId($tugasId)->firstOrFail();
        if ($tugas->pengumpulan > date('Y-m-d H:i:s')) {
            Auth::user()->tugas()->updateOrCreate(
                [
                    'mahasiswa_id' => Auth::id(),
                    'parent' => $tugas->id
                ],
                [
                    'jadwal_id' => $jadwal->id,
                    'matkul_id' => $jadwal->matkul_id,
                    'judul' => $tugas->judul,
                    'parent' => $tugas->id,
                    'tipe' => 'link',
                    'file_or_link' => request('link'),
                    'pertemuan' => $tugas->pertemuan,
                    'pengumpulan' => $tugas->pengumpulan,
                ]
            );

            session()->flash('success', 'Tugas berhasil dikirim');
            return redirect()->route('tugas.mhs', encrypt($jadwal->id));
        }


        session()->flash('error', 'Batas waktu pengumpulan tugas sudah lebih dari batas waktu');
        return redirect()->route('tugas.mhs', encrypt($jadwal->id));
    }
    // Halaman Mengerjakan Kuis
    public function kerjakanKuis($encryptedId)
    {
        $id = decrypt($encryptedId);
        $mahasiswaId = Auth::guard('mahasiswa')->id();

        // 1. CEK APAKAH SUDAH PERNAH MENGERJAKAN?
        $sudahMengerjakan = Nilai::where('kuis_id', $id)
                                ->where('mahasiswa_id', $mahasiswaId)
                                ->first();

        $kuis = \App\Models\Kuis::with('soals')->findOrFail($id);

        // 2. JIKA SUDAH, TAMPILKAN HALAMAN REVIEW/HASIL
        if ($sudahMengerjakan) {
            return view('frontend.mahasiswa.kelas.review_kuis', compact('kuis', 'sudahMengerjakan'));
        }

        // 3. JIKA BELUM, TAMPILKAN HALAMAN SOAL (Yang kemarin kita buat)
        return view('frontend.mahasiswa.kelas.kerjakan', compact('kuis'));
    }
    // Proses Submit Jawaban
    public function submitKuis(\Illuminate\Http\Request $request, $id)
    {
       $kuis = \App\Models\Kuis::with('soals')->findOrFail($id);
    $mahasiswaId = \Illuminate\Support\Facades\Auth::guard('mahasiswa')->id();

    // 1. Hitung Jawaban Benar
    $jawabanBenar = 0;
    $totalSoal = $kuis->soals->count();
    $inputJawaban = $request->jawaban ?? []; // Ambil array jawaban dari form

    foreach($kuis->soals as $soal){
        // Cek apakah jawaban user sama dengan kunci jawaban
        if(isset($inputJawaban[$soal->id]) && $inputJawaban[$soal->id] == $soal->kunci){
            $jawabanBenar++;
        }
    }

    // 2. Hitung Nilai Akhir (Skala 100)
    $nilaiAkhir = $totalSoal > 0 ? round(($jawabanBenar / $totalSoal) * 100) : 0;

    // 3. Simpan Otomatis ke Database
    // Pakai updateOrCreate agar jika dikerjakan ulang, nilai terupdate (opsional)
    \App\Models\Nilai::updateOrCreate(
        [
            'kuis_id' => $id,
            'mahasiswa_id' => $mahasiswaId
        ],
        [
            'nilai' => $nilaiAkhir,
            'jawaban' => json_encode($inputJawaban), // Simpan detail jawaban (opsional)
        ]
    );

    return redirect()->back()->with('success', 'Kuis Selesai! Nilai Anda: ' . $nilaiAkhir);
}
}

