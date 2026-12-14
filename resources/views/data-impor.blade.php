
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Impor | BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1400px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
        }

        .stat-card {
            padding: 20px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
        }

        .table th {
            white-space: nowrap;
            background: #f1f4f9;
        }

        .table td {
            vertical-align: middle;
        }

        .btn {
            border-radius: 8px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .checkbox-column {
            width: 55px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h3 class="fw-bold mb-1">Data Impor Excel</h3>

            <p class="text-muted mb-0">
                Periksa dan kelola data sebelum dimasukkan ke Data Utama.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('impor.index') }}" class="btn btn-primary">
                Impor Excel
            </a>

            <a href="{{ route('halaman.tengah') }}" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="text-muted">Total Data Impor</div>
                <div class="stat-number">
                    {{ $totalDataImpor }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="text-muted">Data Valid</div>
                <div class="stat-number text-success">
                    {{ $totalValid }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="text-muted">Data Bermasalah</div>
                <div class="stat-number text-danger">
                    {{ $totalBermasalah }}
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL DATA --}}
    <div class="card p-3">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h5 class="fw-bold mb-1">
                    Daftar Data Sementara
                </h5>

                <small class="text-muted">
                    Pilih data valid untuk dipindahkan atau pilih data untuk dihapus.
                </small>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                {{-- FORM PINDAHKAN --}}
                <form
                    action="{{ route('impor.confirm') }}"
                    method="POST"
                    id="formPindahkan"
                    class="mb-0"
                >
                    @csrf

                    <div id="idPindahkanTerpilih"></div>

                    <button
                        type="submit"
                        class="btn btn-primary"
                        onclick="return konfirmasiPindah()"
                    >
                        <i class="bi bi-database-add"></i>
                        Tambahkan ke Data Utama
                    </button>
                </form>

                {{-- FORM HAPUS --}}
                <form
                    action="{{ route('impor.delete') }}"
                    method="POST"
                    id="formHapus"
                    class="mb-0"
                >
                    @csrf
                    @method('DELETE')

                    <div id="idHapusTerpilih"></div>

                    <button
                        type="submit"
                        class="btn btn-danger"
                        onclick="return konfirmasiHapus()"
                    >
                        <i class="bi bi-trash"></i>
                        Hapus Data Terpilih
                    </button>
                </form>

            </div>

        </div>

        <hr>

        {{-- CHECKBOX PILIH SEMUA --}}
        <div class="d-flex flex-wrap gap-4 mb-3">

            <label class="d-flex align-items-center gap-2">
                <input type="checkbox" id="pilihSemuaValid">
                <span class="fw-semibold">
                    Pilih Semua Data Valid
                </span>
            </label>

            <label class="d-flex align-items-center gap-2">
                <input type="checkbox" id="pilihSemuaHapus">
                <span class="fw-semibold">
                    Pilih Semua Data
                </span>
            </label>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th class="checkbox-column">Pindahkan</th>
                        <th class="checkbox-column">Hapus</th>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>NIK</th>
                        <th>Nama Kepala Keluarga</th>
                        <th>Jenis Layanan</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Validasi</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataImpor as $index => $item)

                        <tr>

                            {{-- CHECKBOX PINDAHKAN --}}
                            <td class="text-center">

                                @if($item->is_valid)
                                    <input
                                        type="checkbox"
                                        class="checkbox-valid"
                                        value="{{ $item->id }}"
                                    >
                                @else
                                    <input type="checkbox" disabled>
                                @endif

                            </td>

                            {{-- CHECKBOX HAPUS --}}
                            <td class="text-center">
                                <input
                                    type="checkbox"
                                    class="checkbox-hapus"
                                    value="{{ $item->id }}"
                                >
                            </td>

                            <td>
                                {{ $dataImpor->firstItem() + $index }}
                            </td>

                            <td>
                                {{ $item->tanggal?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>{{ $item->nik ?? '-' }}</td>

                            <td>
                                {{ $item->nama_kepala_keluarga ?? '-' }}
                            </td>

                            <td>{{ $item->jenis_layanan ?? '-' }}</td>

                            <td>{{ $item->alamat ?? '-' }}</td>

                            <td>{{ $item->status ?? '-' }}</td>

                            <td>
                                @if($item->is_valid)
                                    <span class="badge bg-success">
                                        Valid
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Bermasalah
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $item->keterangan ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                Belum ada data impor.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $dataImpor->links() }}
        </div>

    </div>

</div>

<script>
    const pilihSemuaValid = document.getElementById('pilihSemuaValid');
    const pilihSemuaHapus = document.getElementById('pilihSemuaHapus');

    const checkboxValid = document.querySelectorAll('.checkbox-valid');
    const checkboxHapus = document.querySelectorAll('.checkbox-hapus');

    // PILIH SEMUA DATA VALID
    pilihSemuaValid.addEventListener('change', function() {
        checkboxValid.forEach(function(checkbox) {
            checkbox.checked = pilihSemuaValid.checked;
        });
    });

    checkboxValid.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            pilihSemuaValid.checked =
                checkboxValid.length > 0 &&
                [...checkboxValid].every(item => item.checked);
        });
    });

    // PILIH SEMUA DATA UNTUK DIHAPUS
    pilihSemuaHapus.addEventListener('change', function() {
        checkboxHapus.forEach(function(checkbox) {
            checkbox.checked = pilihSemuaHapus.checked;
        });
    });

    checkboxHapus.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            pilihSemuaHapus.checked =
                checkboxHapus.length > 0 &&
                [...checkboxHapus].every(item => item.checked);
        });
    });

    // KONFIRMASI PINDAHKAN
    function konfirmasiPindah() {
        const terpilih = document.querySelectorAll('.checkbox-valid:checked');

        if (terpilih.length === 0) {
            alert('Pilih minimal satu data valid terlebih dahulu.');
            return false;
        }

        const konfirmasi = confirm(
            'Pindahkan ' + terpilih.length +
            ' data terpilih ke Data Utama?'
        );

        if (!konfirmasi) {
            return false;
        }

        const container = document.getElementById('idPindahkanTerpilih');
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

    // KONFIRMASI HAPUS
    function konfirmasiHapus() {
        const terpilih = document.querySelectorAll('.checkbox-hapus:checked');

        if (terpilih.length === 0) {
            alert('Pilih minimal satu data yang ingin dihapus.');
            return false;
        }

        const konfirmasi = confirm(
            'Apakah kamu yakin ingin menghapus ' +
            terpilih.length +
            ' data impor? Data yang dihapus tidak dapat dikembalikan.'
        );

        if (!konfirmasi) {
            return false;
        }

        const container = document.getElementById('idHapusTerpilih');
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

</body>
</html>
