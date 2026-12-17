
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

        #modalEditImpor {
            z-index: 1055;
        }

        .modal-backdrop {
            z-index: 1050;
        }

        #modalEditImpor .modal-content,
        #modalEditImpor input,
        #modalEditImpor select,
        #modalEditImpor textarea,
        #modalEditImpor button {
            pointer-events: auto;
        }

        .pagination {
            margin-bottom: 0;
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

            <a
                href="{{ route('halaman.tengah') }}"
                class="btn btn-sm btn-outline-secondary rounded-3 px-3"
            >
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
            <h4 class="page-title fw-bold mb-1">Preview Data Impor</h4>

            <p class="subtitle mb-0">
                Periksa data sebelum dimasukkan ke data utama.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a
                href="{{ asset('templates/template_data_impor.xlsx') }}"
                class="btn btn-success"
                download
            >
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

    @if(session('laporanGagal'))
        <div class="alert alert-warning alert-dismissible fade show rounded-3">
            <strong>Data yang gagal diimpor:</strong>

            <ul class="mb-0 mt-2">
                @foreach(session('laporanGagal') as $laporan)
                    <li>
                        {{ is_array($laporan) ? implode(' - ', $laporan) : $laporan }}
                    </li>
                @endforeach
            </ul>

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
        <div class="col-12">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Data Impor</div>

                        <div class="stat-number">
                            {{ number_format($totalDataImpor ?? $dataImpor->total()) }}
                        </div>
                    </div>

                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-database"></i>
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

        <form action="{{ route('impor.data') }}" method="GET" id="filterForm">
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

                <div class="col-lg-2 col-md-6">
                    <label class="form-label small fw-semibold">
                        Status
                    </label>

                    <select name="status" class="form-select auto-filter">
                        <option value="">Semua Status</option>

                        <option value="Menunggu" @selected(request('status') === 'Menunggu')>
                            Menunggu
                        </option>

                        <option value="Disetujui" @selected(request('status') === 'Disetujui')>
                            Disetujui
                        </option>

                        <option value="Ditolak" @selected(request('status') === 'Ditolak')>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label small fw-semibold">
                        Urutan Tanggal
                    </label>

                    <select name="sort_tanggal" class="form-select auto-filter">
                        <option value="desc" @selected(request('sort_tanggal', 'desc') === 'desc')>
                            Terbaru
                        </option>

                        <option value="asc" @selected(request('sort_tanggal') === 'asc')>
                            Terlama
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label small fw-semibold">
                        Jumlah Data
                    </label>

                    <select name="per_page" class="form-select auto-filter">
                        @foreach([10, 15, 20, 25, 30, 75] as $jumlah)
                            <option
                                value="{{ $jumlah }}"
                                @selected((int) request('per_page', 10) === $jumlah)
                            >
                                {{ $jumlah }} Data
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('impor.data') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset Filter
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                    Cari Data
                </button>
            </div>
        </form>
    </div>

    {{-- TABEL DATA --}}
    <div class="main-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Data Impor</h5>

                <small class="text-muted">
                    Menampilkan
                    {{ $dataImpor->firstItem() ?? 0 }} -
                    {{ $dataImpor->lastItem() ?? 0 }}
                    dari {{ $dataImpor->total() }} data
                </small>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="small text-muted">
                    Dipilih: <strong id="jumlahDipilih">0</strong>
                </span>

                <button
                    type="button"
                    class="btn btn-success"
                    id="btnPindah"
                    disabled
                    onclick="konfirmasiPindah()"
                >
                    <i class="bi bi-database-add"></i>
                    Pindahkan ke Data Utama
                </button>

                <button
                    type="button"
                    class="btn btn-danger"
                    id="btnHapus"
                    disabled
                    onclick="konfirmasiHapus()"
                >
                    <i class="bi bi-trash"></i>
                    Hapus
                </button>
            </div>
        </div>

        <div id="areaTabel">
            <div id="loaderTabel">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
            </div>

            {{-- FORM PINDAH --}}
            <form action="{{ route('impor.confirm') }}" method="POST" id="formPindah">
                @csrf

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="45">
                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        id="pilihSemua"
                                    >
                                </th>

                                <th>Nama File</th>
                                <th>Tanggal</th>
                                <th>NIK</th>
                                <th>Kepala Keluarga</th>
                                <th>Program</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($dataImpor as $item)
                                <tr>
                                    <td>
                                        <input
                                            type="checkbox"
                                            class="form-check-input data-checkbox"
                                            name="data_ids[]"
                                            value="{{ $item->id }}"
                                        >
                                    </td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ $item->nama_file ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $item->tanggal
                                            ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y')
                                            : '-' }}
                                    </td>

                                    <td>{{ $item->nik ?? '-' }}</td>

                                    <td>{{ $item->nama_kepala_keluarga ?? '-' }}</td>

                                    <td>{{ $item->jenis_layanan ?? '-' }}</td>

                                    <td>{{ $item->alamat ?? '-' }}</td>

                                    <td>
                                        @if($item->status == 'Menunggu')
                                            <span class="badge badge-menunggu">
                                                Menunggu
                                            </span>
                                        @elseif($item->status == 'Disetujui')
                                            <span class="badge badge-disetujui">
                                                Disetujui
                                            </span>
                                        @elseif($item->status == 'Ditolak')
                                            <span class="badge badge-ditolak">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $item->status ?? '-' }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-warning btn-edit-impor"
                                            data-action="{{ route('data-impor.update', $item->id) }}"
                                            data-tanggal="{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') : '' }}"
                                            data-nik="{{ $item->nik ?? '' }}"
                                            data-nama-kk="{{ $item->nama_kepala_keluarga ?? '' }}"
                                            data-layanan="{{ $item->jenis_layanan ?? '' }}"
                                            data-alamat="{{ $item->alamat ?? '' }}"
                                            data-status="{{ $item->status ?? 'Menunggu' }}"
                                        >
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <i class="bi bi-inbox"></i>

                                            <h6 class="fw-bold">
                                                Data tidak ditemukan
                                            </h6>

                                            <p class="mb-0 small">
                                                Belum ada data impor atau data tidak sesuai filter.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        </div>

        {{-- MODAL EDIT --}}
        <div
            class="modal fade"
            id="modalEditImpor"
            tabindex="-1"
            aria-labelledby="judulModalEdit"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="formEditImpor" method="POST" action="">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="judulModalEdit">
                                Edit & Konfirmasi Data Impor
                            </h5>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Tutup"
                            ></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="editTanggal" class="form-label small fw-semibold">
                                    Tanggal
                                </label>

                                <input
                                    type="date"
                                    name="tanggal"
                                    id="editTanggal"
                                    class="form-control"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="editNik" class="form-label small fw-semibold">
                                    NIK (16 Digit)
                                </label>

                                <input
                                    type="text"
                                    name="nik"
                                    id="editNik"
                                    class="form-control"
                                    maxlength="16"
                                    minlength="16"
                                    inputmode="numeric"
                                    pattern="[0-9]{16}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="editNamaKk" class="form-label small fw-semibold">
                                    Nama Kepala Keluarga
                                </label>

                                <input
                                    type="text"
                                    name="nama_kepala_keluarga"
                                    id="editNamaKk"
                                    class="form-control"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="editLayanan" class="form-label small fw-semibold">
                                    Program / Jenis Layanan
                                </label>

                                <input
                                    type="text"
                                    name="jenis_layanan"
                                    id="editLayanan"
                                    class="form-control"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="editAlamat" class="form-label small fw-semibold">
                                    Alamat
                                </label>

                                <textarea
                                    name="alamat"
                                    id="editAlamat"
                                    rows="2"
                                    class="form-control"
                                    required
                                ></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="editStatus" class="form-label small fw-semibold">
                                    Status
                                </label>

                                <select name="status" id="editStatus" class="form-select" required>
                                    <option value="Menunggu">Menunggu</option>
                                    <option value="Disetujui">Disetujui</option>
                                    <option value="Ditolak">Ditolak</option>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal"
                            >
                                Batal
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i>
                                Ya, Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- FORM HAPUS --}}
        <form action="{{ route('impor.delete') }}" method="POST" id="formHapus">
            @csrf
            @method('DELETE')

            <div id="hapusIds"></div>
        </form>

        {{-- PAGINATION --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
            <small class="text-muted">
                Menampilkan
                {{ $dataImpor->firstItem() ?? 0 }} -
                {{ $dataImpor->lastItem() ?? 0 }}
                dari {{ $dataImpor->total() }} data
            </small>

            {{ $dataImpor->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // PENCARIAN OTOMATIS
    let searchTimer;

    const searchInput = document.getElementById('searchInput');
    const filterForm = document.getElementById('filterForm');

    if (searchInput && filterForm) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                filterForm.submit();
            }, 500);
        });
    }

    // FILTER OTOMATIS
    document.querySelectorAll('.auto-filter').forEach(function (filter) {
        filter.addEventListener('change', function () {
            filterForm.submit();
        });
    });

    // CHECKBOX
    const pilihSemua = document.getElementById('pilihSemua');
    const jumlahDipilih = document.getElementById('jumlahDipilih');
    const btnPindah = document.getElementById('btnPindah');
    const btnHapus = document.getElementById('btnHapus');

    function getCheckboxes() {
        return document.querySelectorAll('.data-checkbox');
    }

    function updatePilihan() {
        const checkboxes = getCheckboxes();

        const jumlah = document.querySelectorAll(
            '.data-checkbox:checked'
        ).length;

        jumlahDipilih.textContent = jumlah;

        btnPindah.disabled = jumlah === 0;
        btnHapus.disabled = jumlah === 0;

        if (pilihSemua) {
            pilihSemua.checked =
                checkboxes.length > 0 &&
                jumlah === checkboxes.length;

            pilihSemua.indeterminate =
                jumlah > 0 &&
                jumlah < checkboxes.length;
        }
    }

    if (pilihSemua) {
        pilihSemua.addEventListener('change', function () {
            getCheckboxes().forEach(function (checkbox) {
                checkbox.checked = pilihSemua.checked;
            });

            updatePilihan();
        });
    }

    getCheckboxes().forEach(function (checkbox) {
        checkbox.addEventListener('change', updatePilihan);
    });

    // MODAL EDIT
    const modalEditEl = document.getElementById('modalEditImpor');

    document.body.appendChild(modalEditEl);

    const modalEdit = bootstrap.Modal.getOrCreateInstance(modalEditEl);

    const formEditImpor = document.getElementById('formEditImpor');

    const editTanggal = document.getElementById('editTanggal');
    const editNik = document.getElementById('editNik');
    const editNamaKk = document.getElementById('editNamaKk');
    const editLayanan = document.getElementById('editLayanan');
    const editAlamat = document.getElementById('editAlamat');
    const editStatus = document.getElementById('editStatus');

    document.addEventListener('click', function (event) {
        const tombol = event.target.closest('.btn-edit-impor');

        if (!tombol) return;

        formEditImpor.action = tombol.dataset.action || '';

        editTanggal.value = tombol.dataset.tanggal || '';
        editNik.value = tombol.dataset.nik || '';
        editNamaKk.value = tombol.dataset.namaKk || '';
        editLayanan.value = tombol.dataset.layanan || '';
        editAlamat.value = tombol.dataset.alamat || '';
        editStatus.value = tombol.dataset.status || 'Menunggu';

        modalEdit.show();
    });

    modalEditEl.addEventListener('hidden.bs.modal', function () {
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    });

    // PINDAHKAN DATA
    window.konfirmasiPindah = function () {
        const jumlah = document.querySelectorAll(
            '.data-checkbox:checked'
        ).length;

        if (jumlah === 0) {
            alert('Pilih data terlebih dahulu.');
            return;
        }

        if (confirm('Pindahkan ' + jumlah + ' data terpilih ke Data Utama?')) {
            document.getElementById('formPindah').submit();
        }
    };

    // HAPUS DATA
    window.konfirmasiHapus = function () {
        const terpilih = document.querySelectorAll(
            '.data-checkbox:checked'
        );

        if (terpilih.length === 0) {
            alert('Pilih data yang ingin dihapus.');
            return;
        }

        if (!confirm('Yakin ingin menghapus ' + terpilih.length + ' data terpilih?')) {
            return;
        }

        const container = document.getElementById('hapusIds');

        container.innerHTML = '';

        terpilih.forEach(function (checkbox) {
            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = 'data_ids[]';
            input.value = checkbox.value;

            container.appendChild(input);
        });

        document.getElementById('formHapus').submit();
    };

    updatePilihan();
});
</script>

</body>
</html>
