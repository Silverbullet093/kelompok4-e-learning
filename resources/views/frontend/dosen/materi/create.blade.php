<x-app-layouts title="Upload Materi">
    @push('styles')
    <link rel="stylesheet" href="{{ asset('assets/bundles/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bundles/jquery-selectric/selectric.css') }}">
    <style>
        .select2-container--default.select2-container--focus .select2-selection--multiple { border-color: #e4e6fc; }
        .select2-container--default .select2-selection--multiple { border: 1px solid #e4e6fc; }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove,
        .select2-container--default .select2-selection--multiple .select2-selection__choice,
        .select2-container--default .select2-results__option[aria-selected="true"],
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #6777ef; color: #fff;
        }
    </style>
    @endpush

    {{-- BAGIAN 1: FORM UPLOAD MATERI (FULL WIDTH) --}}
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-upload"></i> Form Upload Materi</h4>
        </div>
        <div class="card-body">
            <x-alert />

            {{-- TOMBOL NAVIGASI --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="btn-group w-100" role="group">
                        <a href="#" class="btn btn-primary"><i class="fas fa-file-upload"></i> Upload Materi PDF/Link</a>
                        <a href="{{ route('kuis.create', request('jadwal') ?? encrypt($jadwal->id)) }}" class="btn btn-outline-primary">
                            <i class="fas fa-list-ol"></i> Buat Kuis Pilihan Ganda
                        </a>
                    </div>
                </div>
            </div>
            <hr>

            <form action="{{ route('materis.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="jadwal" value="{{ encrypt($jadwal->id) }}">
                <input type="hidden" name="kelas_id" value="{{ $jadwal->kelas_id }}">
                <input type="hidden" name="matkul_id" value="{{ $jadwal->matkul_id }}">

                <div class="row">
                    {{-- Kolom Kiri Form --}}
                    <div class="col-md-6">
                        <x-input type="text" attr="kelas_display" label="Kelas" value="{{ $jadwal->kelas?->kd_kelas ?? '-' }}" readonly />
                        <x-input type="text" attr="matkul_display" label="Matakuliah" value="{{ $jadwal->matkul?->nm_matkul ?? '-' }}" readonly />
                        <x-input type="text" attr="judul" label="Judul Materi" required />
                    </div>
                    
                    {{-- Kolom Kanan Form --}}
                    <div class="col-md-6">
                        <x-input type="number" attr="pertemuan" label="Pertemuan Ke-" value="{{ $jadwal->absenParent->pertemuan ?? '' }}" required />
                        
                        <div class="form-group">
                            <label for="tipe">Tipe Materi</label>
                            <select class="form-control selectric" name="tipe" id="tipe">
                                <option disabled selected>Pilih Tipe</option>
                                <option value="pdf">Dokumen (PDF)</option>
                                <option value="youtube">Video (YouTube)</option>
                            </select>
                        </div>

                        <div class="form-group" id="formLink" style="display: none;">
                            <label>Link YouTube (ID Video)</label>
                            <input type="text" name="link_materi" class="form-control" id="link" placeholder="Contoh: jfKfPfyJRdk">
                        </div>

                        <div class="form-group" id="formFile" style="display: none;">
                            <label>File Materi (PDF)</label>
                            <input type="file" name="file_materi" class="form-control" id="file">
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <x-textarea attr="deskripsi" label="Deskripsi (Opsional)"></x-textarea>
                    </div>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Simpan Materi</button>
                </div>
            </form>
        </div>
    </div>


    {{-- BAGIAN 2: DUA TABEL BERDAMPINGAN (KIRI MATERI, KANAN KUIS) --}}
    <div class="row">
        
        {{-- TABEL KIRI: DAFTAR MATERI --}}
        <div class="col-12 col-lg-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h4><i class="fas fa-file-alt"></i> Daftar Materi</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-md">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Tipe</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($materis as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="font-weight-bold">{{ $item->judul }}</span>
                                        <div class="text-small text-muted">Pertemuan {{ $item->pertemuan }}</div>
                                    </td>
                                    <td>
                                        @if($item->tipe == 'pdf')
                                            <span class="badge badge-info">PDF</span>
                                        @else
                                            <span class="badge badge-danger">Video</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('materis.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus materi ini?')" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm px-2" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                        <a href="{{ route('materis.edit', encrypt($item->id)) }}" class="btn btn-warning btn-sm px-2" title="Edit"><i class="fas fa-edit"></i></a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center p-3">Belum ada materi.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL KANAN: DAFTAR KUIS --}}
        <div class="col-12 col-lg-6">
            <div class="card card-warning">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-question-circle"></i> Daftar Kuis</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-md">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Kuis</th>
                                    <th>Durasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($quizzes as $index => $kuis)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="font-weight-bold">{{ $kuis->judul }}</span>
                                        <div class="text-small text-muted">
                                            {{ date('d M Y H:i', strtotime($kuis->waktu_mulai)) }}
                                        </div>
                                    </td>
                                    <td>{{ $kuis->durasi_menit }} Menit</td>
                                    <td>
                                        {{-- TOMBOL HAPUS KUIS --}}
                                        {{-- Pastikan route 'kuis.destroy' sudah dibuat --}}
                                        <form action="{{ route('kuis.destroy', $kuis->id) }}" method="POST" onsubmit="return confirm('Hapus kuis ini beserta semua soalnya?')" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm px-2" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>

                                        {{-- TOMBOL EDIT KUIS --}}
                                        {{-- Pastikan route 'kuis.edit' sudah dibuat --}}
                                        <a href="{{ route('kuis.edit', $kuis->id) }}" class="btn btn-warning btn-sm px-2" title="Edit"><i class="fas fa-edit"></i></a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center p-3">Belum ada kuis.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push('lastScripts')
    <script src="{{ asset('assets/bundles/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/jquery-selectric/jquery.selectric.min.js') }}"></script>
    <script>
        $(document).ready(function(){
            // Sembunyikan form link & file saat awal load
            $('#formLink').hide();
            $('#formFile').hide();

            $("#tipe").change(function() {
                // Reset nilai input saat ganti tipe agar tidak terkirim dua-duanya
                $('#link').val('');
                $('#file').val('');

                if ($("#tipe option:selected").val() == 'pdf') {
                    $('#formLink').hide();
                    $('#formFile').show();
                } else {
                    $('#formFile').hide();
                    $('#formLink').show();
                }
            });
        });
    </script>
    @endpush
</x-app-layouts>