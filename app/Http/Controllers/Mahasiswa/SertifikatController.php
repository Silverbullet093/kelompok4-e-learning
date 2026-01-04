<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sertifikat;
use Illuminate\Support\Facades\Auth;
use PDF; // Jangan lupa use PDF

class SertifikatController extends Controller
{
    public function index()
    {
        // Ambil sertifikat HANYA milik mahasiswa yang sedang login
        $sertifikats = Sertifikat::with('dosen') // Kita butuh data nama dosen pengirim
                        ->where('mahasiswa_id', Auth::guard('mahasiswa')->id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('frontend.mahasiswa.sertifikat.index', compact('sertifikats'));
    }

    public function download($id)
    {
        // Cari sertifikat, tapi pastikan milik mahasiswa yang login (Keamanan)
        $sertifikat = Sertifikat::with(['mahasiswa', 'dosen']) // Load relasi dosen
                        ->where('id', $id)
                        ->where('mahasiswa_id', Auth::guard('mahasiswa')->id())
                        ->firstOrFail();

        $data = [
            'sertifikat' => $sertifikat,
            'tanggal_cetak' => date('d F Y')
        ];

        // Load view PDF yang SAMA dengan milik dosen
        $pdf = PDF::loadView('frontend.dosen.sertifikat.pdf', $data);
        $pdf->setPaper('a4', 'landscape');

        $namaFile = 'Sertifikat-' . $sertifikat->mahasiswa->nim . '.pdf';
        return $pdf->download($namaFile);
    }
}
