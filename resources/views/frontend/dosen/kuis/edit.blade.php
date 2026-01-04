<x-app-layouts title="Edit Kuis Pilihan Ganda">
    @push('styles')
    <style>
        .soal-card { border-left: 5px solid #6777ef; background: #fdfdfd; }
        .hapus-soal { cursor: pointer; color: red; }
    </style>
    @endpush

    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-edit"></i> Edit Kuis & Soal</h4>
        </div>
        <div class="card-body">
            <x-alert />
            
            {{-- Form update mengarah ke route update --}}
            <form action="{{ route('kuis.update', $kuis->id) }}" method="post">
                @csrf
                @method('PUT') 
                
                {{-- INFO KUIS --}}
                <div class="row">
                    <div class="col-md-6">
                        <x-input type="text" attr="judul" label="Judul Kuis" value="{{ $kuis->judul }}" required />
                        <x-input type="number" attr="durasi_menit" label="Durasi (Menit)" value="{{ $kuis->durasi_menit }}" required />
                    </div>
                    <div class="col-md-6">
                        {{-- Format datetime-local butuh Y-m-d\TH:i --}}
                        <x-input type="datetime-local" attr="waktu_mulai" label="Waktu Mulai" 
                            value="{{ date('Y-m-d\TH:i', strtotime($kuis->waktu_mulai)) }}" required />
                        <x-input type="datetime-local" attr="waktu_selesai" label="Waktu Selesai" 
                            value="{{ date('Y-m-d\TH:i', strtotime($kuis->waktu_selesai)) }}" required />
                    </div>
                    <div class="col-12">
                         <div class="form-group">
                            <label>Deskripsi (Opsional)</label>
                            <textarea name="deskripsi" class="form-control" style="height: 100px">{{ $kuis->deskripsi }}</textarea>
                         </div>
                    </div>
                </div>

                <hr>
                <h5>Daftar Pertanyaan</h5>
                <div id="container-soal">

                    {{-- LOOPING SOAL YANG SUDAH ADA DI DATABASE --}}
                    @foreach($kuis->soals as $index => $soal)
                    <div class="card p-3 mb-3 soal-card" id="row-{{ $index }}">
                        {{-- Input Hidden ID Soal (Penting untuk Update) --}}
                        <input type="hidden" name="soal[{{ $index }}][id]" value="{{ $soal->id }}">

                        <div class="d-flex justify-content-between">
                            <h6>Soal No. <span class="nomer-soal">{{ $index + 1 }}</span></h6>
                            {{-- Tombol Hapus (Menandai untuk dihapus di backend atau hapus elemen) --}}
                            <span class="hapus-soal" onclick="hapusSoal('#row-{{ $index }}')"><i class="fas fa-trash"></i> Hapus</span>
                        </div>
                        
                        <div class="form-group">
                            <label>Pertanyaan</label>
                            <textarea name="soal[{{ $index }}][pertanyaan]" class="form-control" rows="2" required>{{ $soal->pertanyaan }}</textarea>
                        </div>
                        
                        <div class="row">
                            @foreach(['a', 'b', 'c', 'd'] as $opsi)
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            {{-- Cek jika kunci jawaban sama dengan opsi ini --}}
                                            <input type="radio" name="soal[{{ $index }}][kunci]" value="{{ $opsi }}" 
                                                {{ $soal->kunci == $opsi ? 'checked' : '' }} required> {{ strtoupper($opsi) }}
                                        </div>
                                    </div>
                                    {{-- Value diambil dinamamis dari kolom a, b, c, atau d --}}
                                    <input type="text" name="soal[{{ $index }}][{{ $opsi }}]" class="form-control" 
                                        value="{{ $soal->$opsi }}" placeholder="Jawaban {{ strtoupper($opsi) }}" required>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                </div>

                <button type="button" class="btn btn-info mb-3" id="btn-tambah-soal">
                    <i class="fas fa-plus"></i> Tambah Soal Baru
                </button>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('jadwals.mengajar') }}" class="btn btn-secondary mr-2">Batal</a>
                    <button type="submit" class="btn btn-primary btn-lg">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    @push('lastScripts')
    <script>
        $(document).ready(function() {
            // Hitung jumlah soal yang sudah ada dari PHP
            let index = {{ count($kuis->soals) }}; 
            let nomor = index + 1;

            $('#btn-tambah-soal').click(function() {
                // Template Soal Baru (Kosong)
                let template = `
                    <div class="card p-3 mb-3 soal-card" id="row-${index}">
                        <div class="d-flex justify-content-between">
                            <h6>Soal No. <span class="nomer-soal">Baru</span></h6>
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
                index++;
            });
        });

        function hapusSoal(id) {
            // Logika penghapusan: 
            // Kalau soal lama (punya ID di database), sebaiknya di-hidden lalu dikirim ID-nya untuk dihapus di backend.
            // Tapi untuk simpelnya (visual), kita remove element dulu.
            if(confirm('Hapus soal ini?')) {
                $(id).remove();
            }
        }
    </script>
    @endpush
</x-app-layouts>