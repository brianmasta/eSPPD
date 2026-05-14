@extends('layouts.app', ['title' => 'Master Pegawai'])

@section('content')
<div class="page-card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h5 mb-1">Data Pegawai</h2>
            <div class="text-secondary small">Kelola pegawai aktif dan nonaktif.</div>
        </div>
        @if(auth()->user()->hasRole(['admin','operator']))
            <a class="btn btn-info text-white" href="{{ route('pegawai.create') }}"><i class="bi bi-plus-lg"></i> Tambah</a>
        @endif
    </div>
    @livewire('pegawai-table')
</div>
@endsection
