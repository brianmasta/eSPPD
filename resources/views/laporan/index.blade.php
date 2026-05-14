@extends('layouts.app', ['title' => 'Laporan'])

@section('content')
<div class="page-card p-3">
    <form class="row g-2 align-items-end mb-3" method="get">
        <div class="col-md-3">
            <label class="form-label">Tanggal Mulai</label>
            <input class="form-control" type="date" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Tanggal Selesai</label>
            <input class="form-control" type="date" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Unit Kerja</label>
            <input class="form-control" name="unit_kerja" value="{{ $filters['unit_kerja'] ?? '' }}">
        </div>
        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
                <option value="">Semua</option>
                @foreach(['draft','selesai','dibatalkan'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button class="btn btn-info text-white" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>
    <div class="mb-3">
        <a class="btn btn-outline-success" href="{{ route('laporan.export', request()->query()) }}"><i class="bi bi-file-earmark-spreadsheet"></i> Export Excel</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Nomor</th><th>Pegawai</th><th>Unit</th><th>Tujuan</th><th>Periode</th><th>Biaya</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($sppds as $sppd)
                <tr>
                    <td>{{ $sppd->nomor_sppd }}</td>
                    <td>{{ $sppd->pegawai?->nama }}</td>
                    <td>{{ $sppd->pegawai?->unit_kerja }}</td>
                    <td>{{ $sppd->tempat_tujuan }}</td>
                    <td>{{ $sppd->tanggal_berangkat?->format('d/m/Y') }} - {{ $sppd->tanggal_kembali?->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($sppd->biaya?->total_biaya ?? 0, 0, ',', '.') }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $sppd->status)) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada data sesuai filter.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $sppds->links() }}
</div>
@endsection
