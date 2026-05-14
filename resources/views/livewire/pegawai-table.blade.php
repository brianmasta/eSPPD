<div>
    <div class="row g-2 mb-3">
        <div class="col-md-8">
            <input class="form-control" type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nama, NIP, jabatan, atau unit kerja">
        </div>
        <div class="col-md-4">
            <select class="form-select" wire:model.live="status">
                <option value="">Semua status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Unit Kerja</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($pegawais as $pegawai)
                <tr>
                    <td>{{ $pegawai->nip }}</td>
                    <td class="fw-semibold">{{ $pegawai->nama }}</td>
                    <td>{{ $pegawai->jabatan }}</td>
                    <td>{{ $pegawai->unit_kerja }}</td>
                    <td><span class="badge {{ $pegawai->status === 'aktif' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($pegawai->status) }}</span></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-light" href="{{ route('pegawai.show', $pegawai) }}"><i class="bi bi-eye"></i></a>
                        @if(auth()->user()->hasRole(['admin','operator']))
                            <a class="btn btn-sm btn-outline-info" href="{{ route('pegawai.edit', $pegawai) }}"><i class="bi bi-pencil"></i></a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Data pegawai belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pegawais->links() }}
</div>
