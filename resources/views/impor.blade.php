<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impor Data Excel | BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        body {
            background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
            min-height: 100vh;
        }

        .card-soft {
            border-radius: 16px;
            background: rgba(255,255,255,.97);
            border: 1px solid rgba(255,192,203,.45);
        }

        .pastel-title {
            color: #4a6fa5;
        }

        .form-control {
            border-radius: 10px;
            border-color: #d8eff8;
        }

        .btn-import {
            background: linear-gradient(135deg, #16865b, #20a875);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-import:hover {
            color: white;
            background: linear-gradient(135deg, #116d49, #188d61);
        }

        .upload-area {
            border: 2px dashed #a9cfe3;
            border-radius: 14px;
            background: #f8fcff;
            padding: 35px 20px;
            text-align: center;
        }

        .upload-icon {
            font-size: 48px;
            color: #4a90e2;
        }

        .upload-area .form-control {
            max-width: 500px;
            margin: 0 auto;
            text-align: left;
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-light pastel-nav shadow-sm mb-4">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="{{ route('halaman.tengah') }}" class="navbar-brand mb-0">
            <img
                src="{{ asset('images/bkkbn1.png') }}"
                alt="Logo Kementerian Kependudukan dan Pembangunan Keluarga BKKBN"
                class="navbar-logo"
            >
        </a>

        <div class="d-flex align-items-center gap-2">

            <span class="badge bg-white text-dark text-uppercase px-2 py-2 shadow-sm">
                {{ auth()->user()->role }}
            </span>

            <a href="{{ route('halaman.tengah') }}"
               class="btn btn-sm btn-outline-secondary rounded-3 px-3">
                <i class="bi bi-house-door"></i> Dashboard
            </a>

            <form action="{{ route('keluar') }}" method="POST" class="mb-0">
                @csrf

                <button type="submit" class="btn btn-sm btn-danger rounded-3 px-3">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>

        </div>

    </div>
</nav>

<div class="container pb-5">

    {{-- HEADER --}}
    <div class="card-soft shadow-sm p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h4 class="fw-bold pastel-title mb-1">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                    Impor Data Excel
                </h4>

                <p class="text-muted mb-0">
                    Upload file Excel untuk memasukkan data ke daftar sementara.
                </p>
            </div>

            <a href="{{ route('halaman.tengah') }}"
               class="btn btn-outline-secondary rounded-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

        </div>

    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong><i class="bi bi-exclamation-circle me-1"></i> Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success rounded-3">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger rounded-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- FORM UPLOAD --}}
    <div class="card-soft shadow-sm p-4">

        <h5 class="fw-bold pastel-title mb-2">
            Upload File Excel
        </h5>

        <p class="text-muted small mb-4">
            Data akan diperiksa terlebih dahulu sebelum dapat dipindahkan ke Data Utama.
        </p>

        <form action="{{ route('impor.upload') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="upload-area mb-4">

                <i class="bi bi-cloud-arrow-up upload-icon"></i>

                <h6 class="fw-bold mt-3">
                    Pilih File Excel
                </h6>

                <p class="text-muted small">
                    Format yang didukung: XLSX, CSV, atau TXT. Maksimal 5 MB.
                </p>

                <input
                    type="file"
                    name="file"
                    id="file"
                    class="form-control"
                    accept=".xlsx,.csv,.txt"
                    required
                >

                <div id="fileName" class="small text-success mt-2"></div>

            </div>

            {{-- PETUNJUK FORMAT EXCEL --}}
            <div class="alert alert-info rounded-3 small">

                <strong>Pastikan urutan kolom Excel sesuai:</strong>

                <ol class="mt-2 mb-0">
                    <li>No</li>
                    <li>Tanggal</li>
                    <li>NIK</li>
                    <li>Nama Kepala Keluarga</li>
                    <li>Jenis Layanan</li>
                    <li>Alamat</li>
                    <li>Status</li>
                </ol>

                <hr>

                <strong>Status yang diperbolehkan:</strong>
                Menunggu, Disetujui, dan Ditolak.

                <p class="mb-0 mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Pastikan kolom NIK di Excel menggunakan format Text agar 16 digit tidak berubah.
                </p>

            </div>

            {{-- TOMBOL --}}
            <div class="d-flex justify-content-end gap-2 flex-wrap">

                <a href="{{ route('impor.data') }}"
                   class="btn btn-outline-primary rounded-3 px-3">
                    <i class="bi bi-database"></i>
                    Lihat Data Impor
                </a>

                <button type="submit" class="btn btn-import px-4 py-2">
                    <i class="bi bi-upload"></i>
                    Upload dan Periksa Data
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    document.getElementById('file').addEventListener('change', function() {

        const fileName = this.files.length
            ? 'File dipilih: ' + this.files[0].name
            : '';

        document.getElementById('fileName').textContent = fileName;

    });
</script>

</body>
<<<<<<< HEAD
<<<<<<< HEAD
</html>
=======
</html>b         
>>>>>>> c12d8c187160319dd274a8ff854d4f8f2ae4b9a7
=======
</html>
>>>>>>> 66a86694b12d7c745bb5607a60eb264af5998413
