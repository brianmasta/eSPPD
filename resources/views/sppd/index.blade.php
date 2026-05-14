@extends('layouts.app', ['title' => 'SPPD'])

@section('content')
<div class="page-card p-3">
    <div class="mb-3">
        <h2 class="h5 mb-1">SPPD</h2>
        <div class="text-secondary small">Kelola perjalanan per pegawai, rincian biaya, dan cetak dokumen.</div>
    </div>
    @livewire('sppd-table')
</div>
@endsection
