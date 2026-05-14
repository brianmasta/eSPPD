@extends('layouts.app', ['title' => 'Detail SPPD'])

@section('content')
<div class="page-card p-3 mb-3">
    <div class="d-flex flex-wrap justify-content-between gap-2">
        <div>
            <h2 class="h5 mb-1">{{ $sppd->nomor_sppd }}</h2>
            <div class="text-secondary">{{ $sppd->pegawai?->nama }} · {{ $sppd->tempat_tujuan }}</div>
        </div>
        <span class="badge text-bg-secondary h-25">{{ ucwords(str_replace('_', ' ', $sppd->status)) }}</span>
    </div>
    <hr>
    <div class="row g-3">
        <div class="col-md-8"><strong>Maksud</strong><div>{{ $sppd->maksud_perjalanan }}</div></div>
        <div class="col-md-4"><strong>Alat Angkut</strong><div>{{ $sppd->alat_angkut }}</div></div>
        <div class="col-md-4"><strong>Periode</strong><div>{{ $sppd->tanggal_berangkat?->format('d/m/Y') }} - {{ $sppd->tanggal_kembali?->format('d/m/Y') }}</div></div>
        <div class="col-md-4"><strong>Biaya</strong><div>Rp {{ number_format($sppd->biaya?->total_biaya ?? 0, 0, ',', '.') }}</div></div>
        <div class="col-md-4"><strong>Status Biaya</strong><div>{{ $sppd->biaya?->status_verifikasi ? ucwords($sppd->biaya->status_verifikasi) : 'Belum diisi' }}</div></div>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-4">
        @if($sppd->status === 'draft' && auth()->user()->hasRole(['admin','operator']))
            <a class="btn btn-outline-info" href="{{ route('sppd.edit', $sppd) }}"><i class="bi bi-pencil"></i> Edit</a>
        @endif
        @if(auth()->user()->hasRole(['admin','operator','bendahara']))
            <a class="btn btn-outline-secondary" href="{{ route('sppd.biaya.edit', $sppd) }}"><i class="bi bi-cash-coin"></i> Rincian Biaya</a>
        @endif
        @if($sppd->biaya && $sppd->biaya->status_verifikasi === 'diajukan' && auth()->user()->hasRole(['admin','bendahara']))
            <form method="post" action="{{ route('approval.biaya', [$sppd->biaya, 'setujui']) }}">@csrf <button class="btn btn-success" type="submit"><i class="bi bi-check2"></i> Setujui Biaya</button></form>
            <form method="post" action="{{ route('approval.biaya', [$sppd->biaya, 'tolak']) }}">@csrf <button class="btn btn-outline-danger" type="submit"><i class="bi bi-x-lg"></i> Tolak Biaya</button></form>
        @endif
        <a class="btn btn-success" href="{{ route('dokumen.sppd.review', $sppd) }}" target="_blank"><i class="bi bi-printer"></i> Review/Cetak SPPD</a>
        <a class="btn btn-outline-secondary" href="{{ route('dokumen.sppd', $sppd) }}" target="_blank"><i class="bi bi-filetype-pdf"></i> PDF</a>
        <a class="btn btn-outline-success" href="{{ route('dokumen.kwitansi', $sppd) }}" target="_blank"><i class="bi bi-receipt"></i> Kwitansi</a>
        <a class="btn btn-outline-primary" href="{{ route('sppd.laporan.edit', $sppd) }}"><i class="bi bi-journal-text"></i> Laporan Perjalanan</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="page-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <h3 class="h6 mb-1">Bukti Perjalanan</h3>
                    <div class="text-secondary small">Tiket, boarding pass, invoice hotel, taxi, foto kegiatan, dan dokumen pendukung.</div>
                </div>
                <span class="badge text-bg-secondary">{{ $sppd->buktis->count() }} file</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Jenis</th><th>File</th><th>Catatan</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @forelse($sppd->buktis as $bukti)
                            <tr>
                                <td>{{ ucwords(str_replace('_', ' ', $bukti->jenis)) }}</td>
                                <td>
                                    <a href="{{ asset('storage/'.$bukti->file_path) }}" target="_blank">{{ $bukti->judul }}</a>
                                    <div class="small text-secondary">{{ $bukti->file_name }} - {{ number_format($bukti->file_size / 1024, 0, ',', '.') }} KB</div>
                                </td>
                                <td>{{ $bukti->catatan ?: '-' }}</td>
                                <td class="text-end">
                                    <form method="post" action="{{ route('sppd.bukti.destroy', $bukti) }}" onsubmit="return confirm('Hapus bukti ini?')">
                                        @csrf @method('delete')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-3">Belum ada bukti perjalanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <form class="page-card p-3 h-100" method="post" action="{{ route('sppd.bukti.store', $sppd) }}" enctype="multipart/form-data">
            @csrf
            <h3 class="h6 mb-3">Upload Bukti</h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Jenis Bukti</label>
                    <select class="form-select" name="jenis" required>
                        @foreach(['tiket' => 'Tiket', 'boarding_pass' => 'Boarding Pass', 'hotel' => 'Hotel', 'taxi' => 'Taxi', 'foto_kegiatan' => 'Foto Kegiatan', 'laporan' => 'Laporan', 'lainnya' => 'Lainnya'] as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Judul</label>
                    <input class="form-control" name="judul" required>
                </div>
                <div class="col-12">
                    <label class="form-label">File</label>
                    <input class="form-control" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" required>
                    <div class="form-text">PDF, gambar, Word, atau Excel maksimal 5 MB.</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea class="form-control" name="catatan" rows="2"></textarea>
                </div>
            </div>
            <button class="btn btn-info text-white mt-3" type="submit"><i class="bi bi-upload"></i> Upload</button>
        </form>
    </div>
</div>

<div class="page-card p-3 mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h3 class="h6 mb-1">Ringkasan Laporan Perjalanan</h3>
            <div class="text-secondary small">{{ $sppd->laporan ? 'Terakhir diperbarui '.$sppd->laporan->updated_at?->format('d/m/Y H:i') : 'Belum ada laporan perjalanan.' }}</div>
        </div>
        <a class="btn btn-outline-primary btn-sm" href="{{ route('sppd.laporan.edit', $sppd) }}">Isi/Edit Laporan</a>
    </div>
    @if($sppd->laporan)
        <hr>
        <div class="row g-3">
            <div class="col-md-3"><strong>Status</strong><div>{{ ucwords($sppd->laporan->status) }}</div></div>
            <div class="col-md-3"><strong>Tanggal</strong><div>{{ $sppd->laporan->tanggal_laporan?->format('d/m/Y') }}</div></div>
            <div class="col-md-6"><strong>Hasil Kegiatan</strong><div>{{ \Illuminate\Support\Str::limit($sppd->laporan->hasil_kegiatan, 180) }}</div></div>
        </div>
    @endif
</div>
@include('partials.approval-log', ['logs' => $sppd->approvalLogs])
@endsection
