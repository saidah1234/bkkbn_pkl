
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        #modalEditAdmin .modal-content {
            border: none;
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.16);
            overflow: hidden;
        }

        #modalEditAdmin .modal-header {
            border-bottom: 1px solid #eef2f7;
            padding: 1.15rem 1.5rem;
            background: linear-gradient(135deg, #f0f7ff 0%, #fdf2f8 100%);
        }

        #modalEditAdmin .modal-icon-badge {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.12);
            font-size: 1.1rem;
        }

        #modalEditAdmin .modal-body {
            padding: 1.35rem 1.5rem;
        }

        #modalEditAdmin .form-label {
            color: #334155;
            margin-bottom: 0.35rem;
        }

        #modalEditAdmin .form-control,
        #modalEditAdmin .form-select {
            border-radius: 12px;
            border-color: #e2e8f0;
            padding: 0.55rem 0.85rem;
            font-size: 0.92rem;
        }

        #modalEditAdmin .form-control:focus,
        #modalEditAdmin .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 0.22rem rgba(59, 130, 246, 0.12);
        }

        #modalEditAdmin .alert-soft-info {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            color: #475569;
        }

        #modalEditAdmin .modal-footer {
            border-top: 1px solid #eef2f7;
            padding: 1rem 1.5rem 1.25rem;
            background-color: #ffffff;
        }

        #modalEditAdmin .btn {
            border-radius: 12px;
            padding: 0.52rem 1.05rem;
            font-weight: 500;
        }

        #modalHapusAdmin .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14);
        }

        #notifCustomTengah {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
            background: #ffffff;
            color: #1e293b;
            padding: 0.75rem 1rem;
            max-width: 360px;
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
                alt="Logo BKKBN"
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

    {{-- SAMBUTAN --}}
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

                {{-- TOTAL ANGGOTA --}}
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


                {{-- MENUNGGU --}}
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


                {{-- DISETUJUI --}}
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


                {{-- DITOLAK --}}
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

                        {{-- NIK --}}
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


                        {{-- NAMA --}}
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


                        {{-- PROGRAM --}}
                        <div class="mb-3">
                            <label class="form-label small fw-medium">
                                Jenis Pendaftaran / Program
                            </label>

                            <select name="jenis_layanan" class="form-select" required>

                                <option value="">Pilih Program</option>

                                <option
                                    value="Pendataan Keluarga (PK)"
                                    @selected(old('jenis_layanan') === 'Pendataan Keluarga (PK)')
                                >
                                    Pendataan Keluarga (PK)
                                </option>

                                <option
                                    value="Layanan KB"
                                    @selected(old('jenis_layanan') === 'Layanan KB')
                                >
                                    Layanan KB
                                </option>

                                <option
                                    value="Bina Keluarga Balita (BKB)"
                                    @selected(old('jenis_layanan') === 'Bina Keluarga Balita (BKB)')
                                >
                                    Bina Keluarga Balita (BKB)
                                </option>

                            </select>
                        </div>


                        {{-- ALAMAT --}}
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


                {{-- JUDUL TABEL DAN TOMBOL --}}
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

                            <a
                                href="{{ route('impor.data') }}"
                                class="btn btn-data-impor"
                            >
                                <i class="bi bi-database"></i>
                                Data Impor
                            </a>

                            <a
                                href="{{ route('impor.index') }}"
                                class="btn btn-import"
                            >
                                <i class="bi bi-file-earmark-spreadsheet"></i>
                                Impor Data Excel
                            </a>

                        </div>

                    @endif

                </div>



                {{-- PENCARIAN DAN FILTER ADMIN --}}
                @if($user->role === 'admin')

                    <form
                        action="{{ route('halaman.tengah') }}"
                        method="GET"
                        id="filterForm"
                        class="mb-4"
                    >

                        <div class="row g-3 mb-3">

                            {{-- PENCARIAN --}}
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


                            {{-- TANGGAL --}}
                            <div class="col-md-4">

                                <label class="form-label small fw-semibold">
                                    Cari Tanggal Pendaftaran
                                </label>

                                <input
                                    type="date"
                                    name="tanggal"
                                    class="form-control"
                                    value="{{ request('tanggal') }}"
                                >

                            </div>

                        </div>


                        <div class="row g-3">

                            {{-- STATUS --}}
                            <div class="col-md-4">

                                <label class="form-label small fw-semibold">
                                    Filter Status
                                </label>

                                <select name="status" class="form-select auto-filter">

                                    <option value="">Semua Status</option>

                                    <option
                                        value="Menunggu"
                                        @selected(request('status') === 'Menunggu')
                                    >
                                        Menunggu
                                    </option>

                                    <option
                                        value="Disetujui"
                                        @selected(request('status') === 'Disetujui')
                                    >
                                        Disetujui
                                    </option>

                                    <option
                                        value="Ditolak"
                                        @selected(request('status') === 'Ditolak')
                                    >
                                        Ditolak
                                    </option>

                                </select>

                            </div>


                            {{-- PROGRAM --}}
                            <div class="col-md-4">

                                <label class="form-label small fw-semibold">
                                    Filter Program
                                </label>

                                <select name="program" class="form-select auto-filter">

                                    <option value="">Semua Program</option>

                                    <option
                                        value="Pendataan Keluarga (PK)"
                                        @selected(request('program') === 'Pendataan Keluarga (PK)')
                                    >
                                        Pendataan Keluarga (PK)
                                    </option>

                                    <option
                                        value="Layanan KB"
                                        @selected(request('program') === 'Layanan KB')
                                    >
                                        Layanan KB
                                    </option>

                                    <option
                                        value="Bina Keluarga Balita (BKB)"
                                        @selected(request('program') === 'Bina Keluarga Balita (BKB)')
                                    >
                                        Bina Keluarga Balita (BKB)
                                    </option>

                                </select>

                            </div>


                            {{-- URUTKAN TANGGAL --}}
                            <div class="col-md-4">

                                <label class="form-label small fw-semibold">
                                    Urutkan Tanggal
                                </label>

                                <select name="sort_tanggal" class="form-select auto-filter">

                                    <option
                                        value="desc"
                                        @selected(request('sort_tanggal', 'desc') === 'desc')
                                    >
                                        Terbaru
                                    </option>

                                    <option
                                        value="asc"
                                        @selected(request('sort_tanggal') === 'asc')
                                    >
                                        Terlama
                                    </option>

                                </select>

                            </div>

                        </div>


                        {{-- RESET FILTER --}}
                        <div class="d-flex justify-content-end mt-3">

                            <a
                                href="{{ route('halaman.tengah') }}"
                                id="resetFilter"
                                class="btn btn-outline-secondary btn-sm px-3"
                            >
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



                {{-- AREA TABEL DAN LOADER --}}
                <div id="areaTabel" class="position-relative">

                    {{-- LOADER --}}
                    <div
                        id="loaderTabel"
                        class="position-absolute top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center"
                        style="
                            background: rgba(255,255,255,0.75);
                            z-index: 10;
                            min-height: 180px;
                        "
                    >

                        <div class="text-center">

                            <div class="spinner-border text-primary" role="status"></div>

                            <div class="small text-muted mt-2">
                                Memuat data...
                            </div>

                        </div>

                    </div>


                    {{-- ISI TABEL --}}
                    <div id="isiTabel">

                        @include('partials.tabel-pendaftaran')

                    </div>

                </div>


            </div>

        </div>

    </div>

</div>


{{-- MODAL EDIT & KONFIRMASI ADMIN DI TENGAH LAYAR --}}
@if($user->role === 'admin')
<div class="modal fade" id="modalEditAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="formEditAdmin" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="modal-header align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <span class="modal-icon-badge">
                            <i class="bi bi-pencil-square"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Edit & Konfirmasi Data Pendaftaran</h5>
                            <small class="text-muted">Periksa kembali data sebelum disimpan ke database</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="adminEditNik" class="form-label small fw-semibold">NIK (16 Digit)</label>
                            <input type="text" name="nik" id="adminEditNik" class="form-control" maxlength="16" required>
                        </div>

                        <div class="col-md-6">
                            <label for="adminEditNamaKk" class="form-label small fw-semibold">Nama Kepala Keluarga</label>
                            <input type="text" name="nama_kepala_keluarga" id="adminEditNamaKk" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="adminEditLayanan" class="form-label small fw-semibold">Program / Jenis Layanan</label>
                            <select name="jenis_layanan" id="adminEditLayanan" class="form-select" required>
                                <option value="Pendataan Keluarga (PK)">Pendataan Keluarga (PK)</option>
                                <option value="Layanan KB">Layanan KB</option>
                                <option value="Bina Keluarga Balita (BKB)">Bina Keluarga Balita (BKB)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="adminEditStatus" class="form-label small fw-semibold">Status</label>
                            <select name="status" id="adminEditStatus" class="form-select">
                                <option value="Menunggu">Menunggu</option>
                                <option value="Disetujui">Disetujui</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="adminEditAlamat" class="form-label small fw-semibold">Alamat</label>
                            <textarea name="alamat" id="adminEditAlamat" rows="2" class="form-control" required></textarea>
                        </div>

                        <div class="col-12">
                            <div class="alert-soft-info small p-3 mb-0 d-flex align-items-center gap-2">
                                <i class="bi bi-info-circle text-primary fs-6"></i>
                                <span>Klik <strong>Ya, Simpan Perubahan</strong> untuk memperbarui data utama ini.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Ya, Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS SEDERHANA --}}
<div class="modal fade" id="modalHapusAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header py-3">
                <h6 class="modal-title fw-bold mb-0">Konfirmasi Hapus</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body py-3">
                <p id="teksKonfirmasiHapus" class="small mb-1"></p>
                <div class="text-muted small">Data yang dihapus tidak dapat dikembalikan.</div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnKonfirmasiHapusSubmit" class="btn btn-sm btn-danger">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

{{-- NOTIFIKASI SEDERHANA DI TENGAH --}}
<div class="position-fixed top-50 start-50 translate-middle" style="z-index: 1090;">
    <div id="notifCustomTengah" class="toast align-items-center" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <span id="pesanNotifCustom" class="small">Pilih minimal satu data yang ingin dihapus.</span>
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>
@endif


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


{{-- JAVASCRIPT KHUSUS ADMIN --}}
@if($user->role === 'admin')

<script>

    const filterForm = document.getElementById('filterForm');
    const isiTabel = document.getElementById('isiTabel');
    const loaderTabel = document.getElementById('loaderTabel');
    const tombolReset = document.getElementById('resetFilter');

    let searchTimer = null;
    let requestController = null;


    // ==========================================
    // NOTIFIKASI SEDERHANA DI TENGAH LAYAR
    // ==========================================

    const notifEl = document.getElementById('notifCustomTengah');
    const notifInstance = notifEl
        ? new bootstrap.Toast(notifEl, { delay: 2500 })
        : null;

    function tampilkanNotifCustom(pesan) {
        const teksEl = document.getElementById('pesanNotifCustom');

        if (teksEl) {
            teksEl.textContent = pesan;
        }

        if (notifInstance) {
            notifInstance.show();
        }
    }


    // ==========================================
    // LOADER TABEL
    // ==========================================

    function tampilkanLoader() {
        loaderTabel.classList.remove('d-none');
        loaderTabel.classList.add('d-flex');
    }

    function sembunyikanLoader() {
        loaderTabel.classList.add('d-none');
        loaderTabel.classList.remove('d-flex');
    }

    // ==========================================
    // PASANG TOMBOL EDIT 
    // ==========================================

    const updateRouteTemplate = @json(route('pendaftaran.update', ['pendaftaran' => '__ID__']));

    function pasangTombolEditTabel() {
        const table = isiTabel ? isiTabel.querySelector('table') : null;
        if (!table) return;

        const theadRow = table.querySelector('thead tr');
        if (theadRow) {
            const lastTh = theadRow.lastElementChild;
            if (lastTh && !lastTh.dataset.mergedAksi) {
                lastTh.setAttribute('colspan', '2');
                lastTh.classList.add('text-center');
                lastTh.dataset.mergedAksi = '1';
            }
        }

        table.querySelectorAll('tbody tr').forEach(function(tr) {
            if (tr.querySelector('.btn-edit-admin')) return;
            const checkbox = tr.querySelector('.checkbox-utama');
            if (!checkbox) return;

            const cells = tr.querySelectorAll('td');
            const nikText = (cells[2]?.textContent || '').trim();
            const namaText = (cells[3]?.textContent || '').trim();
            const layananText = (cells[4]?.textContent || '').trim();
            const alamatText = (cells[5]?.textContent || '').trim();
            const statusText = (cells[6]?.textContent || 'Menunggu').trim();

            const td = document.createElement('td');
            td.className = 'text-center align-middle';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-warning rounded-3 btn-edit-admin';
            btn.dataset.action = updateRouteTemplate.replace('__ID__', checkbox.value);
            btn.dataset.nik = nikText === '-' ? '' : nikText;
            btn.dataset.namaKk = namaText === '-' ? '' : namaText;
            btn.dataset.layanan = layananText === '-' ? 'Pendataan Keluarga (PK)' : layananText;
            btn.dataset.alamat = alamatText === '-' ? '' : alamatText;
            btn.dataset.status = ['Menunggu', 'Disetujui', 'Ditolak'].includes(statusText) ? statusText : 'Menunggu';
            btn.setAttribute('aria-label', 'Edit');
            btn.setAttribute('title', 'Edit');
            btn.innerHTML = '<i class="bi bi-pencil"></i>';

            td.appendChild(btn);
            tr.appendChild(td);
        });
    }


    // ==========================================
    // MEMUAT TABEL TANPA RELOAD HALAMAN
    // ==========================================

    async function muatTabel() {

        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();

        const controllerSaatIni = requestController;

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);

        const url = filterForm.action + '?' + params.toString();

        tampilkanLoader();

        try {

            const response = await fetch(url, {

                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },

                signal: controllerSaatIni.signal

            });

            if (!response.ok) {
                throw new Error('Gagal memuat data.');
            }

            const html = await response.text();

            isiTabel.innerHTML = html;

            pasangTombolEditTabel();

            window.history.replaceState({}, '', url);

            const pilihSemua = document.getElementById('pilihSemuaUtama');

            if (pilihSemua) {
                pilihSemua.checked = false;
            }

        } catch (error) {

            if (error.name !== 'AbortError') {
                console.error(error);
                tampilkanNotifCustom('Terjadi kesalahan saat memuat data.');
            }

        } finally {

            if (requestController === controllerSaatIni) {
                sembunyikanLoader();
            }

        }

    }



    // ==========================================
    // FILTER STATUS, PROGRAM, DAN TANGGAL
    // ==========================================

    filterForm.querySelectorAll(
        '.auto-filter, input[name="tanggal"]'
    ).forEach(function(element) {

        element.addEventListener('change', function() {

            clearTimeout(searchTimer);

            muatTabel();

        });

    });



    // ==========================================
    // PENCARIAN OTOMATIS
    // ==========================================

    const searchInput = filterForm.querySelector(
        'input[name="search"]'
    );

    if (searchInput) {

        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimer);

            searchTimer = setTimeout(function() {

                muatTabel();

            }, 500);

        });

    }



    // ==========================================
    // MENCEGAH FORM FILTER RELOAD HALAMAN
    // ==========================================

    filterForm.addEventListener('submit', function(event) {

        event.preventDefault();

        clearTimeout(searchTimer);

        muatTabel();

    });



    // ==========================================
    // RESET FILTER
    // ==========================================

    tombolReset.addEventListener('click', function(event) {

        event.preventDefault();

        filterForm.querySelector('[name="search"]').value = '';
        filterForm.querySelector('[name="tanggal"]').value = '';
        filterForm.querySelector('[name="status"]').value = '';
        filterForm.querySelector('[name="program"]').value = '';
        filterForm.querySelector('[name="sort_tanggal"]').value = 'desc';

        clearTimeout(searchTimer);

        muatTabel();

    });



    // ==========================================
    // PILIH SEMUA DATA
    // ==========================================

    document.addEventListener('change', function(event) {

        if (event.target.id === 'pilihSemuaUtama') {

            document.querySelectorAll('.checkbox-utama').forEach(function(checkbox) {
                checkbox.checked = event.target.checked;
            });

        }

        if (event.target.classList.contains('checkbox-utama')) {

            const semuaCheckbox = document.querySelectorAll('.checkbox-utama');
            const pilihSemua = document.getElementById('pilihSemuaUtama');

            if (pilihSemua) {

                pilihSemua.checked =
                    semuaCheckbox.length > 0 &&
                    [...semuaCheckbox].every(function(item) {
                        return item.checked;
                    });

            }

        }

    });



    // ==========================================
// AJAX UPDATE STATUS
// ==========================================

document.addEventListener('change', async function(event) {

    const select = event.target.closest('.form-status-ajax select');

    if (!select) return;

    const form = select.closest('form');

    if (!form) return;

    const statusBaru = select.value;
    const statusLama = select.dataset.statusSebelumnya || '';

    select.disabled = true;

    tampilkanLoader();

    try {

        const formData = new FormData(form);

        // Pastikan status dan method terkirim
        formData.set('status', statusBaru);
        formData.set('_method', 'PATCH');

        const response = await fetch(form.action, {

            method: 'POST',

            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },

            body: formData

        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Status gagal diperbarui.'
            );
        }

        tampilkanNotifCustom(
            result.message || 'Status berhasil diperbarui.'
        );

        // Perbarui tabel tanpa reload halaman
        await muatTabel();

    } catch (error) {

        console.error(error);

        select.value = statusLama;

        tampilkanNotifCustom(
            error.message || 'Gagal memperbarui status.'
        );

    } finally {

        select.disabled = false;

        sembunyikanLoader();

    }

});


// Simpan status awal sebelum dropdown berubah
document.addEventListener('focusin', function(event) {

    const select = event.target.closest('.form-status-ajax select');

    if (select) {
        select.dataset.statusSebelumnya = select.value;
    }

});



    // ==========================================
    // MODAL EDIT ADMIN
    // ==========================================

    const modalAdminEl = document.getElementById('modalEditAdmin');

    const modalAdmin = modalAdminEl
        ? new bootstrap.Modal(modalAdminEl)
        : null;

    const formEditAdmin = document.getElementById('formEditAdmin');


    document.addEventListener('click', function(event) {

        const btn = event.target.closest('.btn-edit-admin');

        if (!btn || !modalAdmin || !formEditAdmin) return;

        formEditAdmin.action = btn.dataset.action;

        document.getElementById('adminEditNik').value = btn.dataset.nik ?? '';

        document.getElementById('adminEditNamaKk').value =
            btn.dataset.namaKk ?? '';

        document.getElementById('adminEditLayanan').value =
            btn.dataset.layanan ?? 'Pendataan Keluarga (PK)';

        document.getElementById('adminEditAlamat').value =
            btn.dataset.alamat ?? '';

        document.getElementById('adminEditStatus').value =
            btn.dataset.status || 'Menunggu';

        modalAdmin.show();

    });



    // ==========================================
    // KONFIRMASI HAPUS DATA UTAMA
    // ==========================================

    const modalHapusEl = document.getElementById('modalHapusAdmin');

    const modalHapus = modalHapusEl
        ? new bootstrap.Modal(modalHapusEl)
        : null;

    const formHapusUtama = document.getElementById('formHapusUtama');

    const btnKonfirmasiHapusSubmit =
        document.getElementById('btnKonfirmasiHapusSubmit');

    let dataIdsTerpilihUntukHapus = [];


    // Fungsi dipanggil dari onclick tombol hapus
    window.konfirmasiHapusUtama = function() {

        const terpilih = document.querySelectorAll(
            '.checkbox-utama:checked'
        );

        if (terpilih.length === 0) {

            tampilkanNotifCustom(
                'Pilih minimal satu data yang ingin dihapus.'
            );

            return false;

        }

        dataIdsTerpilihUntukHapus = [...terpilih].map(function(checkbox) {
            return checkbox.value;
        });

        const teksKonfirmasi = document.getElementById('teksKonfirmasiHapus');

        if (teksKonfirmasi) {

            teksKonfirmasi.textContent =
                'Hapus ' + terpilih.length +
                ' data terpilih dari Data Utama?';

        }

        if (modalHapus) {
            modalHapus.show();
        }

        return false;

    };



    // ==========================================
    // AJAX HAPUS DATA TERPILIH
    // ==========================================

    if (btnKonfirmasiHapusSubmit && formHapusUtama) {

        btnKonfirmasiHapusSubmit.addEventListener('click', async function() {

            if (dataIdsTerpilihUntukHapus.length === 0) {
                return;
            }

            const tombol = this;

            tombol.disabled = true;

            tampilkanLoader();

            try {

                const formData = new FormData(formHapusUtama);

                // Hapus input lama jika ada
                formData.delete('data_ids[]');

                // Masukkan ID yang dipilih
                dataIdsTerpilihUntukHapus.forEach(function(id) {
                    formData.append('data_ids[]', id);
                });

                const response = await fetch(formHapusUtama.action, {

                    method: 'POST',

                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },

                    body: formData

                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || 'Data gagal dihapus.'
                    );
                }

                // Tutup modal
                if (modalHapus) {
                    modalHapus.hide();
                }

                // Kosongkan ID terpilih
                dataIdsTerpilihUntukHapus = [];

                document.getElementById('idHapusUtama').innerHTML = '';

                // Reset checkbox pilih semua
                const pilihSemua = document.getElementById('pilihSemuaUtama');

                if (pilihSemua) {
                    pilihSemua.checked = false;
                }

                // Perbarui tabel tanpa reload halaman
                await muatTabel();

                tampilkanNotifCustom(
                    result.message || 'Data berhasil dihapus.'
                );

            } catch (error) {

                console.error(error);

                tampilkanNotifCustom(
                    error.message || 'Gagal menghapus data.'
                );

            } finally {

                sembunyikanLoader();

                tombol.disabled = false;

            }

        });

    }


    // ==========================================
    // INISIALISASI TABEL
    // ==========================================

    pasangTombolEditTabel();

</script>

@endif


</body>
</html>
