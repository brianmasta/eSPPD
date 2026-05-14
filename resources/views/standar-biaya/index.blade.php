@extends('layouts.app', ['title' => 'Master Standar Biaya'])

@section('content')
<div class="page-card p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">Master Standar Biaya</h2>
            <div class="text-secondary small">Acuan tiket, hotel, uang harian, taxi, dan representatif.</div>
        </div>
        <a class="btn btn-info text-white" href="{{ route('standar-biaya.create') }}"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>

    <form class="row g-2 mb-3">
        <div class="col-md-8">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari tujuan, provinsi, atau kategori">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
            <a class="btn btn-light" href="{{ route('standar-biaya.index') }}">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Tujuan</th>
                    <th>Kategori</th>
                    <th>Uang Harian</th>
                    <th>Hotel</th>
                    <th>Tiket PP</th>
                    <th>Taxi PP</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($standars as $standar)
                    <tr>
                        <td><strong>{{ $standar->tujuan }}</strong><div class="small text-secondary">{{ $standar->provinsi ?: '-' }}</div></td>
                        <td>{{ $standar->kategori }}</td>
                        <td>Rp {{ number_format($standar->uang_harian, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($standar->hotel, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($standar->tiket_pergi + $standar->tiket_pulang, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($standar->taxi_pergi + $standar->taxi_pulang, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $standar->aktif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $standar->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-info" href="{{ route('standar-biaya.edit', $standar) }}">Edit</a>
                            <form class="d-inline" method="post" action="{{ route('standar-biaya.destroy', $standar) }}" onsubmit="return confirm('Hapus standar biaya ini?')">
                                @csrf @method('delete')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada standar biaya.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $standars->links() }}
</div>
@endsection
