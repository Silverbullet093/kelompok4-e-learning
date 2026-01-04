<x-app-layouts title="Edit Jadwal">
    <div class="card">
        <div class="card-header">
            <h4>Edit Jadwal</h4>
        </div>
        <div class="card-body">
            {{-- Form Update --}}
            <form action="{{ route('jadwals.update', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Pilih Hari --}}
                <div class="form-group">
                    <label>Hari</label>
                    <select name="hari" class="form-control" required>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                            <option value="{{ $hari }}" {{ $jadwal->hari == $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pilih Kelas --}}
                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas_id" class="form-control select2" required>
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id }}" {{ $jadwal->kelas_id == $item->id ? 'selected' : '' }}>
                                {{ $item->kd_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pilih Dosen --}}
                <div class="form-group">
                    <label>Dosen</label>
                    <select name="dosen_id" class="form-control select2" required>
                        <option value="">Pilih Dosen</option>
                        @foreach($dosens as $dosen)
                            <option value="{{ $dosen->id }}" {{ $jadwal->dosen_id == $dosen->id ? 'selected' : '' }}>
                                {{ $dosen->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pilih Matkul --}}
                <div class="form-group">
                    <label>Mata Kuliah</label>
                    <select name="matkul_id" class="form-control select2" required>
                        <option value="">Pilih Matkul</option>
                        @foreach($matkuls as $mk)
                            <option value="{{ $mk->id }}" {{ $jadwal->matkul_id == $mk->id ? 'selected' : '' }}>
                                {{ $mk->nm_matkul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jam Masuk</label>
                            <input type="time" name="jam_masuk" class="form-control" value="{{ $jadwal->jam_masuk }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jam Keluar</label>
                            <input type="time" name="jam_keluar" class="form-control" value="{{ $jadwal->jam_keluar }}" required>
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <a href="{{ route('jadwals.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script untuk select2 (Opsional, agar dropdown bisa disearch) --}}
    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
    @endpush
</x-app-layouts>