<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Sertifikat</title>
    <style>
        @page { margin: 0px; size: a4 landscape; }
        body { margin: 0px; font-family: sans-serif; }

        /* Mengatur gambar background */
        .certificate-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* Agar gambar background responsif penuh */
        .certificate-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Kontainer teks */
        .content-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            text-align: center;
            color: #1f3c88;
        }

        /* --- POSISI TEKS --- */
        .recipient-name {
            position: absolute;
            width: 100%;
            top: 45%; /* Disesuaikan sedikit ke atas */
            font-size: 36px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .recipient-status {
            position: absolute;
            width: 80%;
            left: 10%;
            top: 55%;
            font-size: 18px;
            color: #555;
            line-height: 1.5;
        }

        .signatory-left {
            position: absolute;
            bottom: 12%;
            left: 15%;
            width: 25%;
            text-align: center;
        }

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
    {{--
        PERBAIKAN UTAMA:
        1. Menggunakan tag <img> alih-alih background css agar lebih kompatibel dengan DOMPDF.
        2. Memperbaiki path: assets/images (pakai 's').
        3. Memperbaiki nama file: sertifikat (bukan sertifkat).
        4. Menggunakan base64_encode agar gambar terbaca 100% di PDF.
    --}}
    <div class="certificate-bg">
        <?php
            $path = public_path('assets/images/sertifikat-template.png');
            $type = pathinfo($path, PATHINFO_EXTENSION);
            // Cek jika file ada untuk mencegah error
            if (file_exists($path)) {
                $data = file_get_contents($path);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            } else {
                $base64 = ''; // Atau url gambar default
            }
        ?>
        <img src="{{ $base64 }}" alt="Background Sertifikat">
    </div>

    <div class="content-overlay">
        {{-- Nama Mahasiswa --}}
        <div class="recipient-name">
            {{ $sertifikat->mahasiswa->nama ?? 'Nama Mahasiswa' }}
        </div>

        {{-- Status Kompetensi --}}
        <div class="recipient-status">
            Has successfully completed the assessment with a score of <b>{{ $sertifikat->nilai }}</b>.<br>
            Status: <b>{{ strtoupper($sertifikat->status) }}</b>.
        </div>

        {{-- Tanda Tangan Kiri --}}
        <div class="signatory-left">
            <div class="sign-name">Salman Abdurrahman</div>
            <div class="sign-title">HEAD OF DEPARTMENT</div>
        </div>

        {{-- Tanda Tangan Kanan --}}
        <div class="signatory-right">
            <div class="sign-name">{{ $sertifikat->dosen->nama ?? 'Nama Dosen' }}</div>
            <div class="sign-title">INSTRUCTOR / DOSEN</div>
        </div>
    </div>
</body>
</html> 
