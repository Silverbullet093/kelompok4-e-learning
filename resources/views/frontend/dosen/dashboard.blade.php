<x-app-layouts title="Profile Dosen">
    <div class="row">

        {{-- BAGIAN ATAS: INFORMASI AKUN --}}
        <div class="col-12 mb-4">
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

                        {{-- Nama & Email --}}
                        <h5 class="font-weight-bold mb-1">{{ auth()->user()->nama }}</h5>
                        <p class="text-muted mb-2">{{ auth()->user()->email }}</p>

                        {{-- Badge Role --}}
                        <span class="badge badge-primary px-3 py-1">Dosen</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN BAWAH: FORM EDIT PROFILE --}}
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="text-muted">Edit Profile</h6>
                </div>
                <div class="card-body">
                    <x-alert />

                    <div class="table-responsive">
                        <form action="{{ route('dashboard.dosen_updateProfile') }}" method="post">
                            @csrf
                            <table class="table table-borderless"> {{-- table-borderless agar lebih rapi --}}
                                <tr>
                                    <td style="width: 200px; font-weight: bold;">NIP</td>
                                    <td style="width: 10px;">:</td>
                                    <td>{{ auth()->user()->nip }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;">Nama</td>
                                    <td>:</td>
                                    <td>{{ auth()->user()->nama }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;">Email</td>
                                    <td>:</td>
                                    <td>{{ auth()->user()->email }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;">Password Saat Ini</td>
                                    <td>:</td>
                                    <td>
                                        <input type="password" name="password_saat_ini"
                                            class="form-control @error('password_saat_ini') is-invalid @enderror"
                                            placeholder="Masukan password saat ini" required>
                                        @error('password_saat_ini')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;">Password Baru</td>
                                    <td>:</td>
                                    <td>
                                        <input type="password" name="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Masukan password baru (Opsional)">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;">Konfirmasi Password</td>
                                    <td>:</td>
                                    <td>
                                        <input id="password-confirm" type="password" class="form-control"
                                            name="password_confirmation" placeholder="Ulangi password baru"
                                            autocomplete="new-password">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; vertical-align: top;">Jadwal Mengajar</td>
                                    <td style="vertical-align: top;">:</td>
                                    <td>
                                        <ul class="list-group">
                                            @foreach (auth()->user()->kelas as $mengajar)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>
                                                        <strong>{{ $mengajar->kd_kelas }}</strong> -
                                                        {{ auth()->user()->matkuls->find($mengajar->pivot->matkul_id)->nm_matkul ?? '-' }}
                                                    </span>
                                                    <span class="badge badge-info badge-pill">Kelas</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            </table>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layouts>
