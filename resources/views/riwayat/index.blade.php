@extends('layouts.app', ['title' => 'Riwayat Perubahan'])

@section('content')
<div class="page-card p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">Riwayat Perubahan</h2>
            <div class="text-secondary small">Audit perubahan template, dokumen, biaya, bukti, laporan, dan master data.</div>
        </div>
    </div>

    <form class="row g-2 mb-3">
        <div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari ringkasan"></div>
        <div class="col-md-4">
            <select class="form-select" name="kategori">
                <option value="">Semua kategori</option>
                @foreach($kategori as $item)
                    <option value="{{ $item }}" @selected(request('kategori') === $item)>{{ str_replace('_', ' ', $item) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-outline-secondary" type="submit">Filter</button>
            <a class="btn btn-light" href="{{ route('riwayat.index') }}">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                    <th>Ringkasan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayats as $riwayat)
                    <tr>
                        <td>{{ $riwayat->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $riwayat->user?->name ?? '-' }}</td>
                        <td><span class="badge text-bg-secondary">{{ str_replace('_', ' ', $riwayat->kategori) }}</span></td>
                        <td>{{ ucwords(str_replace('_', ' ', $riwayat->aksi)) }}</td>
                        <td>{{ $riwayat->ringkasan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada riwayat perubahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $riwayats->links() }}
</div>
@endsection
