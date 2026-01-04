
@can('jadwal mengajar')
@include('components.spesifik_menu.partials.menu',[
'icon' => 'calendar',
'parentName' => 'Jadwal',
'childName' => ['Jadwal Kuliah'],
'nameRoute' => ['jadwals.mengajar'],
'countChild' => 1,
])
@endcan





@can('management nilai')
@include('components.spesifik_menu.partials.menu',[
'icon' => 'bar-chart-2',
'parentName' => 'Laporan',
'childName' => ['Nilai'],
'nameRoute' => ['laporan.nilai'],
'countChild' => 1,
])
@endcan

{{-- MENU SERTIFIKAT --}}
{{-- Anda bisa menggunakan @can('jadwal mengajar') atau buat permission baru --}}
@can('jadwal mengajar')
@include('components.spesifik_menu.partials.menu',[
    'icon' => 'award',
    'parentName' => 'Sertifikat',
    'childName' => ['Input Sertifikat'],
    'nameRoute' => ['sertifikat.index'],
    'countChild' => 1,
])
@endcan
