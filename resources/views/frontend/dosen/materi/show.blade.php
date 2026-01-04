<x-app-layouts title="Daftar Materi">
    <div class="card">
        <div class="card-header">
            <h4>Daftar Materi Kuliah</h4>
            <div class="card-header-action">
                {{-- Tombol untuk kembali ke menu jadwal/buat materi --}}
                <a href="{{ route('jadwal.mengajar') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Materi Baru
                </a>
            </div>
        </div>
        <div class="card-body">
            <x-alert />
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Pertemuan</th>
                            <th>Tipe</th>
                            <th>File / Link</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($materis as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <b>{{ $item->judul }}</b><br>
                                <small class="text-muted">{{ $item->matkul->nm_matkul ?? '-' }} ({{ $item->kelas->kd_kelas ?? '-' }})</small>
                            </td>
                            <td>{{ $item->pertemuan }}</td>
                            <td>
                                @if($item->tipe == 'pdf')
                                    <span class="badge badge-info">PDF</span>
                                @else
                                    <span class="badge badge-danger">YouTube</span>
                                @endif
                            </td>
                            <td>
                                @if($item->tipe == 'pdf')
                                    <a href="{{ asset($item->file_or_link) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                @else
                                    <a href="{{ $item->file_or_link }}" target="_blank" class="btn btn-sm btn-danger">
                                        <i class="fab fa-youtube"></i> Tonton
                                    </a>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    {{-- TOMBOL EDIT --}}
                                    <a href="{{ route('materis.edit', encrypt($item->id)) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    {{-- TOMBOL HAPUS --}}
                                    <form action="{{ route('materis.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus materi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada materi yang diupload.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layouts>