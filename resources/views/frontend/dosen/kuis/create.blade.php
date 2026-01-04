<x-app-layouts title="Buat Kuis Pilihan Ganda">
    @push('styles')
    <style>
        .soal-card { border-left: 5px solid #6777ef; background: #fdfdfd; }
        .hapus-soal { cursor: pointer; color: red; }
    </style>
    @endpush

    {{-- HEADER HALAMAN DENGAN TOMBOL KEMBALI --}}
    <div class="section-header mb-4">
        <div class="section-header-back">
            {{-- Tombol Kembali ke Halaman Upload Materi --}}
            {{-- Menggunakan route materi.create (sesuai history sebelumnya) atau route jadwal --}}
            <a href="{{ route('dosen.mengajar', request('jadwal') ?? encrypt($jadwal->id)) }}" class="btn btn-icon">
                <i class="fas fa-arrow-left"></i>
            </a>
        </div>
        <h1>Buat Kuis Baru</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item"><a href="#">Jadwal</a></div>
            <div class="breadcrumb-item"><a href="#">Materi</a></div>
            <div class="breadcrumb-item">Buat Kuis</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-edit"></i> Form Kuis & Soal</h4>
        </div>
        <div class="card-body">
            <x-alert />

            <form action="{{ route('kuis.store') }}" method="post">
                @csrf
                <input type="hidden" name="jadwal" value="{{ encrypt($jadwal->id) }}">

               {{-- INFO KUIS --}}
            <div class="row">
                <div class="col-md-6">
                    <x-input type="text" attr="judul" label="Judul Kuis" required />
                </div>
                
                {{-- TAMBAHAN: INPUT PERTEMUAN --}}
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Pertemuan Ke-</label>
                        <select name="pertemuan" class="form-control" required>
                            <option value="">Pilih...</option>
                            @for ($i = 1; $i <= 16; $i++)
                                <option value="{{ $i }}">Pertemuan {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                {{-- END TAMBAHAN --}}

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Durasi (Menit)</label>
                        <input type="number" name="durasi_menit" class="form-control" placeholder="60" required>
                    </div>
                </div>
                <div class="col-12">
                        <x-textarea attr="deskripsi" label="Deskripsi (Opsional)" />
                </div>
            </div>

                <hr>
                <h5>Daftar Pertanyaan</h5>
                <div id="container-soal">
                    {{-- Soal Pertama (Default) --}}
                    <div class="card p-3 mb-3 soal-card" id="soal-1">
                        <div class="d-flex justify-content-between">
                            <h6>Soal No. <span class="nomer-soal">1</span></h6>
                        </div>

                        <div class="form-group">
                            <label>Pertanyaan</label>
                            <textarea name="soal[0][pertanyaan]" class="form-control" rows="2" required></textarea>
                        </div>

                        <div class="row">
                            @foreach(['a', 'b', 'c', 'd'] as $opsi)
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <input type="radio" name="soal[0][kunci]" value="{{ $opsi }}" required> {{ strtoupper($opsi) }}
                                        </div>
                                    </div>
                                    <input type="text" name="soal[0][{{ $opsi }}]" class="form-control" placeholder="Jawaban {{ strtoupper($opsi) }}" required>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-info mb-3" id="btn-tambah-soal">
                    <i class="fas fa-plus"></i> Tambah Soal
                </button>

                <div class="d-flex justify-content-end bg-whitesmoke p-3 rounded">

                    {{-- TOMBOL SIMPAN --}}
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Simpan Kuis
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('lastScripts')
    <script>
        $(document).ready(function() {
            let index = 0; // Index array soal
            let nomor = 1; // Nomor urut tampilan

            $('#btn-tambah-soal').click(function() {
                index++;
                nomor++;

                let template = `
                    <div class="card p-3 mb-3 soal-card" id="row-${index}">
                        <div class="d-flex justify-content-between">
                            <h6>Soal No. <span class="nomer-soal">${nomor}</span></h6>
                            <span class="hapus-soal" onclick="hapusSoal('#row-${index}')"><i class="fas fa-trash"></i> Hapus</span>
                        </div>

                        <div class="form-group">
                            <label>Pertanyaan</label>
                            <textarea name="soal[${index}][pertanyaan]" class="form-control" rows="2" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <input type="radio" name="soal[${index}][kunci]" value="a" required> A
                                        </div>
                                    </div>
                                    <input type="text" name="soal[${index}][a]" class="form-control" placeholder="Jawaban A" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <input type="radio" name="soal[${index}][kunci]" value="b" required> B
                                        </div>
                                    </div>
                                    <input type="text" name="soal[${index}][b]" class="form-control" placeholder="Jawaban B" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <input type="radio" name="soal[${index}][kunci]" value="c" required> C
                                        </div>
                                    </div>
                                    <input type="text" name="soal[${index}][c]" class="form-control" placeholder="Jawaban C" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <input type="radio" name="soal[${index}][kunci]" value="d" required> D
                                        </div>
                                    </div>
                                    <input type="text" name="soal[${index}][d]" class="form-control" placeholder="Jawaban D" required>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                $('#container-soal').append(template);
            });
        });

        function hapusSoal(id) {
            $(id).remove();
        }
    </script>
    @endpush
</x-app-layouts>
