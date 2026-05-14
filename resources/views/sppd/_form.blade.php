@csrf
@if($sppd->exists)
    @method('put')
@endif
<input type="hidden" name="surat_tugas_id" value="{{ old('surat_tugas_id', $sppd->surat_tugas_id) }}">
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Surat Tugas</label>
        <input class="form-control" value="{{ $suratTugas->nomor_surat }}" disabled>
    </div>
    <div class="col-md-6">
        <label class="form-label">Pegawai</label>
        <select class="form-select" name="pegawai_id" required>
            @foreach($suratTugas->pegawais as $pegawai)
                <option value="{{ $pegawai->id }}" @selected((int) old('pegawai_id', $sppd->pegawai_id) === $pegawai->id)>{{ $pegawai->nama }} · {{ $pegawai->jabatan }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nomor SPPD</label>
        <input class="form-control" name="nomor_sppd" value="{{ old('nomor_sppd', $sppd->nomor_sppd) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal SPPD</label>
        <input class="form-control" type="date" name="tanggal_sppd" value="{{ old('tanggal_sppd', optional($sppd->tanggal_sppd)->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Alat Angkut</label>
        <input class="form-control" name="alat_angkut" value="{{ old('alat_angkut', $sppd->alat_angkut) }}" required>
    </div>
    <div class="col-md-12">
        <label class="form-label">Maksud Perjalanan</label>
        <textarea class="form-control" name="maksud_perjalanan" rows="3" required>{{ old('maksud_perjalanan', $sppd->maksud_perjalanan) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tempat Berangkat</label>
        <input class="form-control" name="tempat_berangkat" value="{{ old('tempat_berangkat', $sppd->tempat_berangkat) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Tempat Tujuan</label>
        <input class="form-control" name="tempat_tujuan" value="{{ old('tempat_tujuan', $sppd->tempat_tujuan) }}" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Berangkat</label>
        <input class="form-control" type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat', optional($sppd->tanggal_berangkat)->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Kembali</label>
        <input class="form-control" type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', optional($sppd->tanggal_kembali)->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Pejabat Pembuat Komitmen</label>
        <input class="form-control" name="pejabat_pembuat_komitmen" value="{{ old('pejabat_pembuat_komitmen', $sppd->pejabat_pembuat_komitmen) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Pejabat Pengesah</label>
        <input class="form-control" name="pejabat_pengesah" value="{{ old('pejabat_pengesah', $sppd->pejabat_pengesah) }}">
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan</button>
    <a class="btn btn-light" href="{{ route('surat-tugas.show', $suratTugas) }}">Batal</a>
</div>
