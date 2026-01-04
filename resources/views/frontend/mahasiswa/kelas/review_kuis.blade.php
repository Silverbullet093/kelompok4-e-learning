<x-app-layouts title="Review Hasil Kuis">
    <div class="section-header mb-4">
        <div class="section-header-back">
            <a href="{{ url()->previous() }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
        <h1>Hasil Kuis & Review</h1>
    </div>

    {{-- KARTU NILAI --}}
    <div class="card card-hero">
        <div class="card-header" style="border-radius: 10px 10px 0 0; background-image: linear-gradient(to bottom right, #6777ef, #3447c2);">
            <div class="card-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <h4>Nilai Kamu</h4>
            <div class="card-description">Total Skor Akhir</div>
        </div>
        <div class="card-body p-0">
            <div class="tickets-list">
                <div class="ticket-item text-center py-4">
                    <h1 style="font-size: 4rem; color: #6777ef;">{{ $sudahMengerjakan->nilai }}</h1>
                    @if($sudahMengerjakan->nilai >= 70)
                        <span class="badge badge-success">LULUS / KOMPETEN</span>
                    @else
                        <span class="badge badge-danger">BELUM LULUS</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- PEMBAHASAN SOAL --}}
    <div class="card">
        <div class="card-header">
            <h4>Pembahasan Jawaban</h4>
        </div>
        <div class="card-body">
            @php
                // Ambil jawaban mahasiswa dari database (JSON decode)
                $jawabanMhs = json_decode($sudahMengerjakan->jawaban, true);
            @endphp

            @foreach($kuis->soals as $index => $soal)
                @php
                    $jawabanKu = $jawabanMhs[$soal->id] ?? null;
                    $isBenar = $jawabanKu == $soal->kunci;
                @endphp

                <div class="mb-4 pb-3 border-bottom">
                    <h6 class="mb-3">
                        <span class="badge {{ $isBenar ? 'badge-success' : 'badge-danger' }} mr-2">
                            {{ $index + 1 }}
                        </span>
                        {!! nl2br(e($soal->pertanyaan)) !!}
                    </h6>

                    <div class="ml-4">
                        <div class="alert {{ $isBenar ? 'alert-light' : 'alert-danger' }} p-2 mb-1">
                            <strong>Jawaban Kamu:</strong> {{ strtoupper($jawabanKu ?? '-') }} 
                            @if(!$isBenar) <i class="fas fa-times-circle text-danger"></i> @else <i class="fas fa-check-circle text-success"></i> @endif
                        </div>
                        
                        @if(!$isBenar)
                            <div class="alert alert-success p-2">
                                <strong>Kunci Jawaban:</strong> {{ strtoupper($soal->kunci) }}
                                <br>
                                <small>
                                    ({{ $soal->kunci == 'a' ? $soal->pil_a ?? $soal->a : '' }}
                                     {{ $soal->kunci == 'b' ? $soal->pil_b ?? $soal->b : '' }}
                                     {{ $soal->kunci == 'c' ? $soal->pil_c ?? $soal->c : '' }}
                                     {{ $soal->kunci == 'd' ? $soal->pil_d ?? $soal->d : '' }})
                                </small>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layouts>