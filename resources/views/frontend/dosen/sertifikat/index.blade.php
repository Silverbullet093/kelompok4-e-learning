<x-app-layouts title="Input Sertifikat">
    <div class="card">
        <div class="card-header">
            <h4>Input Data Sertifikat Mahasiswa</h4>
        </div>
       <div class="card-body">
    <form action="{{ route('sertifikat.store') }}" method="POST">
        @csrf
        <div class="row">
            {{-- Pilih Mahasiswa (Diperlebar jadi col-md-6) --}}
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <select name="mahasiswa_id" class="form-control select2" required>
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}">{{ $mhs->nama }} ({{ $mhs->nim }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Input Nilai (Diperlebar jadi col-md-4) --}}
            <div class="col-md-4">
                <div class="form-group">
                    <label>Nilai Akhir</label>
                    <input type="number" name="nilai" class="form-control" placeholder="0-100" required>
                    <small class="text-muted">Status kompetensi akan terisi otomatis berdasarkan nilai.</small>
                </div>
            </div>

            {{-- Tombol Simpan --}}
            <div class="col-md-2">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </div>
    </form>
</div>

    {{-- Tabel Riwayat --}}
    <div class="card mt-4">
        <div class="card-header"><h4>Riwayat Sertifikat</h4></div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sertifikats as $s)
                    <tr>
                        <td>{{ $s->mahasiswa->nama ?? '-' }}</td>
                        <td>{{ $s->nilai }}</td>
                        <td>
                            @if($s->status == 'Sangat Kompeten') <span class="badge badge-success">Sangat Kompeten</span>
                            @elseif($s->status == 'Kompeten') <span class="badge badge-primary">Kompeten</span>
                            @else <span class="badge badge-danger">Belum Kompeten</span>
                            @endif
                        </td>
                      <td>
    {{-- Tombol Download --}}
                        <a href="{{ route('sertifikat.download', $s->id) }}" class="btn btn-sm btn-info" target="_blank">
                            <i class="fas fa-print"></i> PDF
                        </a>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('sertifikat.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus sertifikat ini? Data tidak bisa dikembalikan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layouts>
