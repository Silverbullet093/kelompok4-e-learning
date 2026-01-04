<x-app-layouts title="Sertifikat Saya">
    <div class="section-header">
        <h1>Sertifikat Kompetensi</h1>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Daftar Sertifikat yang Anda Peroleh</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Dosen Pengajar</th>
                            <th>Nilai</th>
                            <th>Status Predikat</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sertifikats as $key => $s)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $s->dosen->nama ?? 'Dosen' }}</td>
                            <td><span class="font-weight-bold">{{ $s->nilai }}</span></td>
                            <td>
                                @if($s->status == 'Sangat Kompeten')
                                    <span class="badge badge-success">Sangat Kompeten</span>
                                @elseif($s->status == 'Kompeten')
                                    <span class="badge badge-primary">Kompeten</span>
                                @else
                                    <span class="badge badge-danger">Belum Kompeten</span>
                                @endif
                            </td>
                            <td>{{ $s->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('mahasiswa.sertifikat.download', $s->id) }}" class="btn btn-primary btn-sm" target="_blank">
                                    <i class="fas fa-download"></i> Download PDF
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i>Belum ada sertifikat yang diterbitkan untuk Anda.</i>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layouts>
