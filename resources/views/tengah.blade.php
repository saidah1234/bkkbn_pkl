
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
            min-height: 100vh;
        }

        /* NAVBAR */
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
            background-color: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 192, 203, 0.45);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border-color: #d8eff8;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6399d6;
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.22);
        }

        .btn-pastel {
            border-radius: 10px;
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

        .table-pastel th {
            background-color: #eef8fc;
            color: #2c4763;
            white-space: nowrap;
        }

        .filter-label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        /* RESPONSIVE HP */
        @media (max-width: 576px) {
            .pastel-nav {
                min-height: 75px;
            }

            .navbar-logo {
                height: 55px;
                max-width: 250px;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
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
                    Keluar
                </button>
            </form>
        </div>

    </div>
</nav>


<div class="container pb-5">

    {{-- SELAMAT DATANG --}}
    <div class="shadow-sm card-soft p-4 mb-4">
        <h3 class="fw-bold pastel-title mb-1">
            Selamat Datang di BKKBN
        </h3>

        <p class="text-muted mb-0">
            Halo, <strong>{{ $user->name }}</strong>
            ({{ strtoupper($user->role) }}).
        </p>
    </div>


    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('status'))
        <div class="alert alert-success rounded-3">
            {{ session('status') }}
        </div>
    @endif


    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="row g-4">

        {{-- FORM PENDAFTARAN USER --}}
        @if ($user->role === 'user')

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
                                pattern="[0-9]{16}"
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
                                <option value="" disabled selected>
                                    Pilih Program
                                </option>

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
                            Kirim Data
                        </button>

                    </form>
                </div>
            </div>

        @endif


        {{-- TABEL PENDAFTARAN --}}
        <div class="{{ $user->role === 'admin' ? 'col-md-12' : 'col-md-7' }}">

            <div class="shadow-sm card-soft p-4">

                <h5 class="fw-bold pastel-title mb-3">
                    {{ $user->role === 'admin'
                        ? 'Data Pendaftaran Masuk (Admin)'
                        : 'Riwayat Pendaftaran Anda' }}
                </h5>


                {{-- PENCARIAN DAN FILTER ADMIN --}}
                @if ($user->role === 'admin')

                    <form
                        action="{{ route('halaman.tengah') }}"
                        method="GET"
                        id="filterForm"
                        class="mb-4"
                    >

                        {{-- BARIS PENCARIAN --}}
                        <div class="row g-3 mb-3">

                            <div class="col-md-8">
                                <label class="form-label filter-label">
                                    Cari Data Pendaftaran
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari NIK, nama kepala keluarga, program, atau alamat..."
                                    value="{{ request('search') }}"
                                >
                            </div>

                            <div class="col-md-4">
                                <label class="form-label filter-label">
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


                        {{-- BARIS FILTER --}}
                        <div class="row g-3">

                            {{-- FILTER STATUS --}}
                            <div class="col-md-3">
                                <label class="form-label filter-label">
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


                            {{-- FILTER PROGRAM --}}
                            <div class="col-md-3">
                                <label class="form-label filter-label">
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


                            {{-- URUT NAMA --}}
                            <div class="col-md-3">
                                <label class="form-label filter-label">
                                    Urutkan Nama
                                </label>

                                <select name="sort_nama" class="form-select auto-filter">
                                    <option value="asc"
                                        @selected(request('sort_nama', 'asc') === 'asc')>
                                        A - Z
                                    </option>

                                    <option value="desc"
                                        @selected(request('sort_nama') === 'desc')>
                                        Z - A
                                    </option>
                                </select>
                            </div>


                            {{-- URUT TANGGAL --}}
                            <div class="col-md-3">
                                <label class="form-label filter-label">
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


                        {{-- RESET FILTER --}}
                        <div class="d-flex justify-content-end mt-3">
                            <a
                                href="{{ route('halaman.tengah') }}"
                                class="btn btn-outline-secondary btn-sm px-3"
                            >
                                Reset Filter
                            </a>
                        </div>

                    </form>

                @endif


                {{-- TABEL DATA --}}
                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle mb-0 table-pastel">

                        <thead>
                            <tr>
                                <th>Tanggal Pendaftaran</th>
                                <th>NIK</th>
                                <th>Kepala Keluarga</th>
                                <th>Program</th>
                                <th>Alamat</th>
                                <th>Status</th>

                                @if ($user->role === 'admin')
                                    <th>Aksi</th>
                                @endif
                            </tr>
                        </thead>


                        <tbody>

                            @forelse ($items as $item)

                                @php
                                    $badgeClass = match($item->status) {
                                        'Disetujui' => 'bg-success',
                                        'Ditolak' => 'bg-danger',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp

                                <tr>

                                    <td class="text-nowrap">
                                        {{ $item->created_at
                                            ? $item->created_at->format('d-m-Y H:i')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $item->nik }}
                                    </td>

                                    <td>
                                        {{ $item->nama_kepala_keluarga }}
                                    </td>

                                    <td>
                                        {{ $item->jenis_layanan }}
                                    </td>

                                    <td>
                                        {{ $item->alamat }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>


                                    {{-- AKSI ADMIN --}}
                                    @if ($user->role === 'admin')

                                        <td>
                                            <form
                                                action="{{ route('pendaftaran.status', $item->id) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <select
                                                    name="status"
                                                    class="form-select form-select-sm"
                                                    onchange="this.form.submit()"
                                                >
                                                    <option
                                                        value="Menunggu"
                                                        @selected($item->status === 'Menunggu')
                                                    >
                                                        Menunggu
                                                    </option>

                                                    <option
                                                        value="Disetujui"
                                                        @selected($item->status === 'Disetujui')
                                                    >
                                                        Disetujui
                                                    </option>

                                                    <option
                                                        value="Ditolak"
                                                        @selected($item->status === 'Ditolak')
                                                    >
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
                                        colspan="{{ $user->role === 'admin' ? 7 : 6 }}"
                                        class="text-center text-muted py-4"
                                    >
                                        Tidak ada data pendaftaran yang ditemukan.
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


{{-- JAVASCRIPT FILTER --}}
@if ($user->role === 'admin')

<script>
    // Filter dan pengurutan langsung diterapkan saat dipilih
    document.querySelectorAll('.auto-filter').forEach(function(element) {
        element.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });

    // Pencarian otomatis setelah pengguna berhenti mengetik
    let searchTimer;

    const searchInput = document.querySelector('input[name="search"]');

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function() {
            document.getElementById('filterForm').submit();
        }, 500);
    });
</script>

@endif

</body>
</html>
