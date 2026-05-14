<div class="page-card p-3">
    <h2 class="h6 mb-3">Riwayat Approval</h2>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Status</th><th>Catatan</th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->user?->name }} · {{ ucfirst($log->role) }}</td>
                    <td>{{ ucfirst($log->aksi) }}</td>
                    <td>{{ $log->status_sebelum ?: '-' }} → {{ $log->status_sesudah }}</td>
                    <td>{{ $log->catatan ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada riwayat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
