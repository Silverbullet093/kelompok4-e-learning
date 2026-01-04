<x-app-layouts title="Jadwal Kuliah">
  <div class="card">
      <div class="card-header">
          <h4>Tabel Jadwal</h4>
          <div class="card-header-action">
              {{-- Tombol Tambah --}}
              <a href="{{ route('jadwals.create') }}" class="btn btn-primary">
                  <i class="fas fa-plus"></i> Tambah Jadwal
              </a>
          </div>
      </div>
      <div class="card-body">
          <div class="table-responsive">
              <table class="table table-striped">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Hari</th>
                          <th>Kelas</th>
                          <th>Dosen</th>
                          <th>Matkul</th>
                          <th>Jam</th>
                          <th>Aksi</th>
                      </tr>
                  </thead>
                  {{-- LOOPING DATA DARI CONTROLLER DI SINI --}}
                  <tbody>
                      @forelse($jadwals as $index => $jadwal)
                      <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $jadwal->hari }}</td>
                          <td>{{ $jadwal->kelas?->kd_kelas ?? '-' }}</td>
                          <td>{{ $jadwal->dosen?->nama ?? '-' }}</td>
                          <td>{{ $jadwal->matkul?->nm_matkul ?? '-' }}</td>
                          <td>{{ $jadwal->jam_masuk }} - {{ $jadwal->jam_keluar }}</td>
                          <td>
                            {{-- TOMBOL EDIT --}}
                            <a href="{{ route('jadwals.edit', $jadwal->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        
                            {{-- TOMBOL HAPUS --}}
                            <form action="{{ route('jadwals.destroy', $jadwal->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                      </tr>
                      @empty
                      <tr><td colspan="7" class="text-center">Data Kosong</td></tr>
                      @endforelse
                  </tbody>
              </table>
          </div>
      </div>
  </div>
</x-app-layouts>