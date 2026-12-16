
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

    {{-- FORM PINDAH --}}
    <form action="{{ route('impor.confirm') }}"
          method="POST"
          id="formPindah">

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
                        <th>Validasi</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataImpor as $item)

                        <tr class="{{ !$item->is_valid ? 'invalid-row' : '' }}">

                            <td>
                                @if($item->is_valid)
                                    <input
                                        type="checkbox"
                                        class="form-check-input data-checkbox"
                                        name="data_ids[]"
                                        value="{{ $item->id }}"
                                    >
                                @else
                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        disabled
                                    >
                                @endif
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
                                    <span class="badge badge-menunggu">Menunggu</span>
                                @elseif($item->status == 'Disetujui')
                                    <span class="badge badge-disetujui">Disetujui</span>
                                @elseif($item->status == 'Ditolak')
                                    <span class="badge badge-ditolak">Ditolak</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $item->status ?? '-' }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($item->is_valid)
                                    <span class="badge badge-valid">
                                        <i class="bi bi-check-circle"></i>
                                        Valid
                                    </span>
                                @else
                                    <span class="badge badge-invalid">
                                        <i class="bi bi-x-circle"></i>
                                        Bermasalah
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($item->keterangan)
                                    <span class="text-danger">
                                        {{ $item->keterangan }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10">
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

    {{-- FORM HAPUS --}}
    <form action="{{ route('impor.delete') }}"
          method="POST"
          id="formHapus">

        @csrf
        @method('DELETE')

        <div id="hapusIds"></div>

    </form>

    {{-- PAGINATION --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">

        <small class="text-muted">
            Halaman {{ $dataImpor->currentPage() }}
            dari {{ $dataImpor->lastPage() }}
        </small>

        {{ $dataImpor->links() }}

    </div>

</div>
