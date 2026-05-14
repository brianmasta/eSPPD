@extends('layouts.app', ['title' => 'Detail Pegawai'])

@section('content')
<div class="page-card p-3">
    <div class="d-flex justify-content-between">
        <div>
            <h2 class="h5">{{ $pegawai->nama }}</h2>
            <div class="text-secondary">{{ $pegawai->nip }} · {{ $pegawai->jabatan }}</div>
        </div>
        <span class="badge h-25 {{ $pegawai->status === 'aktif' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($pegawai->status) }}</span>
    </div>
    <hr>
    <div class="row g-3">
        <div class="col-md-4"><strong>Pangkat/Golongan</strong><div>{{ $pegawai->pangkat ?: '-' }} / {{ $pegawai->golongan ?: '-' }}</div></div>
        <div class="col-md-4"><strong>Unit Kerja</strong><div>{{ $pegawai->unit_kerja }}</div></div>
        <div class="col-md-4"><strong>Kontak</strong><div>{{ $pegawai->no_telepon ?: '-' }} · {{ $pegawai->email ?: '-' }}</div></div>
    </div>
</div>
@endsection
