
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Impor | BKKBN</title>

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

        .pastel-title {
            color: #4a6fa5;
        }

        .card-soft {
            border-radius: 16px;
            background: rgba(255,255,255,.97);
            border: 1px solid rgba(255,192,203,.45);
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 18px;
            height: 100%;
            box-shadow: 0 4px 12px rgba(70,100,130,.06);
        }

        .stat-number {
            font-size: 27px;
            font-weight: 700;
            color: #344b65;
        }

        .stat-label {
            font-size: 13px;
            color: #77899b;
        }

        .form-control {
            border-radius: 10px;
            border-color: #d8eff8;
        }

        .form-check-input {
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #198754;
            border-color: #198754;
        }

        .table-scroll-box {
            max-height: 520px;
            overflow: auto;
            border: 1px solid #e2eff5;
            border-radius: 12px;
        }

        .table-scroll-box table {
            min-width: 1200px;
        }

        .table-scroll-box thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #eef8fc;
            color: #2c4763;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .btn-import {
            background: linear-gradient(135deg, #16865b, #20a875);
            color: white;
            border: none;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-import:hover {
            background: linear-gradient(135deg, #116d49, #188d61);
            color: white;
        }

        .btn-blue {
            background: linear-gradient(135deg, #2b6cb0, #4a90e2);
            color: white;
            border: none;
            border-radius: 9px;
        }

        .btn-blue:hover {
            color: white;
            background: #235891;
        }

        .data-row-invalid {
            background-color: #fff8f8;
        }

        .pagination {
            margin-bottom: 0;
        }

        @media(max-width:576px) {
            .header-actions {
                flex-direction: column;
                align-items: stretch !important;
            }

            .stat-number {
                font-size: 23px;
            }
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

    {{-- HEADER --}}
    <div class="card-soft shadow-sm p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center header-actions gap-3">

            <div>
                <h4 class="fw-bold pastel-title mb-1">
                    <i class="bi bi-database"></i>
                    Data Impor Excel
                </h4>

                <p class="text-muted mb-0">
                    Periksa dan pilih data sebelum dimasukkan ke Data Utama.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                <a href="{{ route('impor.index') }}" class="btn btn-blue">
                    <i class="bi bi-upload"></i> Upload Excel
                </a>

                <a href="{{ route('halaman.tengah') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Dashboard
                </a>

            </div>

        </div>

    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-label fw-semibold">
                    Total Data Impor
                </div>

                <div class="stat-number">
                    {{ number_format($totalDataImpor, 0, ',', '.') }}
                </div>

                <div class="stat-label">
                    Data sementara
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-label fw-semibold">
                    Data Valid
                </div>

                <div class="stat-number text-success">
                    {{ number_format($totalValid, 0, ',', '.') }}
                </div>

                <div class="stat-label">
                    Siap dipindahkan
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-label fw-semibold">
                    Bermasalah
                </div>

                <div class="stat-number text-danger">
                    {{ number_format($totalBermasalah, 0, ',', '.') }}
                </div>

                <div class="stat-label">
                    Perlu diperiksa
                </div>
            </div>
        </div>

    </div>


    {{-- DAFTAR DATA --}}
    <div class="card-soft shadow-sm p-4">

        <form action="{{ route('impor.confirm') }}"
              method="POST"
              id="formPindah">

            @csrf

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

                <div>
                    <h5 class="fw-bold pastel-title mb-1">
                        Daftar Data Sementara
                    </h5>

                    <p class="text-muted small mb-0">
                        Pilih data valid yang ingin dimasukkan ke Data Utama.
                    </p>
                </div>

                <span class="badge bg-success-subtle text-success px-3 py-2">
                    <span id="jumlahDipilih">0</span> data dipilih
                </span>

            </div>


            {{-- PILIH SEMUA DAN TOMBOL --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <div class="form-check">
                    <input
                        type="checkbox"
                        class="form-check-input"
                        id="pilihSemua"
                    >

                    <label class="form-check-label fw-semibold" for="pilihSemua">
                        Pilih Semua Data Valid
                    </label>
                </div>

                <button
                    type="submit"
                    class="btn btn-import px-4 py-2"
                    id="btnPindah"
                    disabled
                >
                    <i class="bi bi-database-check"></i>
                    Tambahkan ke Data Utama
                </button>

            </div>


            {{-- TABEL --}}
            <div class="table-responsive table-scroll-box">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th width="45">Pilih</th>
                            <th>Nama File</th>
                            <th>Tanggal</th>
                            <th>NIK</th>
                            <th>Kepala Keluarga</th>
                            <th>Program</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($dataImpor as $item)

                            <tr class="{{ !$item->is_valid ? 'data-row-invalid' : '' }}">

                                <td class="text-center">
                                    @if($item->is_valid)

                                        <input
                                            type="checkbox"
                                            class="form-check-input data-checkbox"
                                            name="data_ids[]"
                                            value="{{ $item->id }}"
                                        >

                                    @else

                                        <i class="bi bi-x-circle-fill text-danger"></i>

                                    @endif
                                </td>

                                <td class="text-nowrap">
                                    {{ $item->nama_file ?? '-' }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $item->tanggal
                                        ? $item->tanggal->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $item->nik ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->nama_kepala_keluarga ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->jenis_layanan ?? '-' }}
                                </td>

                                <td style="min-width:180px">
                                    {{ $item->alamat ?? '-' }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $item->status ?? '-' }}
                                </td>

                                <td style="min-width:230px">

                                    @if($item->is_valid)
                                        <span class="badge bg-success mb-1">
                                            Valid
                                        </span>
                                    @else
                                        <span class="badge bg-danger mb-1">
                                            Bermasalah
                                        </span>
                                    @endif

                                    <div class="small text-muted">
                                        {{ $item->keterangan }}
                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">

                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                                    Belum ada data impor.

                                    <div class="mt-3">
                                        <a href="{{ route('impor.index') }}"
                                           class="btn btn-blue btn-sm px-3">
                                            Upload File Excel
                                        </a>
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

                <div class="small text-muted">
                    Menampilkan {{ $dataImpor->firstItem() ?? 0 }}
                    sampai {{ $dataImpor->lastItem() ?? 0 }}
                    dari {{ $dataImpor->total() }} data.
                </div>

                {{ $dataImpor->links() }}

            </div>

        </form>


        {{-- FORM HAPUS DATA --}}
        <div class="border-top mt-4 pt-3">

            <form action="{{ route('impor.delete') }}"
                  method="POST"
                  id="formHapus">

                @csrf
                @method('DELETE')

                <div id="hapusIds"></div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <span class="small text-muted">
                        Hapus data sementara yang dipilih jika tidak diperlukan.
                    </span>

                    <button type="submit"
                            class="btn btn-outline-danger btn-sm"
                            id="btnHapus"
                            disabled>
                        <i class="bi bi-trash"></i>
                        Hapus Data Terpilih
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>
    const pilihSemua = document.getElementById('pilihSemua');
    const checkboxes = document.querySelectorAll('.data-checkbox');
    const jumlahDipilih = document.getElementById('jumlahDipilih');
    const btnPindah = document.getElementById('btnPindah');
    const btnHapus = document.getElementById('btnHapus');

    function perbaruiPilihan() {
        const terpilih = document.querySelectorAll('.data-checkbox:checked').length;

        jumlahDipilih.textContent = terpilih;

        btnPindah.disabled = terpilih === 0;
        btnHapus.disabled = terpilih === 0;

        pilihSemua.checked =
            checkboxes.length > 0 &&
            terpilih === checkboxes.length;

        pilihSemua.indeterminate =
            terpilih > 0 &&
            terpilih < checkboxes.length;
    }

    pilihSemua.addEventListener('change', function() {
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = pilihSemua.checked;
        });

        perbaruiPilihan();
    });

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', perbaruiPilihan);
    });

    document.getElementById('formPindah').addEventListener('submit', function(event) {
        const jumlah = document.querySelectorAll('.data-checkbox:checked').length;

        if (jumlah === 0) {
            event.preventDefault();
            alert('Pilih minimal satu data valid terlebih dahulu.');
            return;
        }

        if (!confirm('Tambahkan ' + jumlah + ' data terpilih ke Data Utama?')) {
            event.preventDefault();
        }
    });

    document.getElementById('formHapus').addEventListener('submit', function(event) {
        const terpilih = document.querySelectorAll('.data-checkbox:checked');

        if (terpilih.length === 0) {
            event.preventDefault();
            alert('Pilih data yang ingin dihapus terlebih dahulu.');
            return;
        }

        if (!confirm('Hapus ' + terpilih.length + ' data sementara yang dipilih?')) {
            event.preventDefault();
            return;
        }

        const container = document.getElementById('hapusIds');
        container.innerHTML = '';

        terpilih.forEach(function(checkbox) {
            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = 'data_ids[]';
            input.value = checkbox.value;

            container.appendChild(input);
        });
    });

    perbaruiPilihan();
</script>

</body>
</html>
