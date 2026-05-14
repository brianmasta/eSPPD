<div>
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="page-card metric p-3">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="text-secondary small">Total Surat Tugas</div>
                        <div class="fs-3 fw-bold">{{ $totalSuratTugas }}</div>
                    </div>
                    <div class="rounded-3 text-info bg-info-subtle" style="width:42px;height:42px;display:grid;place-items:center;"><i class="bi bi-file-earmark-text fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="page-card metric p-3">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="text-secondary small">Total SPPD</div>
                        <div class="fs-3 fw-bold">{{ $totalSppd }}</div>
                    </div>
                    <div class="rounded-3 text-info bg-info-subtle" style="width:42px;height:42px;display:grid;place-items:center;"><i class="bi bi-briefcase fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="page-card metric p-3">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="text-secondary small">Total Biaya</div>
                        <div class="fs-3 fw-bold">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-3 text-warning bg-warning-subtle" style="width:42px;height:42px;display:grid;place-items:center;"><i class="bi bi-cash-stack fs-5"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="page-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 mb-0">Pengajuan Terbaru</h2>
                    <a class="btn btn-sm btn-outline-info" href="{{ route('surat-tugas.index') }}">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Nomor</th><th>Tujuan</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        @forelse($latestSuratTugas as $item)
                            <tr>
                                <td>{{ $item->nomor_surat }}</td>
                                <td>{{ $item->tempat_tujuan }}</td>
                                <td><span class="badge text-bg-secondary badge-status">{{ str_replace('_', ' ', $item->status) }}</span></td>
                                <td><a class="btn btn-sm btn-light" href="{{ route('surat-tugas.show', $item) }}"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada data.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="page-card p-3 mb-3">
                <h2 class="h6">Status Surat Tugas</h2>
                <div class="d-grid gap-2">
                    @forelse($statusCounts as $status => $total)
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span>{{ ucwords(str_replace('_', ' ', $status)) }}</span>
                            <strong>{{ $total }}</strong>
                        </div>
                    @empty
                        <div class="text-secondary">Belum ada status.</div>
                    @endforelse
                </div>
            </div>
            <div class="page-card p-3">
                <h2 class="h6">Menunggu Approval</h2>
                @forelse($pendingApproval as $item)
                    <a class="d-flex justify-content-between py-2 border-bottom text-decoration-none" href="{{ route('surat-tugas.show', $item) }}">
                        <span>{{ $item->nomor_surat }}</span>
                        <span class="text-secondary">{{ $item->tempat_tujuan }}</span>
                    </a>
                @empty
                    <div class="text-secondary">Tidak ada approval tertunda.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
