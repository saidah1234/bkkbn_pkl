<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impor Data Excel | BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
            min-height: 100vh;
        }

        .pastel-nav {
            background: linear-gradient(90deg, #f7b2c8 0%, #9ce3ef 100%);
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
    </style>
</head>

<body>

<nav class="navbar navbar-light pastel-nav shadow-sm mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold text-dark">
            <i class="bi bi-building"></i> BKKBN
        </span>

        <span class="badge bg-white text-dark px-3 py-2">
            ADMIN
        </span>
    </div>
</nav>

<div class="container pb-5">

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
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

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

                Status yang diperbolehkan: Menunggu, Disetujui, dan Ditolak.
                Pastikan kolom NIK di Excel menggunakan format Text agar 16 digit tidak berubah.
            </div>

            <div class="d-flex justify-content-end gap-2 flex-wrap">

                <a href="{{ route('impor.data') }}"
                   class="btn btn-outline-primary rounded-3 px-3">
                    <i class="bi bi-database"></i> Lihat Data Impor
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
</html>
=======
</html>b         
>>>>>>> c12d8c187160319dd274a8ff854d4f8f2ae4b9a7
