
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Impor | BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        #areaTabel {
            position: relative;
            min-height: 200px;
        }

        #loaderTabel {
            position: absolute;
            inset: 0;
            z-index: 20;
            background: rgba(255, 255, 255, 0.75);
            display: none;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        #loaderTabel.active {
            display: flex;
        }

        .invalid-row {
            background-color: #fff1f1;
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
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="page-title fw-bold mb-1">
                Preview Data Impor
            </h4>

            <p class="subtitle mb-0">
                Periksa dan validasi data sebelum dimasukkan ke data utama.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ asset('templates/template_data_impor.xlsx') }}"
               class="btn btn-success"
               download>
                <i class="bi bi-file-earmark-excel"></i>
                Download Template Excel
            </a>

            <a href="{{ route('impor.index') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                Upload Excel
            </a>

        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Data Impor</div>
                        <div class="stat-number">
                            {{ number_format($totalDataImpor ?? 0) }}
                        </div>
                    </div>

                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-database"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Data Valid</div>
                        <div class="stat-number text-success">
                            {{ number_format($totalValid ?? 0) }}
                        </div>
                    </div>

                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Data Bermasalah</div>
                        <div class="stat-number text-danger">
                            {{ number_format($totalBermasalah ?? 0) }}
                        </div>
                    </div>

                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="main-card mb-4">

        <div class="filter-title mb-3">
            <i class="bi bi-funnel me-2"></i>
            Pencarian dan Filter Data
        </div>

        <form action="{{ route('impor.data') }}"
              method="GET"
              id="filterForm">

            <div class="row g-3">

                <div class="col-lg-4 col-md-6">
                    <label class="form-label small fw-semibold">
                        Pencarian
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="searchInput"
                        class="form-control"
                        placeholder="Cari NIK, nama, program, atau alamat..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label small fw-semibold">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control auto-filter"
                        value="{{ request('tanggal') }}"
                    >
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label small fw-semibold">
                        Status
                    </label>

                    <select name="status" class="form-select auto-filter">
                        <option value="">Semua Status</option>

                        <option value="Menunggu" @selected(request('status') == 'Menunggu')>
                            Menunggu
                        </option>

                        <option value="Disetujui" @selected(request('status') == 'Disetujui')>
                            Disetujui
                        </option>

                        <option value="Ditolak" @selected(request('status') == 'Ditolak')>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label small fw-semibold">
                        Validasi
                    </label>

                    <select name="validasi" class="form-select auto-filter">
                        <option value="">Semua Data</option>

                        <option value="valid" @selected(request('validasi') == 'valid')>
                            Valid
                        </option>

                        <option value="bermasalah" @selected(request('validasi') == 'bermasalah')>
                            Bermasalah
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label small fw-semibold">
                        Urutan Tanggal
                    </label>

                    <select name="sort_tanggal" class="form-select auto-filter">
                        <option value="desc" @selected(request('sort_tanggal', 'desc') == 'desc')>
                            Terbaru
                        </option>

                        <option value="asc" @selected(request('sort_tanggal') == 'asc')>
                            Terlama
                        </option>
                    </select>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">

                <button type="button" id="resetFilter" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset Filter
                </button>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                    Cari Data
                </button>

            </div>

        </form>
    </div>

    {{-- AREA TABEL --}}
    <div id="areaTabel">

        {{-- LOADER --}}
        <div id="loaderTabel">
            <div class="text-center">
                <div class="spinner-border text-primary" role="status"></div>
                <div class="small text-muted mt-2">
                    Memuat data...
                </div>
            </div>
        </div>

        {{-- ISI TABEL --}}
        <div id="isiTabel">
            @include('partials.tabel-data-impor')
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@if(auth()->user()->role === 'admin')
<script>
    const filterForm = document.getElementById('filterForm');
    const isiTabel = document.getElementById('isiTabel');
    const loaderTabel = document.getElementById('loaderTabel');

    let searchTimer = null;
    let requestController = null;

    // MEMUAT TABEL TANPA RELOAD
    async function muatTabel(urlTambahan = null) {

        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();

        const controllerSaatIni = requestController;

        let url;

        if (urlTambahan) {
            url = urlTambahan;
        } else {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams(formData);

            url = filterForm.action + '?' + params.toString();
        }

        loaderTabel.classList.add('active');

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

            window.history.replaceState({}, '', url);

            updatePilihan();

        } catch (error) {

            if (error.name !== 'AbortError') {
                console.error(error);
                alert('Terjadi kesalahan saat memuat data.');
            }

        } finally {

            if (requestController === controllerSaatIni) {
                loaderTabel.classList.remove('active');
            }

        }
    }

    // PENCARIAN OTOMATIS
    const searchInput = document.getElementById('searchInput');

    searchInput.addEventListener('input', function() {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function() {
            muatTabel();
        }, 500);

    });

    // FILTER OTOMATIS
    document.querySelectorAll('.auto-filter').forEach(function(filter) {

        filter.addEventListener('change', function() {
            muatTabel();
        });

    });

    // SUBMIT FORM FILTER
    filterForm.addEventListener('submit', function(event) {

        event.preventDefault();

        clearTimeout(searchTimer);

        muatTabel();

    });

    // RESET FILTER
    document.getElementById('resetFilter').addEventListener('click', function() {

        filterForm.querySelector('[name="search"]').value = '';
        filterForm.querySelector('[name="tanggal"]').value = '';
        filterForm.querySelector('[name="status"]').value = '';
        filterForm.querySelector('[name="validasi"]').value = '';
        filterForm.querySelector('[name="sort_tanggal"]').value = 'desc';

        clearTimeout(searchTimer);

        muatTabel();

    });

    // UPDATE CHECKBOX
    function updatePilihan() {

        const checkboxes = document.querySelectorAll('.data-checkbox');
        const terpilih = document.querySelectorAll('.data-checkbox:checked');

        const pilihSemua = document.getElementById('pilihSemua');
        const jumlahDipilih = document.getElementById('jumlahDipilih');
        const btnPindah = document.getElementById('btnPindah');
        const btnHapus = document.getElementById('btnHapus');

        if (!jumlahDipilih) return;

        jumlahDipilih.textContent = terpilih.length;

        btnPindah.disabled = terpilih.length === 0;
        btnHapus.disabled = terpilih.length === 0;

        if (pilihSemua) {

            pilihSemua.checked =
                checkboxes.length > 0 &&
                terpilih.length === checkboxes.length;

            pilihSemua.indeterminate =
                terpilih.length > 0 &&
                terpilih.length < checkboxes.length;

        }
    }

    // EVENT CHECKBOX MENGGUNAKAN DELEGASI
    document.addEventListener('change', function(event) {

        if (event.target.id === 'pilihSemua') {

            document.querySelectorAll('.data-checkbox').forEach(function(checkbox) {
                checkbox.checked = event.target.checked;
            });

            updatePilihan();
        }

        if (event.target.classList.contains('data-checkbox')) {
            updatePilihan();
        }

    });

    // PINDAHKAN DATA
    function konfirmasiPindah() {

        const jumlah = document.querySelectorAll('.data-checkbox:checked').length;

        if (jumlah === 0) {
            alert('Pilih data valid terlebih dahulu.');
            return;
        }

        if (confirm('Pindahkan ' + jumlah + ' data terpilih ke Data Utama?')) {
            document.getElementById('formPindah').submit();
        }
    }

    // HAPUS DATA
    function konfirmasiHapus() {

        const terpilih = document.querySelectorAll('.data-checkbox:checked');

        if (terpilih.length === 0) {
            alert('Pilih data yang ingin dihapus.');
            return;
        }

        if (!confirm('Yakin ingin menghapus ' + terpilih.length + ' data terpilih?')) {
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

        document.getElementById('formHapus').submit();
    }

    // PAGINATION TANPA RELOAD
    document.addEventListener('click', function(event) {

        const link = event.target.closest('#isiTabel .pagination a');

        if (!link) return;

        event.preventDefault();

        muatTabel(link.href);

    });

    updatePilihan();
</script>
@endif

</body>
</html>
