
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
            min-height: 100vh;
        }

        .pastel-nav {
            background: linear-gradient(90deg, #f7b2c8 0%, #9ce3ef 100%);
            min-height: 95px;
        }

        /* LOGO BKKBN */
        .navbar-logo {
            height: 75px;
            width: auto;
            max-width: 420px;
            object-fit: contain;
            display: block;
        }

        .pastel-title {
            color: #4a6fa5;
        }

        .card-soft {
            border-radius: 16px;
            background-color: rgba(255,255,255,.96);
            border: 1px solid rgba(255,192,203,.45);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border-color: #d8eff8;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6399d6;
            box-shadow: 0 0 0 .2rem rgba(74,144,226,.22);
        }

        .btn-pastel {
            border-radius: 10px;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg,#2b6cb0,#4a90e2);
            border: none;
            box-shadow: 0 4px 12px rgba(43,108,176,.22);
        }

        .btn-pastel:hover {
            color: white;
            background: linear-gradient(135deg,#235891,#3a7bc8);
        }

        .btn-import {
            background: linear-gradient(135deg,#16865b,#20a875);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 17px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-import:hover {
            background: linear-gradient(135deg,#116d49,#188d61);
            color: white;
            transform: translateY(-2px);
        }

        .btn-data-impor {
            background: white;
            color: #3478bd;
            border: 1px solid #9cc5e8;
            border-radius: 10px;
            padding: 10px 17px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-data-impor:hover {
            background: #eaf5ff;
            color: #235891;
        }

        .stat-card {
            border-radius: 16px;
            background: rgba(255,255,255,.97);
            border: 1px solid rgba(255,255,255,.8);
            padding: 20px;
            height: 100%;
            box-shadow: 0 4px 12px rgba(70,100,130,.06);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 16px rgba(70,100,130,.1);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .icon-blue { background: #e3f1ff; color: #3478bd; }
        .icon-yellow { background: #fff4d6; color: #d69b16; }
        .icon-green { background: #dcf7e9; color: #198754; }
        .icon-red { background: #ffe3e3; color: #dc3545; }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #344b65;
            margin-top: 12px;
            margin-bottom: 2px;
        }

        .stat-label {
            font-size: 13px;
            color: #77899b;
        }

        .table-scroll-box {
            height: 300px;
            overflow: auto;
            border-radius: 12px;
            border: 1px solid #e2eff5;
        }

        .table-scroll-box table {
            min-width: 1050px;
        }

        .table-scroll-box::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        .table-scroll-box::-webkit-scrollbar-track {
            background: #f4fafe;
            border-radius: 10px;
        }

        .table-scroll-box::-webkit-scrollbar-thumb {
            background: #b7d7ec;
            border-radius: 10px;
        }

        .table-scroll-box thead th {
            position: sticky;
            top: 0;
            background-color: #eef8fc;
            color: #2c4763;
            z-index: 2;
            white-space: nowrap;
            font-size: .875rem;
        }

        .table-pastel td {
            vertical-align: middle;
            font-size: .875rem;
        }

        .col-nowrap { white-space: nowrap; }

        .col-alamat {
            min-width: 200px;
            max-width: 280px;
        }

        .aksi-select { min-width: 122px; }

        .checkbox-column {
            width: 45px;
            text-align: center;
        }

        @media(max-width:576px) {
            .pastel-nav {
                min-height: 75px;
            }

            .navbar-logo {
                height: 55px;
                max-width: 250px;
            }

            .stat-number {
                font-size: 24px;
            }

            .dashboard-heading {
                align-items: flex-start !important;
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-light pastel-nav shadow-sm mb-4">
    <div class="container d-flex justify-content-between align-items-center">

        {{-- LOGO BKKBN --}}
        <a href="{{ route('halaman.tengah') }}" class="navbar-brand mb-0">
            <img
                src="{{ asset('images/bkkbn1.png') }}"
                alt="Logo Kementerian Kependudukan dan Pembangunan Keluarga BKKBN"
                class="navbar-logo"
            >
        </a>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-dark text-uppercase px-2 py-2 shadow-sm">
                {{ $user->role }}
            </span>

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

    <div class="shadow-sm card-soft p-4 mb-4">
        <h3 class="fw-bold pastel-title mb-1">
            Selamat Datang di BKKBN
        </h3>

        <p class="text-muted mb-0">
            Halo, <strong>{{ $user->name }}</strong>
            ({{ strtoupper($user->role) }}).
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('status'))
        <div class="alert alert-success rounded-3">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DASHBOARD ADMIN --}}
    @if($user->role === 'admin')

        <div class="mb-4">

            <div class="mb-3">
                <h5 class="fw-bold pastel-title mb-1">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard Admin
                </h5>

                <p class="text-muted small mb-0">
                    Ringkasan data pendaftaran yang dikelola dalam sistem.
                </p>
            </div>

            <div class="row g-3">

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="stat-label fw-semibold">Total Anggota</span>
                            <div class="stat-icon icon-blue">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalAnggota, 0, ',', '.') }}
                        </div>

                        <div class="stat-label">
                            Seluruh data pendaftaran
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="stat-label fw-semibold">Menunggu</span>
                            <div class="stat-icon icon-yellow">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalMenunggu, 0, ',', '.') }}
                        </div>

                        <div class="stat-label">
                            Menunggu pemeriksaan
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="stat-label fw-semibold">Disetujui</span>
                            <div class="stat-icon icon-green">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalDisetujui, 0, ',', '.') }}
                        </div>

                        <div class="stat-label">
                            Pendaftaran diterima
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="stat-label fw-semibold">Ditolak</span>
                            <div class="stat-icon icon-red">
                                <i class="bi bi-x-circle-fill"></i>
                            </div>
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalDitolak, 0, ',', '.') }}
                        </div>

                        <div class="stat-label">
                            Pendaftaran ditolak
                        </div>
                    </div>
                </div>

            </div>
        </div>

    @endif

    <div class="row g-4">

        {{-- FORM PENDAFTARAN USER --}}
        @if($user->role === 'user')

            <div class="col-md-5">
                <div class="shadow-sm card-soft p-4">

                    <h5 class="fw-bold pastel-title mb-3">
                        Form Pendaftaran PK / Layanan
                    </h5>

                    <form action="{{ route('pendaftaran.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-medium">
                                NIK (16 Digit)
                            </label>

                            <input
                                type="text"
                                name="nik"
                                maxlength="16"
                                minlength="16"
                                pattern="[0-9]{16}"
                                inputmode="numeric"
                                class="form-control"
                                placeholder="Masukkan 16 digit NIK"
                                value="{{ old('nik') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-medium">
                                Nama Kepala Keluarga
                            </label>

                            <input
                                type="text"
                                name="nama_kepala_keluarga"
                                class="form-control"
                                placeholder="Nama lengkap kepala keluarga"
                                value="{{ old('nama_kepala_keluarga') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-medium">
                                Jenis Pendaftaran / Program
                            </label>

                            <select name="jenis_layanan" class="form-select" required>
                                <option value="">Pilih Program</option>

                                <option value="Pendataan Keluarga (PK)"
                                    @selected(old('jenis_layanan') === 'Pendataan Keluarga (PK)')>
                                    Pendataan Keluarga (PK)
                                </option>

                                <option value="Layanan KB"
                                    @selected(old('jenis_layanan') === 'Layanan KB')>
                                    Layanan KB
                                </option>

                                <option value="Bina Keluarga Balita (BKB)"
                                    @selected(old('jenis_layanan') === 'Bina Keluarga Balita (BKB)')>
                                    Bina Keluarga Balita (BKB)
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-medium">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                rows="3"
                                class="form-control"
                                placeholder="Alamat lengkap"
                                required
                            >{{ old('alamat') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-pastel w-100 py-2">
                            <i class="bi bi-send"></i> Kirim Data
                        </button>

                    </form>

                </div>
            </div>

        @endif

        {{-- TABEL PENDAFTARAN --}}
        <div class="{{ $user->role === 'admin' ? 'col-md-12' : 'col-md-7' }}">

            <div class="shadow-sm card-soft p-4">

                <div class="d-flex justify-content-between align-items-center dashboard-heading mb-4">

                    <div>
                        <h5 class="fw-bold pastel-title mb-1">
                            {{ $user->role === 'admin'
                                ? 'Data Pendaftaran Masuk'
                                : 'Riwayat Pendaftaran Anda' }}
                        </h5>

                        <p class="text-muted small mb-0">
                            {{ $user->role === 'admin'
                                ? 'Kelola dan pantau seluruh data pendaftaran.'
                                : 'Pantau status pendaftaran Anda.' }}
                        </p>
                    </div>

                    @if($user->role === 'admin')
                        <div class="d-flex gap-2 flex-wrap">

                            <a href="{{ route('impor.data') }}"
                               class="btn btn-data-impor">
                                <i class="bi bi-database"></i>
                                Data Impor
                            </a>

                            <a href="{{ route('impor.index') }}"
                               class="btn btn-import">
                                <i class="bi bi-file-earmark-spreadsheet"></i>
                                Impor Data Excel
                            </a>

                        </div>
                    @endif

                </div>

                {{-- PENCARIAN DAN FILTER ADMIN --}}
                @if($user->role === 'admin')

                    <form action="{{ route('halaman.tengah') }}"
                          method="GET"
                          id="filterForm"
                          class="mb-4">

                        <div class="row g-3 mb-3">

                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">
                                    Cari Data Pendaftaran
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari NIK, nama, program, atau alamat..."
                                    value="{{ request('search') }}"
                                >
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">
                                    Cari Tanggal Pendaftaran
                                </label>

                                <input
                                    type="date"
                                    name="tanggal"
                                    class="form-control"
                                    value="{{ request('tanggal') }}"
                                    onchange="this.form.submit()"
                                >
                            </div>

                        </div>

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">
                                    Filter Status
                                </label>

                                <select name="status" class="form-select auto-filter">
                                    <option value="">Semua Status</option>

                                    <option value="Menunggu"
                                        @selected(request('status') === 'Menunggu')>
                                        Menunggu
                                    </option>

                                    <option value="Disetujui"
                                        @selected(request('status') === 'Disetujui')>
                                        Disetujui
                                    </option>

                                    <option value="Ditolak"
                                        @selected(request('status') === 'Ditolak')>
                                        Ditolak
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">
                                    Filter Program
                                </label>

                                <select name="program" class="form-select auto-filter">
                                    <option value="">Semua Program</option>

                                    <option value="Pendataan Keluarga (PK)"
                                        @selected(request('program') === 'Pendataan Keluarga (PK)')>
                                        Pendataan Keluarga (PK)
                                    </option>

                                    <option value="Layanan KB"
                                        @selected(request('program') === 'Layanan KB')>
                                        Layanan KB
                                    </option>

                                    <option value="Bina Keluarga Balita (BKB)"
                                        @selected(request('program') === 'Bina Keluarga Balita (BKB)')>
                                        Bina Keluarga Balita (BKB)
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">
                                    Urutkan Tanggal
                                </label>

                                <select name="sort_tanggal" class="form-select auto-filter">
                                    <option value="desc"
                                        @selected(request('sort_tanggal', 'desc') === 'desc')>
                                        Terbaru
                                    </option>

                                    <option value="asc"
                                        @selected(request('sort_tanggal') === 'asc')>
                                        Terlama
                                    </option>
                                </select>
                            </div>

                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <a href="{{ route('halaman.tengah') }}"
                               class="btn btn-outline-secondary btn-sm px-3">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Reset Filter
                            </a>
                        </div>

                    </form>

                @endif

                {{-- AKSI HAPUS DATA UTAMA --}}
                @if($user->role === 'admin')
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                        <label class="d-flex align-items-center gap-2 mb-0">
                            <input type="checkbox" id="pilihSemuaUtama">
                            <span class="fw-semibold small">
                                Pilih Semua Data
                            </span>
                        </label>

                        <form
                            action="{{ route('pendaftaran.delete') }}"
                            method="POST"
                            id="formHapusUtama"
                            class="mb-0"
                        >
                            @csrf
                            @method('DELETE')

                            <div id="idHapusUtama"></div>

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return konfirmasiHapusUtama()"
                            >
                                <i class="bi bi-trash"></i>
                                Hapus Data Terpilih
                            </button>
                        </form>

                    </div>
                @endif

                {{-- TABEL DATA UTAMA --}}
                <div class="table-responsive table-scroll-box">

                    <table class="table table-hover table-bordered align-middle mb-0 table-pastel">

                        <thead>
                            <tr>

                                @if($user->role === 'admin')
                                    <th class="checkbox-column">Pilih</th>
                                @endif

                                <th>Tanggal Pendaftaran</th>
                                <th>NIK</th>
                                <th>Kepala Keluarga</th>
                                <th>Program</th>
                                <th>Alamat</th>
                                <th>Status</th>

                                @if($user->role === 'admin')
                                    <th>Aksi</th>
                                @endif

                            </tr>
                        </thead>

                        <tbody>

                            @forelse($items as $item)

                                @php
                                    $badgeClass = match($item->status) {
                                        'Disetujui' => 'bg-success',
                                        'Ditolak' => 'bg-danger',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp

                                <tr>

                                    @if($user->role === 'admin')
                                        <td class="checkbox-column">
                                            <input
                                                type="checkbox"
                                                class="checkbox-utama"
                                                value="{{ $item->id }}"
                                            >
                                        </td>
                                    @endif

                                    <td class="col-nowrap">
                                        {{ $item->created_at
                                            ? $item->created_at->format('d-m-Y H:i')
                                            : '-' }}
                                    </td>

                                    <td class="col-nowrap">
                                        {{ $item->nik }}
                                    </td>

                                    <td class="col-nowrap fw-medium">
                                        {{ $item->nama_kepala_keluarga }}
                                    </td>

                                    <td class="col-nowrap">
                                        {{ $item->jenis_layanan }}
                                    </td>

                                    <td class="col-alamat">
                                        {{ $item->alamat }}
                                    </td>

                                    <td class="col-nowrap">
                                        <span class="badge {{ $badgeClass }} px-2 py-1">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    @if($user->role === 'admin')
                                        <td class="col-nowrap">

                                            <form
                                                action="{{ route('pendaftaran.status', $item->id) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <select
                                                    name="status"
                                                    class="form-select form-select-sm aksi-select"
                                                    onchange="this.form.submit()"
                                                >
                                                    <option value="Menunggu"
                                                        @selected($item->status === 'Menunggu')>
                                                        Menunggu
                                                    </option>

                                                    <option value="Disetujui"
                                                        @selected($item->status === 'Disetujui')>
                                                        Disetujui
                                                    </option>

                                                    <option value="Ditolak"
                                                        @selected($item->status === 'Ditolak')>
                                                        Ditolak
                                                    </option>
                                                </select>

                                            </form>

                                        </td>
                                    @endif

                                </tr>

                            @empty

                                <tr>
                                    <td
                                        colspan="{{ $user->role === 'admin' ? 8 : 6 }}"
                                        class="text-center text-muted py-4"
                                    >
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Tidak ada data pendaftaran yang sesuai.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@if($user->role === 'admin')
<script>
    // FILTER OTOMATIS
    document.querySelectorAll('.auto-filter').forEach(function(element) {
        element.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });

    let searchTimer;

    const searchInput = document.querySelector('input[name="search"]');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function() {
                document.getElementById('filterForm').submit();
            }, 500);
        });
    }

    // PILIH SEMUA DATA UTAMA
    const pilihSemuaUtama = document.getElementById('pilihSemuaUtama');
    const checkboxUtama = document.querySelectorAll('.checkbox-utama');

    if (pilihSemuaUtama) {
        pilihSemuaUtama.addEventListener('change', function() {
            checkboxUtama.forEach(function(checkbox) {
                checkbox.checked = pilihSemuaUtama.checked;
            });
        });
    }

    checkboxUtama.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            pilihSemuaUtama.checked =
                checkboxUtama.length > 0 &&
                [...checkboxUtama].every(item => item.checked);
        });
    });

    // KONFIRMASI HAPUS DATA UTAMA
    function konfirmasiHapusUtama() {
        const terpilih = document.querySelectorAll('.checkbox-utama:checked');

        if (terpilih.length === 0) {
            alert('Pilih minimal satu data yang ingin dihapus.');
            return false;
        }

        const konfirmasi = confirm(
            'Apakah kamu yakin ingin menghapus ' +
            terpilih.length +
            ' data dari Data Utama? Data yang dihapus tidak dapat dikembalikan.'
        );

        if (!konfirmasi) {
            return false;
        }

        const container = document.getElementById('idHapusUtama');
        container.innerHTML = '';

        terpilih.forEach(function(checkbox) {
            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = 'data_ids[]';
            input.value = checkbox.value;

            container.appendChild(input);
        });

        return true;
    }
</script>
@endif

</body>
</html>
