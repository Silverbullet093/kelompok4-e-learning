<?php

namespace App\Http\Controllers\Dosen;

use Illuminate\Http\Request;
use App\Models\{Jadwal, Materi};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\{Auth, File}; // Tambah Facade File

class MateriController extends Controller
{
    public function create($jadwalId)
    {
        $id = decrypt($jadwalId);
        $jadwal = \App\Models\Jadwal::findOrFail($id);
    
        // 1. Ambil Materi
        $materis = \App\Models\Materi::where('jadwal_id', $id)
                    ->orderBy('id', 'desc')
                    ->get();
    
        // 2. TAMBAHKAN INI: Ambil Kuis
        $quizzes = \App\Models\Kuis::where('jadwal_id', $id) // Pastikan Model Kuis ada
                    ->orderBy('id', 'desc')
                    ->get();
    
        // 3. Masukkan 'quizzes' ke dalam compact
        return view('frontend.dosen.materi.create', compact('jadwal', 'materis', 'quizzes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'tipe' => 'required',
        ]);

        $fileOrLink = null;

        if ($request->tipe == 'pdf') {
            $request->validate([
                'file_materi' => 'required|mimes:pdf|max:10000'
            ]);

            // PERBAIKAN: Gunakan public_path agar file bisa didownload
            $file = $request->file('file_materi');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('materi'), $filename);
            
            $fileOrLink = 'materi/' . $filename; 

        } else {
            $request->validate(['link_materi' => 'required']);
            $fileOrLink = $request->link_materi;
        }

        Materi::create([
            'dosen_id'  => Auth::id(),
            'jadwal_id' => decrypt($request->jadwal),
            'kelas_id'  => $request->kelas_id,
            'matkul_id' => $request->matkul_id,
            'judul'     => $request->judul,
            'tipe'      => $request->tipe,
            'file_or_link' => $fileOrLink,
            'deskripsi' => $request->deskripsi,
            'pertemuan' => $request->pertemuan,
        ]);

        return redirect()->back()->with('success', 'Materi berhasil disimpan');
    }

    public function edit($materiId)
    {
        $materi = Materi::findOrFail(decrypt($materiId));
        return view('frontend.dosen.materi.edit', compact('materi'));
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'tipe'  => 'required',
        ]);

        $data = [
            'judul'     => $request->judul,
            'pertemuan' => $request->pertemuan,
            'tipe'      => $request->tipe,
            'deskripsi' => $request->deskripsi,
            'matkul_id' => $request->matkul_id,
            'kelas_id'  => $request->kelas_id,
        ];

        if ($request->tipe == 'pdf') {
            if ($request->hasFile('file_materi')) {
                // Hapus file lama jika ada
                if (file_exists(public_path($materi->file_or_link))) {
                    @unlink(public_path($materi->file_or_link));
                }

                $file = $request->file('file_materi');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('materi'), $filename);
                
                $data['file_or_link'] = 'materi/' . $filename;
            } 
        } else {
            $data['file_or_link'] = $request->link_materi;
        }

        $materi->update($data);

        // Redirect kembali ke halaman Buat Materi (bukan index) agar lebih nyaman
        return redirect()->route('jadwals.mengajar', encrypt($materi->jadwal_id))
                         ->with('success', 'Materi berhasil diperbarui');
    }

    public function destroy($materiId)
    {
        $materi = Materi::findOrFail($materiId);

        // Hapus file fisik dari folder public
        if ($materi->tipe == 'pdf' && file_exists(public_path($materi->file_or_link))) {
            @unlink(public_path($materi->file_or_link));
        }
        
        $materi->delete();

        return back()->with('success', 'Berhasil menghapus materi');
    }
}