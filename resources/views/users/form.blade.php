@extends('layouts.app', ['title' => $user->exists ? 'Edit Akun' : 'Tambah Akun'])

@section('content')
<form class="page-card p-3" method="post" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
    @csrf
    @if($user->exists)
        @method('put')
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">{{ $user->exists ? 'Edit Akun' : 'Tambah Akun' }}</h2>
            <div class="text-secondary small">Atur akses pengguna aplikasi eSPPD.</div>
        </div>
        <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan</button>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama</label>
            <input class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Role</label>
            <select class="form-select" name="role" required>
                @foreach($roles as $role)
                    <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Relasi Pegawai</label>
            <select class="form-select" name="pegawai_id">
                <option value="">Tidak dihubungkan</option>
                @foreach($pegawais as $pegawai)
                    <option value="{{ $pegawai->id }}" @selected((string) old('pegawai_id', $user->pegawai_id) === (string) $pegawai->id)>{{ $pegawai->nama }} - {{ $pegawai->nip }}</option>
                @endforeach
            </select>
            <div class="form-text">Wajib dipilih untuk akun role pegawai agar data SPPD miliknya bisa dibatasi.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Password {{ $user->exists ? 'Baru' : '' }}</label>
            <input class="form-control" type="password" name="password" @required(! $user->exists)>
            @if($user->exists)
                <div class="form-text">Kosongkan jika password tidak diganti.</div>
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label">Konfirmasi Password</label>
            <input class="form-control" type="password" name="password_confirmation" @required(! $user->exists)>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan</button>
        <a class="btn btn-light" href="{{ route('users.index') }}">Batal</a>
    </div>
</form>
@endsection
