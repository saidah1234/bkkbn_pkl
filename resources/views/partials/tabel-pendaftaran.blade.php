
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

                    <td class="col-nowrap">{{ $item->nik }}</td>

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
                                class="form-status-ajax"
                            >
                                @csrf
                                @method('PATCH')

                                <select
                                    name="status"
                                    class="form-select form-select-sm aksi-select"
                                    aria-label="Ubah status pendaftaran"
                                    data-status-sebelumnya="{{ $item->status }}"
                                >
                                    <option value="Menunggu" @selected($item->status === 'Menunggu')>
                                        Menunggu
                                    </option>

                                    <option value="Disetujui" @selected($item->status === 'Disetujui')>
                                        Disetujui
                                    </option>

                                    <option value="Ditolak" @selected($item->status === 'Ditolak')>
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

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">
    <small class="text-muted">
        Menampilkan {{ $items->firstItem() ?? 0 }}
        sampai {{ $items->lastItem() ?? 0 }}
        dari {{ $items->total() }} data
    </small>

    {{ $items->onEachSide(1)->links('pagination::bootstrap-5') }}
</div>
