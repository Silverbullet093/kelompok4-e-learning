<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalRequest;
use App\Models\{Jadwal, Kelas, Dosen};
use App\Http\Resources\JadwalResource;

class JadwalController extends Controller
{
    public function index()
    {
        // Jika request datang dari Javascript (API)
        $jadwals = Jadwal::with(['kelas', 'dosen', 'matkul'])
        ->orderBy('id', 'desc') 
        ->get();

// ... sisa kode di bawahnya biarkan sama ...

if (request()->expectsJson()) {
 if (request('filter')) {
    $kelas = Kelas::where('kd_kelas', 'like', '%' . request('filter') . '%')->first();
    return JadwalResource::collection($kelas?->jadwals ?? []); 
}
return JadwalResource::collection($jadwals);
}

return view('backend.jadwal.index', compact('jadwals'));
}

    public function create()
    {
        return view('backend.jadwal.create');
    }

    public function store(JadwalRequest $request)
    {
        // check if kelas dosen matkul same in 1 day and return back with error
        $check = Jadwal::where('kelas_id', $request->kelas_id)
            ->where('dosen_id', $request->dosen_id)
            ->where('matkul_id', $request->matkul_id)
            ->where('hari', $request->hari)
            ->first();
        if ($check) {
            return response()->json(['message' => "Jadwal sudah ada dihari $request->hari"]);
        }

        Jadwal::create($request->all());
        $dosen = Dosen::where('id', $request->dosen_id)->first();
        $dosen->kelas()->updateExistingPivot(['kelas_id' => $request->kelas_id], ['matkul_id' => $request->matkul_id]);
        $kelas = Kelas::find($request->kelas_id);
        return response()->json(['message' => 'Berhasil membuat jadwal untuk kelas ' . $kelas->kd_kelas]);
    }

    public function edit(Jadwal $jadwal)
    {
        $kelas = Kelas::all();
        $dosens = Dosen::all();
        $matkuls = \App\Models\Matkul::all(); // Pastikan model Matkul di-import

        return view('backend.jadwal.edit', compact('jadwal', 'kelas', 'dosens', 'matkuls'));
    }

    public function update(Request $request, Jadwal $jadwal)
{
    // Validasi input (Wajib ada agar aman)
    $request->validate([
        'hari' => 'required',
        'kelas_id' => 'required',
        'dosen_id' => 'required',
        'matkul_id' => 'required',
        'jam_masuk' => 'required',
        'jam_keluar' => 'required',
    ]);

    // Update data jadwal utama
    $jadwal->update($request->all());

    // Update relasi pivot dosen (jika ada logika update dosen)
    $dosen = Dosen::find($request->dosen_id);
    if ($dosen) {
         // Logika update pivot
         $dosen->kelas()->syncWithoutDetaching([
             $request->kelas_id => ['matkul_id' => $request->matkul_id]
         ]);
    }

    return redirect()->route('jadwals.index')->with('success', 'Jadwal berhasil diperbarui');
}

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        
        // KUNCI PERBAIKAN: Redirect kembali, JANGAN return json
        return redirect()->back()->with('success', 'Jadwal berhasil dihapus');
    }

    //Mendapatkan data dosen berdasarkan kelas
    public function getDosenByKelasId(Kelas $kelas)
    {
        return $kelas->dosens()->orderBy('nama')->get();
    }

    //Mendapatkan data matkul berdasarkan dosen
    public function getMatkulByDosenId(Dosen $dosen)
    {
        return $dosen->matkuls()->orderBy('nm_matkul')->get();
    }
}
