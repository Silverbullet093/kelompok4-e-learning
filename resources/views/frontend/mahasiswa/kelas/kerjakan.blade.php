<x-app-layouts title="Mengerjakan Kuis">
    {{-- CSS Khusus untuk Tampilan Soal --}}
    @push('styles')
    <style>
        .option-label { cursor: pointer; display: block; padding: 10px 15px; border: 1px solid #eee; border-radius: 5px; transition: 0.2s; }
        .option-label:hover { background-color: #f4f6f9; }
        .input-radio:checked + .option-label { background-color: #6777ef; color: white; border-color: #6777ef; }
        .soal-text { font-size: 1.1rem; font-weight: 600; color: #34395e; }
    </style>
    @endpush

    <div class="section-header mb-4">
        <div class="section-header-back">
            {{-- Tombol Kembali (Opsional) --}}
            <a href="{{ url()->previous() }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
        </div>
        <h1>Mengerjakan Kuis</h1>
    </div>

    <div class="card card-primary">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h4>{{ $kuis->judul }}</h4>
                <small class="text-muted">{{ $kuis->deskripsi }}</small>
            </div>
            <div class="card-header-action">
                <span class="badge badge-danger"><i class="fas fa-clock"></i> Durasi: {{ $kuis->durasi_menit }} Menit</span>
            </div>
        </div>

        <div class="card-body">
            {{-- Form untuk mengirim jawaban ke Controller --}}
            <form action="{{ route('mahasiswa.kuis.submit', $kuis->id) }}" method="POST" id="form-kuis">
                @csrf
                
                {{-- Looping Soal --}}
                @forelse($kuis->soals as $index => $soal)
                    <div class="mb-5 pb-4 border-bottom">
                        {{-- Pertanyaan --}}
                        <div class="mb-3 d-flex">
                            <span class="badge badge-secondary mr-2" style="height: fit-content">{{ $index + 1 }}</span>
                            <p class="soal-text mb-0">{!! nl2br(e($soal->pertanyaan)) !!}</p>
                        </div>

                        {{-- Pilihan Jawaban (A, B, C, D) --}}
                        <div class="ml-4 pl-2">
                            <div class="row">
                                {{-- Opsi A --}}
                                <div class="col-md-6 mb-2">
                                    <input type="radio" name="jawaban[{{ $soal->id }}]" value="a" id="opt-{{ $soal->id }}-a" class="d-none input-radio">
                                    <label for="opt-{{ $soal->id }}-a" class="option-label">
                                        <strong>A.</strong> {{ $soal->pil_a ?? $soal->a }}
                                    </label>
                                </div>
                                {{-- Opsi B --}}
                                <div class="col-md-6 mb-2">
                                    <input type="radio" name="jawaban[{{ $soal->id }}]" value="b" id="opt-{{ $soal->id }}-b" class="d-none input-radio">
                                    <label for="opt-{{ $soal->id }}-b" class="option-label">
                                        <strong>B.</strong> {{ $soal->pil_b ?? $soal->b }}
                                    </label>
                                </div>
                                {{-- Opsi C --}}
                                <div class="col-md-6 mb-2">
                                    <input type="radio" name="jawaban[{{ $soal->id }}]" value="c" id="opt-{{ $soal->id }}-c" class="d-none input-radio">
                                    <label for="opt-{{ $soal->id }}-c" class="option-label">
                                        <strong>C.</strong> {{ $soal->pil_c ?? $soal->c }}
                                    </label>
                                </div>
                                {{-- Opsi D --}}
                                <div class="col-md-6 mb-2">
                                    <input type="radio" name="jawaban[{{ $soal->id }}]" value="d" id="opt-{{ $soal->id }}-d" class="d-none input-radio">
                                    <label for="opt-{{ $soal->id }}-d" class="option-label">
                                        <strong>D.</strong> {{ $soal->pil_d ?? $soal->d }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-circle"></i> Belum ada soal yang dibuat oleh Dosen.
                    </div>
                @endforelse

                {{-- Tombol Submit --}}
                @if($kuis->soals->count() > 0)
                    <div class="text-right">
                        <button type="submit" class="btn btn-primary btn-lg shadow-lg" onclick="return confirm('Yakin ingin menyelesaikan kuis ini?')">
                            <i class="fas fa-paper-plane"></i> Kirim Jawaban
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</x-app-layouts>