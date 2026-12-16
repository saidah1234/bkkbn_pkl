
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
    // MEMUAT TABEL TANPA RELOAD HALAMAN
    // ==========================================

    async function muatTabel() {

        // Batalkan request sebelumnya
        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();

        const controllerSaatIni = requestController;

        // Ambil nilai filter
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);

        const url = filterForm.action + '?' + params.toString();

        // Tampilkan loader
        loaderTabel.classList.remove('d-none');
        loaderTabel.classList.add('d-flex');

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

            // Ganti tabel saja
            isiTabel.innerHTML = html;

            // Perbarui URL tanpa reload
            window.history.replaceState({}, '', url);

            // Reset checkbox pilih semua
            const pilihSemua = document.getElementById('pilihSemuaUtama');

            if (pilihSemua) {
                pilihSemua.checked = false;
            }

        } catch (error) {

            if (error.name !== 'AbortError') {

                console.error(error);

                alert('Terjadi kesalahan saat memuat data.');

            }

        } finally {

            // Hanya request terbaru yang menyembunyikan loader
            if (requestController === controllerSaatIni) {

                loaderTabel.classList.add('d-none');
                loaderTabel.classList.remove('d-flex');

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

        // Checkbox pilih semua
        if (event.target.id === 'pilihSemuaUtama') {

            document.querySelectorAll('.checkbox-utama').forEach(function(checkbox) {

                checkbox.checked = event.target.checked;

            });

        }


        // Checkbox masing-masing data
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
    // KONFIRMASI HAPUS DATA UTAMA
    // ==========================================

    function konfirmasiHapusUtama() {

        const terpilih = document.querySelectorAll(
            '.checkbox-utama:checked'
        );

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
