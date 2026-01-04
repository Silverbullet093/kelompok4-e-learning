<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Sertifikat</title>
    <style>
        /* Mengatur ukuran kertas A4 Landscape dan menghilangkan margin default */
        @page { margin: 0px; size: a4 landscape; }
        body { margin: 0px; font-family: sans-serif; }

        /* Mengatur gambar background */
        .certificate-bg {
            /* PENTING: Gunakan public_path agar DOMPDF bisa membaca gambarnya */
            background-image: url('{{ public_path("assets/image/sertifkat-template.png") }}');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            width: 100%;
            height: 100%; /* Tinggi A4 Landscape */
            position: absolute;
            top: 0;
            left: 0;
            z-index: -1;
        }

        /* Kontainer utama untuk mengatur posisi teks absolut */
        .content-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            text-align: center;
            color: #1f3c88; /* Warna biru tua dari template */
        }

        /* --- PENGATURAN POSISI TEKS (Silakan sesuaikan nilai 'top' jika kurang pas) --- */

        /* Nama Penerima (Mahasiswa) */
        .recipient-name {
            position: absolute;
            width: 100%;
            top: 48%; /* Mengatur posisi vertikal (semakin besar makin ke bawah) */
            font-size: 36px;
            font-weight: bold;
            text-transform: uppercase;
            /* color: #e67e22; Opsional: jika ingin warna oranye seperti 'OF ACHIEVEMENT' */
        }

        /* Teks Tambahan (Misal Status Kompetensi/Nilai) */
        .recipient-status {
            position: absolute;
            width: 80%;
            left: 10%; /* Agar di tengah */
            top: 58%;
            font-size: 18px;
            color: #555;
            line-height: 1.5;
        }

        /* Bagian Tanda Tangan Kiri (DIRECTOR) */
        .signatory-left {
            position: absolute;
            bottom: 12%;
            left: 15%;
            width: 25%;
            text-align: center;
        }

        /* Bagian Tanda Tangan Kanan (MANAGER - Diisi Nama Dosen) */
        .signatory-right {
            position: absolute;
            bottom: 12%;
            right: 15%;
            width: 25%;
            text-align: center;
        }

        .sign-name { font-weight: bold; font-size: 18px; border-top: 2px solid #1f3c88; padding-top: 10px; }
        .sign-title { font-size: 14px; color: #555; }
    </style>
</head>
<body>
    {{-- Div untuk Background Gambar --}}
    <div class="certificate-bg"></div>

    {{-- Div untuk Teks di atas gambar --}}
    <div class="content-overlay">

        {{-- Nama Mahasiswa --}}
        <div class="recipient-name">
            {{ $sertifikat->mahasiswa->nama ?? 'Nama Mahasiswa Tidak Ditemukan' }}
        </div>

        {{-- Status Kompetensi & Nilai --}}
        <div class="recipient-status">
            Has successfully completed the assessment with a score of <b>{{ $sertifikat->nilai }}</b>.<br>
            Status: <b>{{ strtoupper($sertifikat->status) }}</b>.
        </div>

        {{-- Tanda Tangan Kiri (Contoh Statis: Direktur/Kaprodi) --}}
        <div class="signatory-left">
            {{-- Anda bisa mengganti nama statis ini --}}
            <div class="sign-name">Salman Abdurrahman</div>
            <div class="sign-title">HEAD OF DEPARTMENT</div>
        </div>

        {{-- Tanda Tangan Kanan (Dosen yang login) --}}
       <div class="signatory-right">
            <div class="sign-name">{{ $sertifikat->dosen->nama ?? 'Nama Dosen' }}</div>
            <div class="sign-title">INSTRUCTOR / DOSEN</div>
        </div>

    </div>
</body>
</html>
