<div>
    <div class="row g-2 mb-3">
        <div class="col-md-8">
            <input class="form-control" type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nomor, tujuan, atau maksud perjalanan">
        </div>
        <div class="col-md-4">
            <select class="form-select" wire:model.live="status">
                <option value="">Semua status</option>
                @foreach(['draft','diajukan','disetujui_pimpinan','ditolak','selesai','dibatalkan'] as $status)
                    <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Nomor</th><th>Tujuan</th><th>Tanggal</th><th>Pegawai</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($suratTugas as $item)
                <tr>
                    <td class="fw-semibold">{{ $item->nomor_surat }}</td>
                    <td>{{ $item->tempat_tujuan }}</td>
                    <td>{{ $item->tanggal_berangkat?->format('d/m/Y') }} - {{ $item->tanggal_kembali?->format('d/m/Y') }}</td>
                    <td>{{ $item->pegawais->pluck('nama')->join(', ') }}</td>
                    <td><span class="badge text-bg-secondary">{{ ucwords(str_replace('_', ' ', $item->status)) }}</span></td>
                    <td class="text-end"><a class="btn btn-sm btn-light" href="{{ route('surat-tugas.show', $item) }}"><i class="bi bi-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Surat tugas belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $suratTugas->links() }}
</div>
