@extends('layouts.app', ['title' => 'Detail Surat Tugas'])

@section('content')
<div class="page-card p-3 mb-3">
    <div class="d-flex flex-wrap justify-content-between gap-2">
        <div>
            <h2 class="h5 mb-1">{{ $suratTugas->nomor_surat }}</h2>
            <div class="text-secondary">{{ $suratTugas->tempat_tujuan }} · {{ $suratTugas->tanggal_berangkat?->format('d/m/Y') }} - {{ $suratTugas->tanggal_kembali?->format('d/m/Y') }}</div>
        </div>
        <span class="badge text-bg-secondary h-25">{{ ucwords(str_replace('_', ' ', $suratTugas->status)) }}</span>
    </div>
    <hr>
    <p>{{ $suratTugas->maksud_perjalanan }}</p>
    <h3 class="h6">Pegawai Ditugaskan</h3>
    <ul>
        @foreach($suratTugas->pegawais as $pegawai)
            <li>{{ $pegawai->nama }} · {{ $pegawai->jabatan }}</li>
        @endforeach
    </ul>
    <div class="d-flex flex-wrap gap-2 mt-3">
        @if(in_array($suratTugas->status, ['draft','ditolak'], true) && auth()->user()->hasRole(['admin','operator']))
            <a class="btn btn-outline-info" href="{{ route('surat-tugas.edit', $suratTugas) }}"><i class="bi bi-pencil"></i> Edit</a>
        @endif
        @if($suratTugas->status === 'diajukan' && auth()->user()->hasRole(['admin','pimpinan']))
            <form method="post" action="{{ route('approval.surat-tugas', [$suratTugas, 'setujui']) }}">@csrf <button class="btn btn-success" type="submit"><i class="bi bi-check2"></i> Setujui</button></form>
            <form method="post" action="{{ route('approval.surat-tugas', [$suratTugas, 'tolak']) }}">@csrf <button class="btn btn-outline-danger" type="submit"><i class="bi bi-x-lg"></i> Tolak</button></form>
        @endif
        @if($suratTugas->status === 'disetujui_pimpinan')
            <a class="btn btn-success" href="{{ route('dokumen.surat-tugas.review', $suratTugas) }}" target="_blank"><i class="bi bi-printer"></i> Review/Cetak SPT</a>
            <a class="btn btn-outline-secondary" href="{{ route('dokumen.surat-tugas', $suratTugas) }}" target="_blank"><i class="bi bi-filetype-pdf"></i> PDF</a>
            @if(auth()->user()->hasRole(['admin','operator']))
                <a class="btn btn-info text-white" href="{{ route('sppd.create', ['surat_tugas_id' => $suratTugas->id]) }}"><i class="bi bi-plus-lg"></i> Buat SPPD</a>
            @endif
        @endif
    </div>
</div>
@include('partials.approval-log', ['logs' => $suratTugas->approvalLogs])
@endsection
