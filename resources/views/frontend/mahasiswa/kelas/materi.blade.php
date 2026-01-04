<x-app-layouts title="Bahan Ajar & Kuis">
    <div class="card">
        <div class="card-body">

            {{-- NAVIGASI TABS --}}
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="materi-tab" data-toggle="tab" href="#materi" role="tab"
                        aria-controls="materi" aria-selected="true">Materi Tambahan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="vidio-tab" data-toggle="tab" href="#vidio" role="tab" aria-controls="vidio"
                        aria-selected="false">Video Pembelajaran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="kuis-tab" data-toggle="tab" href="#kuis" role="tab" aria-controls="kuis"
                        aria-selected="false">Kuis Online</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">

                {{-- 1. KONTEN MATERI PDF --}}
                <div class="tab-pane fade show active" id="materi" role="tabpanel" aria-labelledby="materi-tab">
                    <div class="table-responsive">
                        <h4 class="mt-2">{{ $jadwal->matkul->nm_matkul .' - '. $jadwal->matkul->kd_matkul}}</h4>
                        <hr>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Judul</th>
                                    <th>Pertemuan</th>
                                    <th>Deskripsi</th>
                                    <th>File</th>
                                    <th>Diupload pada</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($materis as $i => $materi)
                                @if ($materi->tipe == 'pdf')
                                <tr {{ $loop->odd ? 'class=bg-light' : '' }}>
                                    <th scope="row">{{ $i + 1 }}</th>
                                    <td style="width: 200px;">{{ $materi->judul }}</td>
                                    <td>{{ $materi->pertemuan }}</td>

                                    <td style="width: 500px;">
                                        {{ $materi->deskripsi }}
                                    </td>
                                    <td>
                                        <a class="dropdown-item has-icon"
                                            href="{{ asset("/storage/$materi->file_or_link") }}" download><i
                                                class="fas fa-download"></i> Download</a>
                                    </td>
                                    {{-- PERBAIKAN DISINI: Menggunakan date() dan strtotime() --}}
                                    <td>{{ date('d M Y', strtotime($materi->created_at)) }}</td>
                                </tr>
                                @endif
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary">Tidak ada materi PDF</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- 2. KONTEN VIDEO --}}
                <div class="tab-pane fade" id="vidio" role="tabpanel" aria-labelledby="vidio-tab">
                    <div class="row mt-4">
                        @forelse ($materis as $materi)
                        @if ($materi->tipe == 'youtube')
                        <div class="col-12 col-md-7 col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>{{ $materi->judul }}</h4>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2 text-muted d-flex justify-content-between">
                                        <small>Pertemuan {{ $materi->pertemuan }}</small>
                                        {{-- PERBAIKAN DISINI: Menggunakan date() dan strtotime() --}}
                                        <small>Tanggal: {{ date('d M Y', strtotime($materi->created_at)) }}</small>
                                    </div>
                                    <div class="chocolat-parent" style="margin: 0 -25px;">
                                        <div class="mb-3">
                                            <iframe frameborder="0" allowfullscreen="1" title="YouTube video player"
                                                class="w-100" height="200" style="object-fit: cover;"
                                                src="https://www.youtube.com/embed/{{ $materi->file_or_link }}"></iframe>
                                        </div>
                                    </div>
                                    <p>{{ Str::limit($materi->deskripsi, 200) }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                        @empty
                        <div class="col-12">
                            <div class="alert alert-info mt-3">
                                Tidak ada video materi
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>

                {{-- 3. KONTEN KUIS --}}
                {{-- 3. KONTEN KUIS (MODIFIKASI: Hanya Durasi) --}}
                <div class="tab-pane fade" id="kuis" role="tabpanel" aria-labelledby="kuis-tab">
                    <div class="table-responsive mt-3">
                        <h4 class="mt-2">Daftar Kuis Online</h4>
                        <hr>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th>Judul Kuis</th>
                                    <th width="15%">Durasi</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($quizzes as $index => $quiz)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="font-weight-bold">{{ $quiz->judul }}</span>
                                        <div class="text-small text-muted">{{ Str::limit($quiz->deskripsi, 100) }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info"><i class="fas fa-clock"></i> {{ $quiz->durasi_menit }} Menit</span>
                                    </td>
                                    <td>
                                      {{-- Cek apakah user sudah mengerjakan kuis ini --}}
                                        @php
                                        $cekNilai = \App\Models\Nilai::where('kuis_id', $quiz->id)
                                                    ->where('mahasiswa_id', Auth::guard('mahasiswa')->id())
                                                    ->first();
                                        @endphp

                                        @if($cekNilai)
                                        {{-- JIKA SUDAH MENGERJAKAN --}}
                                        <a href="{{ route('mahasiswa.kuis.kerjakan', encrypt($quiz->id)) }}" class="btn btn-success btn-sm btn-block">
                                            <i class="fas fa-check-circle"></i> Lihat Nilai ({{ $cekNilai->nilai }})
                                        </a>
                                        @else
                                        {{-- JIKA BELUM MENGERJAKAN --}}
                                        <a href="{{ route('mahasiswa.kuis.kerjakan', encrypt($quiz->id)) }}" class="btn btn-primary btn-sm btn-block">
                                            <i class="fas fa-pen"></i> Kerjakan
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary">
                                        <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                        Belum ada kuis yang tersedia.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>


            </div>
        </div>
    </div>
</x-app-layouts>
