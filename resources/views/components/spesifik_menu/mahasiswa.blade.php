@can('jadwal kuliah')
    @include('components.spesifik_menu.partials.menu',[
        'icon' => 'calendar',
        'parentName' => 'Jadwal',
        // 'nameRoute' => ['jadwalKuliah','jadwalPengganti'],
        'nameRoute' => ['jadwalKuliah'],
        'countChild' => 1,
        // 'childName' => ['Jadwal Kuliah','Jadwal Pengganti'],
        'childName' => ['Jadwal Kuliah'],
        ])
@endcan
@can('jadwal kuliah') {{-- Atau sesuaikan permission mahasiswa --}}
    @include('components.spesifik_menu.partials.menu',[
        'icon' => 'award',
        'parentName' => 'Sertifikat',
        'childName' => ['Sertifikat Saya'],
        'nameRoute' => ['mahasiswa.sertifikat.index'],
        'countChild' => 1,
    ])
@endcan
