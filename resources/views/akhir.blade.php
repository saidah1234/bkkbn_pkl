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
            color: #1f3a52;
            background: linear-gradient(90deg, #ffc2d4 0%, #a8e6f0 100%);
            border: none;
        }
        .btn-pastel:hover {
            color: #162b3d;
            background: linear-gradient(90deg, #ffb0c8 0%, #92dce8 100%);
        }
    </style>
</head>
<body class="d-flex align-items-center py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5 text-center">
            <div class="shadow-sm p-5 done-card">
                <h3 class="fw-bold pastel-title mb-2">Terima Kasih</h3>
                <p class="text-muted mb-4">Anda telah keluar dari halaman BKKBN. Semoga aktivitas PKL dan pendataan berjalan lancar.</p>
                <div>
                    <a href="{{ route('login') }}" class="btn btn-pastel">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>