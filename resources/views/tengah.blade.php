<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di BKKBN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">BKKBN</span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark text-uppercase">{{ $user->role }}</span>
            <form action="{{ route('keluar') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Keluar</button>
            </form>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="card border-0 shadow-sm p-4 mb-4">
        <h3 class="fw-bold text-primary mb-1">Selamat Datang di BKKBN</h3>
        <p class="text-muted mb-0">Halo, <strong>{{ $user->name }}</strong> ({{ strtoupper($user->role) }}).</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        @if ($user->role === 'user')
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Form Pendaftaran PK / Layanan</h5>
                <form action="{{ route('pendaftaran.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">NIK (16 Digit)</label>
                        <input type="text" name="nik" maxlength="16" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Kepala Keluarga</label>
                        <input type="text" name="nama_kepala_keluarga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Pendaftaran / Program</label>
                        <select name="jenis_layanan" class="form-select" required>
                            <option value="Pendataan Keluarga (PK)">Pendataan Keluarga (PK)</option>
                            <option value="Layanan KB">Layanan KB</option>
                            <option value="Bina Keluarga Balita (BKB)">Bina Keluarga Balita (BKB)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="3" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Kirim Data</button>
                </form>
            </div>
        </div>
        @endif

        <div class="{{ $user->role === 'admin' ? 'col-md-12' : 'col-md-7' }}">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">
                    {{ $user->role === 'admin' ? 'Data Pendaftaran Masuk (Admin)' : 'Riwayat Pendaftaran Anda' }}
                </h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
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
                            <tr>
                                <td>{{ $item->nik }}</td>
                                <td>{{ $item->nama_kepala_keluarga }}</td>
                                <td>{{ $item->jenis_layanan }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td><span class="badge bg-secondary">{{ $item->status }}</span></td>
                                @if ($user->role === 'admin')
                                <td>
                                    <form action="{{ route('pendaftaran.status', $item->id) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="Menunggu" @selected($item->status === 'Menunggu')>Menunggu</option>
                                            <option value="Disetujui" @selected($item->status === 'Disetujui')>Disetujui</option>
                                            <option value="Ditolak" @selected($item->status === 'Ditolak')>Ditolak</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ $user->role === 'admin' ? 6 : 5 }}" class="text-center text-muted">Belum ada data.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>