@csrf
@if($pegawai->exists)
    @method('put')
@endif
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">NIP</label>
        <input class="form-control" name="nip" value="{{ old('nip', $pegawai->nip) }}" required>
    </div>
    <div class="col-md-8">
        <label class="form-label">Nama</label>
        <input class="form-control" name="nama" value="{{ old('nama', $pegawai->nama) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Pangkat</label>
        <input class="form-control" name="pangkat" value="{{ old('pangkat', $pegawai->pangkat) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Golongan</label>
        <input class="form-control" name="golongan" value="{{ old('golongan', $pegawai->golongan) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select class="form-select" name="status" required>
            @foreach(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $pegawai->status ?: 'aktif') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Jabatan</label>
        <input class="form-control" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Unit Kerja</label>
        <input class="form-control" name="unit_kerja" value="{{ old('unit_kerja', $pegawai->unit_kerja) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nomor Telepon</label>
        <input class="form-control" name="no_telepon" value="{{ old('no_telepon', $pegawai->no_telepon) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" type="email" value="{{ old('email', $pegawai->email) }}">
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan</button>
    <a class="btn btn-light" href="{{ route('pegawai.index') }}">Batal</a>
</div>
