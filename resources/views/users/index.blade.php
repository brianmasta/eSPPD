@extends('layouts.app', ['title' => 'Akun Pengguna'])

@section('content')
<div class="page-card p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">Akun Pengguna</h2>
            <div class="text-secondary small">Kelola akun login, role, dan relasi pegawai.</div>
        </div>
        <a class="btn btn-info text-white" href="{{ route('users.create') }}"><i class="bi bi-person-plus"></i> Tambah Akun</a>
    </div>

    <form class="row g-2 mb-3">
        <div class="col-md-8">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau role">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
            <a class="btn btn-light" href="{{ route('users.index') }}">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Pegawai</th>
                    <th>Dibuat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="app-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                <strong>{{ $user->name }}</strong>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge text-bg-secondary">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ $user->pegawai?->nama ?? '-' }}</td>
                        <td>{{ $user->created_at?->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-info" href="{{ route('users.edit', $user) }}">Edit</a>
                            @if(auth()->id() !== $user->id)
                                <form class="d-inline" method="post" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            @else
                                <span class="badge text-bg-light">Sedang dipakai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada akun.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>
@endsection
