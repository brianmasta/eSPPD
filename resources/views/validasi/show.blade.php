@extends('layouts.app', ['title' => 'Validasi Dokumen'])

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background:#edf5f6;">
    <div class="page-card p-4 w-100" style="max-width: 560px;">
        <div class="badge text-bg-success mb-3">Dokumen Terdaftar</div>
        <h1 class="h4">{{ $jenis }}</h1>
        <div class="table-responsive mt-3">
            <table class="table">
                <tr><th>Nomor</th><td>{{ $nomor }}</td></tr>
                <tr><th>Tanggal</th><td>{{ $tanggal?->format('d/m/Y') }}</td></tr>
                <tr><th>Status</th><td>{{ ucwords(str_replace('_', ' ', $status)) }}</td></tr>
                <tr><th>Tujuan</th><td>{{ $tujuan }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
