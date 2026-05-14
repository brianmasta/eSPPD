<div>
    <div class="row g-2 mb-3">
        <div class="col-md-8">
            <input class="form-control" type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nomor, pegawai, atau tujuan">
        </div>
        <div class="col-md-4">
            <select class="form-select" wire:model.live="status">
                <option value="">Semua status</option>
                @foreach(['draft','selesai','dibatalkan'] as $status)
                    <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Nomor</th><th>Pegawai</th><th>Tujuan</th><th>Biaya</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($sppds as $sppd)
                <tr>
                    <td class="fw-semibold">{{ $sppd->nomor_sppd }}</td>
                    <td>{{ $sppd->pegawai?->nama }}</td>
                    <td>{{ $sppd->tempat_tujuan }}</td>
                    <td>Rp {{ number_format($sppd->biaya?->total_biaya ?? 0, 0, ',', '.') }}</td>
                    <td><span class="badge text-bg-secondary">{{ ucwords(str_replace('_', ' ', $sppd->status)) }}</span></td>
                    <td class="text-end"><a class="btn btn-sm btn-light" href="{{ route('sppd.show', $sppd) }}"><i class="bi bi-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">SPPD belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $sppds->links() }}
</div>
