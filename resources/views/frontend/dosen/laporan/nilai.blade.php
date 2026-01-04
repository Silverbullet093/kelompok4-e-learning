<x-app-layouts title="Laporan Nilai Mahasiswa">
    @push('styles')
        <style>
            td:nth-child(1) {
                width: 12em;
                min-width: 12em;
                word-break: break-all;
            }
            .bg-rata-rata {
                background-color: #fff3cd; /* Kuning soft */
                font-weight: bold;
                color: #856404;
                text-align: center;
                vertical-align: middle !important;
            }
        </style>
    @endpush

    <div class="card">
        <div class="card-header">
            <h4>Laporan Nilai Kuis & Rata-rata</h4>
        </div>
        <div class="card-body">
            {{-- Navigasi Tab Kelas --}}
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                @foreach ($kelas as $key => $kls)
                    <li class="nav-item">
                        <a class="nav-link{{ $loop->index == 0 ? ' active' : '' }}" data-toggle="tab"
                            href="#content-{{ $key }}" role="tab" aria-controls="{{ $kls->kd_kelas }}"
                            aria-selected="true">Kelas {{ $kls->kd_kelas }}</a>
                    </li>
                @endforeach
            </ul>

            {{-- Isi Konten Tab --}}
            <div class="tab-content" id="myTabContent">
                @foreach ($kelas as $key => $kls)
                    <div class="tab-pane fade{{ $loop->index == 0 ? ' show active' : '' }}"
                        id="content-{{ $key }}" role="tabpanel" aria-labelledby="{{ $kls->kd_kelas }}-tab">

                        <div class="mt-3 mb-3">
                            <h5>Mata Kuliah: {{ auth()->user()->matkuls->find($kls->pivot->matkul_id)->nm_matkul ?? '-' }}</h5>
                            <a href="#" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Export Excel</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th class="bg-primary text-white text-center" style="vertical-align: middle;">MAHASISWA</th>
                                        {{-- Header Pertemuan 1-16 --}}
                                        @for ($i = 1; $i <= 16; $i++)
                                            <th class="text-center bg-secondary text-white">P{{ $i }}</th>
                                        @endfor
                                        <th class="bg-warning text-dark text-center" style="vertical-align: middle;">RATA-RATA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mahasiswa as $key => $mhs)
                                        {{-- Filter Mahasiswa Sesuai Kelas --}}
                                        @if ($mhs->kelas_id == $kls->id)

                                            {{-- 1. LOGIKA HITUNG RATA-RATA --}}
                                            @php
                                                $totalNilai = 0;
                                                $jumlahKuis = 0;

                                                foreach($mhs->nilais as $n) {
                                                    // Ambil nilai jika kuisnya milik matkul ini
                                                    if($n->kuis && $n->kuis->jadwal && $n->kuis->jadwal->matkul_id == $kls->pivot->matkul_id) {
                                                        $totalNilai += $n->nilai;
                                                        $jumlahKuis++;
                                                    }
                                                }

                                                $rataRata = $jumlahKuis > 0 ? round($totalNilai / $jumlahKuis, 1) : 0;
                                            @endphp
                                            {{-- END LOGIKA RATA-RATA --}}

                                            <tr>
                                                {{-- Kolom Nama Mahasiswa --}}
                                                <td class="font-weight-bold">
                                                    <div class="d-flex align-items-center">
                                                        <img alt="image" class="rounded-circle mr-2" width="30" height="30"
                                                            src="{{ $mhs->foto == 'default.png' ? $mhs->pictureDefault : $mhs->picture }}">
                                                        <div>
                                                            <div style="font-size: 12px;">{{ $mhs->nama }}</div>
                                                            <div class="text-muted" style="font-size: 10px;">{{ $mhs->nim }}</div>
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- 2. LOOPING PERTEMUAN (P1 - P16) --}}
                                                @for ($i = 1; $i <= 16; $i++)
                                                    <td class="text-center p-1" style="vertical-align: middle;">
                                                        @php
                                                            $nilaiFound = '-';

                                                            // Cek apakah mahasiswa punya nilai di pertemuan ke-$i untuk Matkul ini
                                                            foreach($mhs->nilais as $val) {
                                                                if($val->kuis && $val->kuis->jadwal) {
                                                                    $isPertemuanCocok = $val->kuis->pertemuan == $i;
                                                                    $isMatkulCocok = $val->kuis->jadwal->matkul_id == $kls->pivot->matkul_id;

                                                                    if($isPertemuanCocok && $isMatkulCocok) {
                                                                        $nilaiFound = $val->nilai;
                                                                        break;
                                                                    }
                                                                }
                                                            }
                                                        @endphp

                                                        @if($nilaiFound != '-')
                                                            <span class="badge badge-primary font-weight-bold" style="font-size: 11px;">{{ $nilaiFound }}</span>
                                                        @else
                                                            <span class="text-muted" style="font-size: 10px;">-</span>
                                                        @endif
                                                    </td>
                                                @endfor

                                                {{-- Kolom Hasil Rata-rata --}}
                                                <td class="bg-rata-rata">
                                                    {{ $rataRata }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layouts>
