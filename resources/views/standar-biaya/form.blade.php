@extends('layouts.app', ['title' => $standar->exists ? 'Edit Standar Biaya' : 'Tambah Standar Biaya'])

@section('content')
<form class="page-card p-3" method="post" action="{{ $standar->exists ? route('standar-biaya.update', $standar) : route('standar-biaya.store') }}">
    @csrf
    @if($standar->exists) @method('put') @endif

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">{{ $standar->exists ? 'Edit Standar Biaya' : 'Tambah Standar Biaya' }}</h2>
            <div class="text-secondary small">Nilai ini bisa dipakai sebagai acuan saat mengisi rincian biaya SPPD.</div>
        </div>
        <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan</button>
    </div>

    <div class="row g-3">
        <div class="col-md-5"><label class="form-label">Tujuan</label><input class="form-control" name="tujuan" value="{{ old('tujuan', $standar->tujuan) }}" required></div>
        <div class="col-md-4"><label class="form-label">Provinsi</label><input class="form-control" name="provinsi" value="{{ old('provinsi', $standar->provinsi) }}"></div>
        <div class="col-md-3"><label class="form-label">Kategori</label><input class="form-control" name="kategori" value="{{ old('kategori', $standar->kategori ?: 'umum') }}" required></div>
        <div class="col-md-4"><label class="form-label">Uang Harian</label><input class="form-control" type="number" min="0" step="1000" name="uang_harian" value="{{ old('uang_harian', $standar->uang_harian ?? 0) }}" required></div>
        <div class="col-md-4"><label class="form-label">Hotel/Penginapan</label><input class="form-control" type="number" min="0" step="1000" name="hotel" value="{{ old('hotel', $standar->hotel ?? 0) }}" required></div>
        <div class="col-md-4"><label class="form-label">Representatif</label><input class="form-control" type="number" min="0" step="1000" name="representatif" value="{{ old('representatif', $standar->representatif ?? 0) }}" required></div>
        <div class="col-md-3"><label class="form-label">Tiket Pergi</label><input class="form-control" type="number" min="0" step="1000" name="tiket_pergi" value="{{ old('tiket_pergi', $standar->tiket_pergi ?? 0) }}" required></div>
        <div class="col-md-3"><label class="form-label">Tiket Pulang</label><input class="form-control" type="number" min="0" step="1000" name="tiket_pulang" value="{{ old('tiket_pulang', $standar->tiket_pulang ?? 0) }}" required></div>
        <div class="col-md-3"><label class="form-label">Taxi Pergi</label><input class="form-control" type="number" min="0" step="1000" name="taxi_pergi" value="{{ old('taxi_pergi', $standar->taxi_pergi ?? 0) }}" required></div>
        <div class="col-md-3"><label class="form-label">Taxi Pulang</label><input class="form-control" type="number" min="0" step="1000" name="taxi_pulang" value="{{ old('taxi_pulang', $standar->taxi_pulang ?? 0) }}" required></div>
        <div class="col-md-6"><label class="form-label">Sumber Dana</label><input class="form-control" name="sumber_dana" value="{{ old('sumber_dana', $standar->sumber_dana) }}"></div>
        <div class="col-md-6"><label class="form-label">Sub Kegiatan</label><input class="form-control" name="sub_kegiatan" value="{{ old('sub_kegiatan', $standar->sub_kegiatan) }}"></div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif" @checked(old('aktif', $standar->exists ? $standar->aktif : true))>
                <label class="form-check-label" for="aktif">Aktif dan bisa dipakai di rincian biaya</label>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan</button>
        <a class="btn btn-light" href="{{ route('standar-biaya.index') }}">Batal</a>
    </div>
</form>
@endsection
