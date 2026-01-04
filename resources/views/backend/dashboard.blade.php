<x-app-layouts title="Dashboard">
    <div class="row">

        {{-- BAGIAN ATAS: INFORMASI AKUN --}}
        <div class="col-12 mb-4"> {{-- Gunakan col-12 agar full width, mb-4 untuk jarak ke bawah --}}
            <div class="card">
                <div class="card-header">
                    <h6 class="text-muted">Informasi Akun</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column align-items-center text-center">

                        {{-- Foto Profil --}}
                        <img src="{{ auth()->user()->foto == 'default.png' ? auth()->user()->pictureDefault : auth()->user()->picture }}"
                            alt="{{ auth()->user()->nama }}"
                            style="width: 10em; height: 10em; object-fit: cover;"
                            class="img-fluid rounded-circle mb-3 shadow-sm">

                        {{-- Nama User --}}
                        <h5 class="font-weight-bold mb-1">{{ auth()->user()->nama }}</h5>

                        {{-- Email User --}}
                        <p class="text-muted mb-2">{{ auth()->user()->email }}</p>

                        {{-- Status/Role --}}
                        <span class="badge badge-primary px-3 py-1">
                            Active User
                        </span>

                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN BAWAH: STATISTICS (INFORMATION) --}}
      {{-- BAGIAN BAWAH: STATISTICS (INFORMATION) --}}
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="text-muted">Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">

                        {{--
                             CATATAN:
                             - col-12 : 1 kotak per baris (HP)
                             - col-md-6 : 2 kotak per baris (Tablet)
                             - col-lg-4 : 3 kotak per baris (Laptop/PC) -> SESUAI REQUEST
                        --}}

                        {{-- Card Mahasiswa --}}
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card" style="cursor: pointer">
                                <div class="card-body">
                                    <div class="text-center">
                                        <i class="fa fa-user-graduate fa-3x"></i>
                                        <div class="mt-3 font-weight-bold">
                                            <h5>Mahasiswa</h5>
                                        </div>
                                        <div class="text-small text-muted">
                                            <span class="text-primary"><i class="fas fa-caret-up"></i></span>
                                            <h5 style="margin-top: -15px">{{ $mahasiswas }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Dosen --}}
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card" style="cursor: pointer">
                                <div class="card-body">
                                    <div class="text-center">
                                        <i class="fa fa-user fa-3x"></i>
                                        <div class="mt-3 font-weight-bold">
                                            <h5>Dosen</h5>
                                        </div>
                                        <div class="text-small text-muted">
                                            <span class="text-primary"><i class="fas fa-caret-up"></i></span>
                                            <h5 style="margin-top: -15px">{{ $dosens }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Kelas --}}
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card" style="cursor: pointer">
                                <div class="card-body">
                                    <div class="text-center">
                                        <i class="fa fa-layer-group fa-3x"></i>
                                        <div class="mt-3 font-weight-bold">
                                            <h5>Kelas</h5>
                                        </div>
                                        <div class="text-small text-muted">
                                            <span class="text-primary"><i class="fas fa-caret-up"></i></span>
                                            <h5 style="margin-top: -15px">{{ $kelas }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Mata Pelajaran --}}
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card" style="cursor: pointer">
                                <div class="card-body">
                                    <div class="text-center">
                                        <i class="fa fa-book-open fa-3x"></i>
                                        <div class="mt-3 font-weight-bold">
                                            <h5>Mata pelajaran</h5>
                                        </div>
                                        <div class="text-small text-muted">
                                            <span class="text-primary"><i class="fas fa-caret-up"></i></span>
                                            <h5 style="margin-top: -15px">{{ $matkuls }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Universitas --}}
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card" style="cursor: pointer">
                                <div class="card-body">
                                    <div class="text-center">
                                        <i class="fa fa-briefcase fa-3x"></i>
                                        <div class="mt-3 font-weight-bold">
                                            <h5>Universitas</h5>
                                        </div>
                                        <div class="text-small text-muted">
                                            <span class="text-primary"><i class="fas fa-caret-up"></i></span>
                                            <h5 style="margin-top: -15px">{{ $fakultas }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Jadwal --}}
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card" style="cursor: pointer">
                                <div class="card-body">
                                    <div class="text-center">
                                        <i class="fa fa-calendar fa-3x"></i>
                                        <div class="mt-3 font-weight-bold">
                                            <h5>Jadwal</h5>
                                        </div>
                                        <div class="text-small text-muted">
                                            <span class="text-primary"><i class="fas fa-caret-up"></i></span>
                                            <h5 style="margin-top: -15px">{{ $jadwals }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
</x-app-layouts>
