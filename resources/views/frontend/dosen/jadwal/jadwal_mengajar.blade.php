<x-app-layouts title="Jadwal Kuliah">
    @push('styles')
    <style>
        td:nth-child(2) {
            width: 20px;
            text-align: center
        }
    </style>
    @endpush
    <div class="row">
        @foreach ($jadwals as $jadwal)
        <div class="col-12 col-md-4 col-lg-4">
            <div class="pricing{{ $jadwal->hari == hariIndo() ? ' pricing-highlight' : '' }}">
                <div class="pricing-title">
                    {{ $jadwal->jam_masuk .'-'.$jadwal->jam_keluar }}
                </div>
                <div class="pricing-padding">
                    <div class="pricing-price">
                        <div>{{ strtoupper($jadwal->hari) }}</div>
                        {{-- AMAN: Pakai tanda tanya --}}
                        <div>{{ $jadwal->matkul?->nm_matkul ?? 'Matkul Tidak Ditemukan' }}</div>
                    </div>
                    <div>
                        <div class="py-4">
                            <p class="clearfix">
                                <span class="float-left font-bold">Kelas</span>
                                <span class="float-right text-muted">
                                    {{ $jadwal->kelas?->kd_kelas ?? 'Kelas Dihapus' }}
                                </span>
                            </p>
                            <p class="clearfix">
                                <span class="float-left font-bold">Nama Dosen</span>
                                <span class="float-right text-muted">
                                    {{-- PERBAIKAN: Tambahkan ? agar tidak error jika dosen dihapus --}}
                                    {{ $jadwal->dosen?->nama ?? 'Dosen Kosong' }}
                                </span>
                            </p>
                            <p class="clearfix">
                                <span class="float-left font-bold">Kode Matkul</span>
                                <span class="float-right text-muted">
                                    {{ $jadwal->matkul?->kd_matkul ?? '-' }}
                                </span>
                            </p>
                            <p>
                                <span class="float-left font-bold">SKS</span>
                                <span class="float-right text-muted">
                                    {{ $jadwal->matkul?->sks ?? 0 }}    
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                {{-- TOMBOL SELALU AKTIF (Tanpa batasan Jam) --}}
                <div class="pricing-cta">
                   <a href="{{ route('dosen.mengajar', encrypt($jadwal->id)) }}" class="btn btn-primary">
                    <i class="fas fa-chalkboard-teacher"></i> Masuk / Upload Materi
                </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @push('lastScripts')
    <script src="{{ asset('assets/bundles/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/js/page/sweetalert.js') }}"></script>
    @endpush
</x-app-layouts>