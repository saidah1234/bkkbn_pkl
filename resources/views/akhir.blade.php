<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesai - BKKBN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
            min-height: 100vh;
        }
        .done-card {
            border-radius: 18px;
            background-color: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 192, 203, 0.5);
        }
        .pastel-title {
            color: #4a6fa5;
        }
        .btn-pastel {
            border-radius: 10px;
            padding: 0.6rem 1.35rem;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(135deg, #2b6cb0 0%, #4a90e2 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(43, 108, 176, 0.22);
            transition: all 0.2s ease;
        }
        .btn-pastel:hover {
            color: #ffffff;
            background: linear-gradient(135deg, #235891 0%, #3a7bc8 100%);
            box-shadow: 0 6px 14px rgba(43, 108, 176, 0.3);
        }
    </style>
</head>
<body class="d-flex align-items-center py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm p-4 done-card text-center">php 
                <h4 class="fw-bold pastel-title mb-2">Terima Kasih</h4>
                <p class="text-muted small mb-4">Proses Anda telah selesai tercatat di sistem BKKBN.</p>
                <div>
                    <a href="{{ route('halaman.tengah') }}" class="btn btn-pastel">
                        Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>