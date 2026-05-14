@extends('layouts.app', ['title' => 'Surat Tugas'])

@section('content')
<div class="page-card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h5 mb-1">Surat Tugas</h2>
            <div class="text-secondary small">Draft, pengajuan, approval pimpinan, dan dasar pembuatan SPPD.</div>
        </div>
        @if(auth()->user()->hasRole(['admin','operator']))
            <a class="btn btn-info text-white" href="{{ route('surat-tugas.create') }}"><i class="bi bi-plus-lg"></i> Buat</a>
        @endif
    </div>
    @livewire('surat-tugas-table')
</div>
@endsection
