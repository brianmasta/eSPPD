@extends('layouts.app', ['title' => 'Laporan Perjalanan'])

@section('content')
@php($laporan = $sppd->laporan)
<form class="page-card p-3" method="post" action="{{ route('sppd.laporan.update', $sppd) }}">
    @csrf
    @method('put')

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">Laporan Perjalanan</h2>
            <div class="text-secondary small">{{ $sppd->nomor_sppd }} - {{ $sppd->pegawai?->nama }} - {{ $sppd->tempat_tujuan }}</div>
        </div>
        <span class="badge text-bg-secondary">{{ ucwords($laporan?->status ?? 'draft') }}</span>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tanggal Laporan</label>
            <input class="form-control" type="date" name="tanggal_laporan" value="{{ old('tanggal_laporan', optional($laporan?->tanggal_laporan ?? now())->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select class="form-select" name="status" required>
                @foreach(['draft' => 'Draft', 'diajukan' => 'Diajukan', 'selesai' => 'Selesai'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $laporan?->status ?? 'draft') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Hasil Kegiatan</label>
            <textarea class="form-control" name="hasil_kegiatan" rows="6" required>{{ old('hasil_kegiatan', $laporan?->hasil_kegiatan) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Kendala</label>
            <textarea class="form-control" name="kendala" rows="4">{{ old('kendala', $laporan?->kendala) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Tindak Lanjut</label>
            <textarea class="form-control" name="tindak_lanjut" rows="4">{{ old('tindak_lanjut', $laporan?->tindak_lanjut) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Catatan</label>
            <textarea class="form-control" name="catatan" rows="3">{{ old('catatan', $laporan?->catatan) }}</textarea>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan Laporan</button>
        <a class="btn btn-light" href="{{ route('sppd.show', $sppd) }}">Batal</a>
    </div>
</form>
@endsection
