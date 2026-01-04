<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sertifikat;
use App\Models\Mahasiswa; // <--- UBAH INI (Pakai Model Mahasiswa)
use Illuminate\Support\Facades\Auth;
use PDF;

class SertifikatController extends Controller
{
    public function index()
    {
        // Ambil sertifikat milik dosen ini
        $sertifikats = Sertifikat::with('mahasiswa')
                        ->where('dosen_id', Auth::guard('dosen')->id())
                        ->get();

        // --- PERBAIKAN DISINI ---
        // Ambil semua data mahasiswa dari tabel 'mahasiswas'
        $mahasiswas = Mahasiswa::all();
        // ------------------------

        return view('frontend.dosen.sertifikat.index', compact('sertifikats', 'mahasiswas'));
    }

    // ... (method store biarkan sama, atau sesuaikan validasi jika perlu) ...
    public function store(Request $request)
    {
       $request->validate([
        'mahasiswa_id' => 'required',
        'nilai' => 'required|numeric|min:0|max:100', // Tambah validasi angka 0-100
    ]);

    // 2. Logika Penentuan Status Otomatis
    $nilai = $request->nilai;
    $statusOtomatis = '';

    if ($nilai >= 80) {
        $statusOtomatis = 'Sangat Kompeten';
    } elseif ($nilai >= 65) {
        $statusOtomatis = 'Kompeten';
    } else {
        $statusOtomatis = 'Belum Kompeten';
    }

    // 3. Simpan ke Database
    Sertifikat::create([
        'dosen_id' => Auth::guard('dosen')->id(),
        'mahasiswa_id' => $request->mahasiswa_id,
        'nilai' => $nilai,
        'status' => $statusOtomatis, // Pakai variabel status hasil hitungan di atas
    ]);

    return redirect()->back()->with('success', 'Data Sertifikat Berhasil Disimpan. Status: ' . $statusOtomatis);
}
    public function download($id)
    {
        // 1. Cari data sertifikat berdasarkan ID
        // Pastikan juga mengambil data 'mahasiswa' dengan 'with'
        $sertifikat = Sertifikat::with('mahasiswa')->findOrFail($id);

        // 2. Siapkan data yang akan dikirim ke View PDF
        $data = [
            'sertifikat' => $sertifikat,
            // Anda bisa menambah data lain di sini jika perlu, misal tanggal hari ini
            'tanggal_cetak' => date('d F Y')
        ];

        // 3. Load view PDF yang tadi kita buat dan masukkan datanya
        $pdf = PDF::loadView('frontend.dosen.sertifikat.pdf', $data);

        // 4. Set ukuran kertas jadi A4 Landscape (agar sesuai template)
        $pdf->setPaper('a4', 'landscape');

        // 5. Buat nama file yang rapi, misal: Sertifikat-NIM.pdf
        $namaFile = 'Sertifikat-' . ($sertifikat->mahasiswa->nim ?? 'download') . '.pdf';

        // 6. Download file PDF-nya
        return $pdf->download($namaFile);

        // Jika ingin hanya melihat di browser tanpa download otomatis, pakai:
        // return $pdf->stream($namaFile);
    }
    // ... method index, store, download di atasnya ...

    public function destroy($id)
    {
        $sertifikat = Sertifikat::findOrFail($id);

        // (Opsional) Keamanan: Pastikan Dosen hanya menghapus sertifikat yang dia buat sendiri
        if($sertifikat->dosen_id != Auth::guard('dosen')->id()){
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses untuk menghapus data ini.');
        }

        $sertifikat->delete();

        return redirect()->back()->with('success', 'Data Sertifikat berhasil dihapus.');
    }
}



