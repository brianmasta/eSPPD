@csrf
@if($suratTugas->exists)
    @method('put')
@endif
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Nomor Surat</label>
        <input class="form-control" name="nomor_surat" value="{{ old('nomor_surat', $suratTugas->nomor_surat) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Surat</label>
        <input class="form-control" type="date" name="tanggal_surat" value="{{ old('tanggal_surat', optional($suratTugas->tanggal_surat)->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tempat Berangkat</label>
        <input class="form-control" name="tempat_berangkat" value="{{ old('tempat_berangkat', $suratTugas->tempat_berangkat) }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Pegawai Ditugaskan</label>
        <select class="form-select" name="pegawai_ids[]" multiple required size="5">
            @foreach($pegawais as $pegawai)
                <option value="{{ $pegawai->id }}" @selected(in_array($pegawai->id, old('pegawai_ids', $suratTugas->pegawais?->pluck('id')->all() ?? [])))>
                    {{ $pegawai->nama }} · {{ $pegawai->nip }} · {{ $pegawai->jabatan }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-12">
        <label class="form-label">Maksud Perjalanan</label>
        <textarea class="form-control" name="maksud_perjalanan" rows="3" required>{{ old('maksud_perjalanan', $suratTugas->maksud_perjalanan) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tempat Tujuan</label>
        <input class="form-control" name="tempat_tujuan" value="{{ old('tempat_tujuan', $suratTugas->tempat_tujuan) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Berangkat</label>
        <input class="form-control" type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat', optional($suratTugas->tanggal_berangkat)->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Kembali</label>
        <input class="form-control" type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', optional($suratTugas->tanggal_kembali)->format('Y-m-d')) }}" required>
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-light" name="aksi" value="draft" type="submit"><i class="bi bi-save"></i> Simpan Draft</button>
    <button class="btn btn-info text-white" name="aksi" value="ajukan" type="submit"><i class="bi bi-send"></i> Ajukan</button>
    <a class="btn btn-outline-secondary" href="{{ route('surat-tugas.index') }}">Batal</a>
</div>
